<?php require 'config.php'; need('customer'); $uid = me()['id'];
if (isset($_POST['cancel'])) {
  $id = (int)$_POST['cancel'];
  $q = $db->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND user_id=? AND status IN('pending','confirmed')"); $q->bind_param('ii', $id, $uid); $q->execute();
  flash('success', 'Booking cancelled.'); header('Location: my_bookings.php'); exit;
}
$q = $db->prepare("SELECT b.*,s.name,r.id rid FROM bookings b JOIN services s ON s.id=b.service_id LEFT JOIN reviews r ON r.booking_id=b.id WHERE b.user_id=? ORDER BY b.booking_date DESC,b.start_time DESC");
$q->bind_param('i', $uid); $q->execute(); $rows = $q->get_result();
include 'header.php'; ?>
<div class="section-kicker">Your garage visits</div><h2 class="fw-bold mb-3">My Bookings</h2>
<div class="table-responsive"><table class="table align-middle"><thead><tr><th>Code</th><th>Service</th><th>Vehicle</th><th>When</th><th>Status</th><th></th></tr></thead><tbody>
<?php if (!$rows->num_rows) echo '<tr><td colspan="6" class="text-muted">No bookings yet.</td></tr>';
while ($b = $rows->fetch_assoc()): $open = in_array($b['status'], ['pending', 'confirmed']); ?>
<tr><td><?= e($b['booking_code']) ?></td><td><?= e($b['name']) ?></td><td><?= e(($b['vehicle_make'] ?? '') . ' ' . ($b['vehicle_model'] ?? '')) ?><div class="small text-muted"><?= e($b['vehicle_plate'] ?? '') ?></div></td><td><?= $b['booking_date'] ?> <?= substr($b['start_time'], 0, 5) ?></td><td><?= badge($b['status']) ?></td>
<td class="text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="receipt.php?id=<?= $b['id'] ?>">Receipt</a>
<?php if ($open): ?><a class="btn btn-sm btn-outline-primary" href="book.php?reschedule=<?= $b['id'] ?>">Reschedule</a>
<form method="post" class="d-inline" onsubmit="return confirm('Cancel this booking?')"><button name="cancel" value="<?= $b['id'] ?>" class="btn btn-sm btn-outline-danger">Cancel</button></form><?php endif; ?>
<?php if ($b['status'] == 'completed' && !$b['rid']): ?><a class="btn btn-sm btn-warning" href="review.php?id=<?= $b['id'] ?>">Review</a><?php endif; ?></td></tr>
<?php endwhile; ?></tbody></table></div>
<?php include 'footer.php'; ?>
