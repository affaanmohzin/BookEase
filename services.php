<?php require 'config.php';
$rows = $db->query("SELECT s.*,ROUND(AVG(r.rating),1) avg_r,COUNT(r.id) n FROM services s LEFT JOIN reviews r ON r.service_id=s.id WHERE s.is_active=1 GROUP BY s.id");
include 'header.php'; ?>
<div class="text-center mb-4"><div class="section-kicker">Expert auto care</div><h2 class="fw-bold">Services for every mile</h2><p class="text-muted">Choose the right service for your vehicle and book a time that works for you.</p></div>
<div class="row g-4">
<?php $photos=['photo-1486262715619-67b85e0b08d3','photo-1486006920555-c77dcf18193c','photo-1492144534655-ae79c964c9d7','photo-1504222490345-c075b6008014','photo-1489824904134-891ab64532f1','photo-1517524206127-48bbd363f3d7']; $i=0; while ($s = $rows->fetch_assoc()): $photo=$photos[$i++ % count($photos)]; ?>
<div class="col-md-6 col-lg-4"><div class="card service-card h-100"><img class="service-photo" src="https://images.unsplash.com/<?=$photo?>?auto=format&fit=crop&w=900&q=80" alt="Automotive service"><div class="card-body d-flex flex-column">
<h5 class="fw-bold"><?= e($s['name']) ?></h5><p class="text-muted"><?= e($s['description']) ?></p>
<div class="d-flex justify-content-between align-items-center mb-2"><strong class="fs-5 text-primary">$<?= number_format($s['price'],2) ?></strong><span class="small text-muted"><i class="bi bi-clock me-1"></i><?= (int)$s['duration_minutes'] ?> min</span></div>
<p class="text-warning small"><?= $s['n'] ? str_repeat('★', round($s['avg_r'])) . " <span class='text-muted'>({$s['avg_r']}, {$s['n']} reviews)</span>" : '<span class="text-muted">No reviews yet</span>' ?></p>
<a class="btn btn-primary mt-auto" href="book.php?service=<?= $s['id'] ?>">Book this service <i class="bi bi-arrow-right ms-1"></i></a></div></div></div>
<?php endwhile; ?></div>
<?php include 'footer.php'; ?>