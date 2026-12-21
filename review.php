<?php require 'config.php'; need('customer'); $uid = me()['id']; $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$q = $db->prepare("SELECT b.* FROM bookings b WHERE b.id=? AND b.user_id=? AND b.status='completed' AND NOT EXISTS(SELECT 1 FROM reviews WHERE booking_id=b.id)");
$q->bind_param('ii', $id, $uid); $q->execute(); $b = $q->get_result()->fetch_assoc();
if (!$b) { flash('danger', 'You cannot review this booking.'); header('Location: my_bookings.php'); exit; }
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $r = (int)$_POST['rating']; $c = trim($_POST['comment']);
  if ($r < 1 || $r > 5) flash('danger', 'Choose 1 to 5 stars.');
  else {
    $q = $db->prepare("INSERT INTO reviews(booking_id,user_id,service_id,rating,comment) VALUES(?,?,?,?,?)"); $q->bind_param('iiiis', $id, $uid, $b['service_id'], $r, $c); $q->execute();
    flash('success', 'Thanks for your review!'); header('Location: my_bookings.php'); exit;
  }
}
include 'header.php'; ?>
<div class="col-md-6 mx-auto card card-body shadow-sm"><h3>Rate your visit</h3>
<form method="post"><input type="hidden" name="id" value="<?= $id ?>">
<select name="rating" class="form-select mb-2" required><option value="">Stars...</option><?php for ($i = 5; $i >= 1; $i--) echo "<option value='$i'>" . str_repeat('★', $i) . "</option>"; ?></select>
<textarea name="comment" class="form-control mb-3" rows="3" placeholder="Your comment (optional)"></textarea><button class="btn btn-primary">Submit review</button></form></div>
<?php include 'footer.php'; ?>
