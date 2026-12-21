<?php
require 'config.php';
$err = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = 'Enter a valid email address.';
  } elseif ($password === '') {
    $err = 'Enter your password.';
  } else {
    $q = $db->prepare("SELECT id, full_name, role, password FROM users WHERE email=? LIMIT 1");
    $q->bind_param('s', $email);
    $q->execute();
    $u = $q->get_result()->fetch_assoc();
    $q->close();

    if ($u && password_verify($password, $u['password'])) {
      session_regenerate_id(true);
      $_SESSION['user'] = [
        'id' => $u['id'],
        'name' => $u['full_name'],
        'role' => $u['role']
      ];
      header('Location: ' . ($u['role'] === 'admin' ? 'admin.php' : 'services.php'));
      exit;
    }

    $err = 'The email or password you entered is incorrect.';
  }
}

include 'header.php';
?>
<style>
.login-shell{max-width:980px;margin:clamp(1.5rem,5vh,3.5rem) auto}
.login-card{display:grid;grid-template-columns:44% 56%;overflow:hidden;border:0;box-shadow:0 24px 60px rgba(16,35,63,.13)}
.login-visual{position:relative;min-height:520px;padding:2.5rem;color:#fff;background:linear-gradient(150deg,rgba(8,40,82,.88),rgba(13,110,253,.72)),url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=900&q=85') center/cover}
.login-visual:after{content:"";position:absolute;inset:0;border:1px solid rgba(255,255,255,.12);pointer-events:none}
.visual-mark{position:relative;z-index:1;width:44px;height:44px;display:grid;place-items:center;border-radius:13px;background:rgba(255,255,255,.15);border:1px solid rgba(255,255,255,.22);font-size:1.25rem}
.visual-copy{position:absolute;z-index:1;left:2.5rem;right:2.5rem;bottom:2.5rem}
.visual-copy h2{font-size:2.15rem;font-weight:800;letter-spacing:-1.2px;line-height:1.12}
.visual-copy p{max-width:330px;color:rgba(255,255,255,.78);line-height:1.65}
.visual-proof{display:flex;align-items:center;gap:.65rem;margin-top:1.4rem;font-size:.82rem;font-weight:700}
.visual-proof i{font-size:1.05rem;color:#a7c8ff}
.login-form-panel{padding:clamp(2rem,5vw,3.5rem);background:#fff}
.login-heading h1{font-size:clamp(1.75rem,4vw,2.25rem);font-weight:800;letter-spacing:-1px;margin-bottom:.45rem}
.login-heading p{color:var(--be-muted)}
.login-label{font-size:.82rem;font-weight:750;margin-bottom:.48rem;color:#334155}
.login-input-wrap{position:relative}
.login-input-wrap>.form-control{height:50px;padding:.75rem 2.9rem .75rem .95rem}
.login-input-icon{position:absolute;left:.95rem;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none}
.login-input-wrap.has-icon>.form-control{padding-left:2.75rem}
.password-toggle{position:absolute;right:.55rem;top:50%;transform:translateY(-50%);width:38px;height:38px;border:0;border-radius:8px;background:transparent;color:#64748b}
.password-toggle:hover{background:#f1f5f9;color:#334155}
.login-submit{height:50px;margin-top:.25rem}
.login-signup{text-align:center;color:var(--be-muted);margin:1.35rem 0 0}
.login-signup a{font-weight:800;text-decoration:none}
.login-alert{border:0;border-left:4px solid #dc3545;border-radius:8px;background:#fff1f2;color:#9f1239;padding:.75rem 1rem}
[data-bs-theme=dark] .login-form-panel{background:#182438}
[data-bs-theme=dark] .login-card{border:1px solid #2b3b53}
[data-bs-theme=dark] .login-input-wrap .form-control{background:#101827;border-color:#34455d;color:#e8eef7}
[data-bs-theme=dark] .password-toggle:hover{background:#26364d;color:#e8eef7}
[data-bs-theme=dark] .login-alert{background:#3b1d2b;color:#fecdd3}
@media(max-width:767px){.login-shell{margin:.5rem auto}.login-card{grid-template-columns:1fr}.login-visual{min-height:220px;padding:1.5rem}.visual-copy{left:1.5rem;right:1.5rem;bottom:1.5rem}.visual-copy h2{font-size:1.55rem}.visual-copy p{display:none}.visual-proof{margin-top:.75rem}.login-form-panel{padding:2rem 1.35rem}}
</style>

<div class="login-shell">
  <div class="card login-card">
    <section class="login-visual" aria-label="BookEase Auto Care">
      <div class="visual-mark"><i class="bi bi-tools"></i></div>
      <div class="visual-copy">
        <h2>Reliable service.<br>Every mile.</h2>
        <p>Schedule expert vehicle care, track appointments, and keep everything moving.</p>
        <div class="visual-proof"><i class="bi bi-shield-check"></i> Trusted care for every journey</div>
      </div>
    </section>

    <section class="login-form-panel">
      <div class="login-heading mb-4">
        <p class="section-kicker mb-2">Customer portal</p>
        <h1>Welcome back</h1>
        <p class="mb-0">Sign in to manage your service appointments.</p>
      </div>

      <?php if ($err): ?>
        <div class="login-alert mb-3" role="alert">
          <i class="bi bi-exclamation-circle me-2"></i><?= e($err) ?>
        </div>
      <?php endif; ?>

      <form method="post" action="login.php" autocomplete="on">
        <div class="mb-3">
          <label class="login-label" for="email">Email address</label>
          <div class="login-input-wrap has-icon">
            <i class="bi bi-envelope login-input-icon"></i>
            <input id="email" class="form-control" type="email" name="email" value="<?= e($email) ?>" placeholder="name@example.com" autocomplete="username" required autofocus>
          </div>
        </div>

        <div class="mb-4">
          <label class="login-label" for="password">Password</label>
          <div class="login-input-wrap">
            <input id="password" class="form-control" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required>
            <button class="password-toggle" type="button" id="passwordToggle" aria-label="Show password" aria-controls="password">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <button class="btn btn-primary login-submit w-100" type="submit">
          Sign in <i class="bi bi-arrow-right ms-1"></i>
        </button>
      </form>

      <p class="login-signup">New to BookEase? <a href="signup.php">Create an account</a></p>
    </section>
  </div>
</div>

<script>
document.getElementById('passwordToggle').addEventListener('click', function () {
  var input = document.getElementById('password');
  var showing = input.type === 'text';
  input.type = showing ? 'password' : 'text';
  this.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
  this.innerHTML = showing ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
});
</script>
<?php include 'footer.php'; ?>
