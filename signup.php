<?php require 'config.php'; $err = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $n = trim($_POST['name']); $em = trim($_POST['email']); $ph = trim($_POST['phone']); $p = $_POST['password'];
  if (strlen($n) < 2) $err[] = 'Enter your name.';
  if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $err[] = 'Invalid email.';
  if (strlen($p) < 6) $err[] = 'Password needs 6+ characters.';
  if ($p !== $_POST['confirm']) $err[] = 'Passwords do not match.';
  if (!$err) {
    $q = $db->prepare("SELECT id FROM users WHERE email=?"); $q->bind_param('s', $em); $q->execute();
    if ($q->get_result()->num_rows) $err[] = 'Email already registered.';
    else {
      $h = password_hash($p, PASSWORD_DEFAULT);
      $q = $db->prepare("INSERT INTO users(full_name,email,phone,password) VALUES(?,?,?,?)"); $q->bind_param('ssss', $n, $em, $ph, $h); $q->execute();
      flash('success', 'Account created. Please log in.'); header('Location: login.php'); exit;
    }
  }
}
include 'header.php'; ?>
<div class="auth-wrap"><div class="card auth-card"><div class="auth-logo"><i class="bi bi-person-plus"></i></div><h3 class="text-center fw-bold">Create your account</h3><p class="text-muted text-center mb-4">Book and manage your vehicle services.</p>
<?php foreach ($err as $x) echo "<div class='alert alert-danger py-2'>" . e($x) . "</div>"; ?>
<form method="post">
<input class="form-control mb-2" name="name" placeholder="Full name" value="<?= e($_POST['name'] ?? '') ?>" required>
<input class="form-control mb-2" type="email" name="email" placeholder="Email" value="<?= e($_POST['email'] ?? '') ?>" required>
<input class="form-control mb-2" name="phone" placeholder="Phone">
<input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
<input class="form-control mb-3" type="password" name="confirm" placeholder="Confirm password" required>
<button class="btn btn-primary w-100">Sign up</button></form>
<p class="mt-3 mb-0">Have an account? <a href="login.php">Login</a></p></div>
</div><?php include 'footer.php'; ?>
