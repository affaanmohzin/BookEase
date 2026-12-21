<?php require 'config.php'; include 'header.php';
$featured = $db->query("SELECT * FROM services WHERE is_active=1 ORDER BY id LIMIT 3"); $homePhotos=['photo-1486262715619-67b85e0b08d3','photo-1486006920555-c77dcf18193c','photo-1492144534655-ae79c964c9d7']; $homeI=0; ?>
<section class="hero mb-5"><div><div class="mb-3"><span class="badge bg-primary-subtle text-primary">BOOK YOUR GARAGE VISIT ONLINE</span></div>
<h1>Car care made easy. <span class="text-info">Book in seconds.</span></h1>
<p>From routine maintenance to expert repairs, get your vehicle back on the road with trusted technicians and convenient appointment times.</p>
<a class="btn btn-primary btn-lg" href="services.php">Explore services <i class="bi bi-arrow-right ms-2"></i></a>
</div></section>
<section class="mb-5"><div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3"><div><div class="section-kicker">What we do</div><h2 class="fw-bold mb-0">Popular services</h2></div><a href="services.php" class="fw-semibold text-decoration-none">View all services <i class="bi bi-arrow-right"></i></a></div>
<div class="row g-4"><?php while($s=$featured->fetch_assoc()): ?>
<div class="col-md-4"><div class="card service-card h-100"><img class="service-photo" src="https://images.unsplash.com/<?=$homePhotos[$homeI++ % count($homePhotos)]?>?auto=format&fit=crop&w=900&q=80" alt="Vehicle maintenance"><div class="card-body"><h5 class="fw-bold"><?=e($s['name'])?></h5><p class="text-muted"><?=e($s['description'])?></p><div class="d-flex justify-content-between align-items-center"><strong>$<?=number_format($s['price'],2)?></strong><span class="text-muted small"><?= (int)$s['duration_minutes']?> min</span></div><a href="book.php?service=<?=$s['id']?>" class="btn btn-outline-primary w-100 mt-3">Book service</a></div></div></div>
<?php endwhile; ?></div></section>
<section class="py-4 mb-4"><div class="text-center mb-4"><div class="section-kicker">Simple process</div><h2 class="fw-bold">How it works</h2><p class="text-muted">Get your car serviced in three easy steps.</p></div><div class="row g-3">
<?php foreach ([['1','Choose a service','Select the maintenance or repair your vehicle needs','bi-wrench-adjustable'],['2','Pick a time','Choose a date and an available appointment slot','bi-calendar2-check'],['3','Get confirmed','Receive your booking details and bring your car in','bi-check2-circle']] as $step): ?>
<div class="col-md-4"><div class="card h-100"><div class="card-body text-center p-4"><div class="feature-icon mx-auto mb-3"><i class="bi <?=$step[3]?>"></i></div><h5 class="fw-bold"><?=$step[1]?></h5><p class="text-muted mb-0"><?=$step[2]?></p></div></div></div>
<?php endforeach; ?></div></section>
<section class="surface p-4 p-md-5 d-md-flex align-items-center justify-content-between mb-4"><div><div class="section-kicker">Ready when you are</div><h3 class="fw-bold mb-1">Give your car the care it deserves.</h3><p class="text-muted mb-md-0">Book a convenient time with our service team.</p></div><a class="btn btn-primary mt-3 mt-md-0" href="services.php">Book an appointment</a></section>
<?php include 'footer.php'; ?>