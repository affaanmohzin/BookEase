<?php require 'config.php'; need('admin');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = (int)$_POST['id']; $a = $_POST['action'];
  if ($a == 'delete') { $q = $db->prepare("DELETE FROM bookings WHERE id=?"); $q->bind_param('i', $id); $q->execute(); }
  elseif (in_array($a, ['confirmed', 'cancelled', 'completed'])) { $q = $db->prepare("UPDATE bookings SET status=? WHERE id=?"); $q->bind_param('si', $a, $id); $q->execute(); }
  flash('success', 'Booking updated.'); header('Location: ' . $_SERVER['REQUEST_URI']); exit;
}
$c = $db->query("SELECT (SELECT COUNT(*) FROM bookings WHERE booking_date=CURDATE() AND status<>'cancelled') today,
 (SELECT COUNT(*) FROM bookings WHERE status='pending') pend,
 (SELECT COALESCE(SUM(price_at_booking),0) FROM bookings WHERE status='completed') rev")->fetch_assoc();
$w = []; $t = ''; $v = [];
if (!empty($_GET['date'])) { $w[] = 'b.booking_date=?'; $t .= 's'; $v[] = $_GET['date']; }
if (!empty($_GET['status'])) { $w[] = 'b.status=?'; $t .= 's'; $v[] = $_GET['status']; }
if (!empty($_GET['service'])) { $w[] = 'b.service_id=?'; $t .= 'i'; $v[] = (int)$_GET['service']; }
$q = $db->prepare("SELECT b.*,s.name,u.full_name FROM bookings b JOIN services s ON s.id=b.service_id JOIN users u ON u.id=b.user_id" . ($w ? ' WHERE ' . implode(' AND ', $w) : '') . " ORDER BY b.booking_date DESC,b.start_time DESC");
if ($v) $q->bind_param($t, ...$v); $q->execute(); $rows = $q->get_result();
$svc = $db->query("SELECT id,name FROM services");
include 'header.php'; ?>
<div class="section-kicker">Overview</div><h2 class="fw-bold mb-1">Garage dashboard</h2><p class="text-muted mb-4">Monitor appointments, customer vehicles and service activity.</p>
<div class="row g-3 mb-4 text-center">
<div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Today's bookings</div><div class="display-6"><?= $c['today'] ?></div></div></div></div>
<div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Pending</div><div class="display-6"><?= $c['pend'] ?></div></div></div></div>
<div class="col-md-4"><div class="card shadow-sm"><div class="card-body"><div class="text-muted">Total revenue</div><div class="display-6">$<?= number_format($c['rev'], 2) ?></div></div></div></div></div>
<form class="row g-2 mb-3"><div class="col-md-3"><input type="date" name="date" class="form-control" value="<?= e($_GET['date'] ?? '') ?>"></div>
<div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option><?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $s) echo "<option value='$s'" . (($_GET['status'] ?? '') == $s ? ' selected' : '') . ">" . ucfirst($s) . "</option>"; ?></select></div>
<div class="col-md-3"><select name="service" class="form-select"><option value="">All services</option><?php while ($s = $svc->fetch_assoc()) echo "<option value='{$s['id']}'" . (($_GET['service'] ?? '') == $s['id'] ? ' selected' : '') . ">" . e($s['name']) . "</option>"; ?></select></div>
<div class="col-md-3"><button class="btn btn-primary">Search</button> <a class="btn btn-outline-secondary" href="admin.php">Reset</a></div></form>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Code</th><th>Customer</th><th>Service</th><th>Vehicle</th><th>When</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php if (!$rows->num_rows) echo '<tr><td colspan="7" class="text-muted">No bookings found.</td></tr>';
while ($b = $rows->fetch_assoc()): ?>
<tr><td><?= e($b['booking_code']) ?></td><td><?= e($b['full_name']) ?></td><td><?= e($b['name']) ?></td><td><?= e(($b['vehicle_make'] ?? '') . ' ' . ($b['vehicle_model'] ?? '')) ?><div class="small text-muted"><?= e($b['vehicle_plate'] ?? '') ?></div></td><td><?= $b['booking_date'] ?> <?= substr($b['start_time'], 0, 5) ?></td><td><?= badge($b['status']) ?></td>
<td><form method="post" class="d-flex gap-1 flex-wrap"><input type="hidden" name="id" value="<?= $b['id'] ?>">
<button name="action" value="confirmed" class="btn btn-sm btn-primary">Confirm</button>
<button name="action" value="completed" class="btn btn-sm btn-success">Complete</button>
<button name="action" value="cancelled" class="btn btn-sm btn-warning">Cancel</button>
<button name="action" value="delete" class="btn btn-sm btn-danger" onclick="return confirm('Delete this booking permanently?')">Delete</button></form></td></tr>
<?php endwhile; ?></tbody></table></div>
<?php include 'footer.php'; ?>
