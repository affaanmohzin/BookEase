<?php require 'config.php'; need('admin');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $id = (int)$_POST['id']; $n = trim($_POST['name']); $p = (float)$_POST['price']; $d = (int)$_POST['duration']; $a = isset($_POST['active']) ? 1 : 0;
  if ($n === '' || $p <= 0 || $d <= 0) flash('danger', 'Name, a positive price and a positive duration are required.');
  else {
    if ($id) { $q = $db->prepare("UPDATE services SET name=?,price=?,duration_minutes=?,is_active=? WHERE id=?"); $q->bind_param('sdiii', $n, $p, $d, $a, $id); }
    else { $q = $db->prepare("INSERT INTO services(name,price,duration_minutes,is_active) VALUES(?,?,?,?)"); $q->bind_param('sdii', $n, $p, $d, $a); }
    $q->execute(); flash('success', 'Service saved.'); header('Location: admin_services.php'); exit;
  }
}
$rows = $db->query("SELECT * FROM services")->fetch_all(MYSQLI_ASSOC); $rows[] = ['id' => 0, 'name' => '', 'price' => '', 'duration_minutes' => '', 'is_active' => 1];
include 'header.php'; ?>
<div class="section-kicker">Service catalogue</div><h2 class="fw-bold mb-3">Manage Auto Services</h2>
<?php foreach ($rows as $s): ?>
<form method="post" class="row g-2 mb-2 align-items-center"><input type="hidden" name="id" value="<?= $s['id'] ?>">
<div class="col-md-4"><input class="form-control" name="name" placeholder="<?= $s['id'] ? '' : 'New service name' ?>" value="<?= e($s['name']) ?>"></div>
<div class="col-6 col-md-2"><input class="form-control" type="number" step="0.01" name="price" placeholder="Price" value="<?= $s['price'] ?>"></div>
<div class="col-6 col-md-2"><input class="form-control" type="number" name="duration" placeholder="Minutes" value="<?= $s['duration_minutes'] ?>"></div>
<div class="col-6 col-md-2"><div class="form-check"><input class="form-check-input" type="checkbox" name="active" <?= $s['is_active'] ? 'checked' : '' ?>><label class="form-check-label">Active</label></div></div>
<div class="col-6 col-md-2"><button class="btn btn-primary btn-sm"><?= $s['id'] ? 'Save' : 'Add' ?></button></div></form>
<?php endforeach; ?>
<?php include 'footer.php'; ?>
