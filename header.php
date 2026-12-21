<?php require_once 'config.php'; $u = me(); ?>
<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>BookEase Auto Care | Book a Service</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<script>document.documentElement.dataset.bsTheme=localStorage.theme||'light';function th(){var t=document.documentElement.dataset.bsTheme=='dark'?'light':'dark';document.documentElement.dataset.bsTheme=t;localStorage.theme=t}</script>
<style>
:root{--be-blue:#0d6efd;--be-ink:#10233f;--be-muted:#64748b;--be-bg:#f4f7fb;--be-line:#e7edf5}
*{box-sizing:border-box}body{font-family:Inter,system-ui,sans-serif;background:var(--be-bg);color:var(--be-ink);min-height:100vh}
.navbar{background:rgba(255,255,255,.94)!important;backdrop-filter:blur(12px);border-bottom:1px solid var(--be-line);box-shadow:0 3px 18px #10233f08}
.navbar-brand{font-weight:800;letter-spacing:-.7px;color:var(--be-ink)!important;font-size:1.35rem}.brand-mark{display:inline-grid;place-items:center;background:#eaf2ff;color:var(--be-blue);width:34px;height:34px;border-radius:11px;margin-right:8px}
.nav-link{font-weight:600;color:#40516a!important;padding:.7rem .85rem!important}.nav-link:hover,.nav-link.active{color:var(--be-blue)!important}
.btn{border-radius:10px;font-weight:650;padding:.68rem 1.1rem}.btn-primary{background:var(--be-blue);border-color:var(--be-blue);box-shadow:0 7px 18px #0d6efd25}.btn-primary:hover{background:#0959cf}
main.container{max-width:1180px;min-height:calc(100vh - 150px)}
.card,.surface{border:1px solid var(--be-line);border-radius:18px;box-shadow:0 12px 34px #10233f0b;background:#fff}
.card-body{padding:1.35rem}.text-muted{color:var(--be-muted)!important}
.hero{position:relative;overflow:hidden;border-radius:24px;min-height:390px;background:linear-gradient(90deg,rgba(7,24,44,.92),rgba(7,24,44,.66) 48%,rgba(7,24,44,.08)),url('https://images.unsplash.com/photo-1486262715619-67b85e0b08d3?auto=format&fit=crop&w=1800&q=85') center/cover;color:white;display:flex;align-items:center;padding:clamp(2rem,6vw,5rem);box-shadow:0 18px 45px #10233f20}
.hero h1{font-size:clamp(2.3rem,5vw,4.2rem);font-weight:800;letter-spacing:-2px;line-height:1.08;max-width:620px}.hero p{font-size:1.08rem;color:#e3ebf5;max-width:490px;line-height:1.7}
.section-kicker{color:var(--be-blue);font-size:.76rem;text-transform:uppercase;letter-spacing:1.5px;font-weight:800}
.feature-icon{width:48px;height:48px;display:grid;place-items:center;border-radius:14px;background:#edf4ff;color:var(--be-blue);font-size:1.35rem}
.service-photo{height:155px;object-fit:cover;border-radius:14px 14px 0 0;width:100%}.service-card{overflow:hidden;transition:transform .2s,box-shadow .2s}.service-card:hover{transform:translateY(-4px);box-shadow:0 18px 38px #10233f15}
.auth-wrap{max-width:470px;margin:2rem auto}.auth-card{padding:clamp(1.5rem,4vw,2.5rem)}.auth-logo{width:58px;height:58px;border-radius:18px;background:#eaf2ff;color:var(--be-blue);display:grid;place-items:center;font-size:1.7rem;margin:0 auto 1rem}
.form-control,.form-select{border-radius:10px;border-color:#dce5f0;padding:.75rem .9rem}.form-control:focus,.form-select:focus{border-color:#80b4ff;box-shadow:0 0 0 .2rem #0d6efd18}
.slot{min-width:100px;margin:.25rem}.stat-card{display:flex;align-items:center;gap:14px}.stat-icon{width:48px;height:48px;border-radius:14px;display:grid;place-items:center;background:#eaf2ff;color:var(--be-blue);font-size:1.3rem}
.table thead th{font-size:.78rem;text-transform:uppercase;letter-spacing:.4px;color:#64748b;background:#f7f9fc;white-space:nowrap}.table td{vertical-align:middle}.badge{padding:.5em .75em;border-radius:30px}
footer{background:#10233f;color:#d7e2f1;margin-top:3rem}footer a{color:#d7e2f1;text-decoration:none}
[data-bs-theme=dark] body{background:#101827;color:#e8eef7}[data-bs-theme=dark] .navbar,[data-bs-theme=dark] .card,[data-bs-theme=dark] .surface{background:#182438!important;color:#e8eef7;border-color:#2b3b53}[data-bs-theme=dark] .nav-link{color:#d3deec!important}[data-bs-theme=dark] .table{--bs-table-bg:#182438;--bs-table-color:#e8eef7}[data-bs-theme=dark] .table thead th{background:#213149;color:#d3deec}
@media(max-width:767px){.hero{min-height:360px;background-position:58% center}.hero h1{letter-spacing:-1.2px}.navbar-nav{padding:.5rem 0}.stat-card{padding:1rem!important}.table{font-size:.88rem}}\n@media print{.navbar,footer,.no-print,button{display:none!important}body{background:#fff!important}.card,.surface{box-shadow:none!important;border:0!important}.container{max-width:100%!important}}
</style></head><body>
<nav class="navbar navbar-expand-lg sticky-top"><div class="container">
<a class="navbar-brand d-flex align-items-center" href="index.php"><span class="brand-mark"><i class="bi bi-tools"></i></span>BookEase</a>
<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="mainNav"><ul class="navbar-nav ms-auto align-items-lg-center">
<?php
$links = !$u ? ['login.php' => 'Login', 'signup.php' => 'Sign up']
  : ($u['role'] == 'admin' ? ['admin.php' => 'Dashboard', 'admin_services.php' => 'Manage Services', 'logout.php' => 'Logout']
  : ['book.php' => 'Book a Service', 'my_bookings.php' => 'My Bookings', 'logout.php' => 'Logout']);
foreach (['index.php' => 'Home', 'services.php' => 'Services'] + $links as $h => $t) echo "<li class='nav-item'><a class='nav-link' href='$h'>$t</a></li>";
?>
<li class="nav-item"><button class="btn btn-sm btn-outline-primary ms-lg-2" onclick="th()" title="Toggle dark mode"><i class="bi bi-moon-stars"></i></button></li>
</ul></div></div></nav>
<main class="container py-4"><?= flash() ?>
