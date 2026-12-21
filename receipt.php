<?php require 'config.php'; need(); $u = me(); $id = (int)($_GET['id'] ?? 0);
$q = $db->prepare("SELECT b.*,s.name,u.full_name,u.email FROM bookings b JOIN services s ON s.id=b.service_id JOIN users u ON u.id=b.user_id WHERE b.id=?");
$q->bind_param('i', $id); $q->execute(); $b = $q->get_result()->fetch_assoc();
if (!$b || ($u['role'] != 'admin' && $b['user_id'] != $u['id'])) die('Not found');
include 'header.php'; ?>
<div class="col-md-7 mx-auto card card-body shadow-sm p-4"><h3 class="text-primary">BookEase Receipt</h3><h4><?= e($b['booking_code']) ?></h4><hr>
<p><strong>Customer:</strong> <?= e($b['full_name']) ?> (<?= e($b['email']) ?>)<br><strong>Service:</strong> <?= e($b['name']) ?><br><strong>Vehicle:</strong> <?= e(($b['vehicle_make'] ?? '') . ' ' . ($b['vehicle_model'] ?? '')) ?> (<?= e($b['vehicle_plate'] ?? '') ?>)<br>
<strong>Date:</strong> <?= $b['booking_date'] ?><br><strong>Time:</strong> <?= substr($b['start_time'], 0, 5) ?> - <?= substr($b['end_time'], 0, 5) ?><br>
<strong>Status:</strong> <?= badge($b['status']) ?></p><?php if (!empty($b['notes'])): ?><p><strong>Notes:</strong> <?= e($b['notes']) ?></p><?php endif; ?><h5>Total: $<?= $b['price_at_booking'] ?></h5>
<button class="btn btn-primary no-print mt-2" onclick="window.print()">Print receipt</button></div>
<?php include 'footer.php'; ?>
