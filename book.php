<?php
require 'config.php';
need('customer');
$uid = me()['id'];
$rid = (int)($_GET['reschedule'] ?? $_POST['rid'] ?? 0);
$cur = null;
if ($rid) {
  $q = $db->prepare("SELECT * FROM bookings WHERE id=? AND user_id=? AND status IN('pending','confirmed')");
  $q->bind_param('ii', $rid, $uid); $q->execute(); $cur = $q->get_result()->fetch_assoc();
  if (!$cur) { flash('danger', 'This booking cannot be rescheduled.'); header('Location: my_bookings.php'); exit; }
}
$services = $db->query("SELECT * FROM services WHERE is_active=1")->fetch_all(MYSQLI_ASSOC);
$sel = $cur['service_id'] ?? (int)($_GET['service'] ?? $_POST['service_id'] ?? ($services[0]['id'] ?? 0));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $sid = (int)($_POST['service_id'] ?? 0); $d = $_POST['date'] ?? ''; $t = $_POST['time'] ?? '';
  $make = trim($_POST['vehicle_make'] ?? ''); $model = trim($_POST['vehicle_model'] ?? '');
  $plate = strtoupper(trim($_POST['vehicle_plate'] ?? '')); $notes = trim($_POST['notes'] ?? '');
  $q = $db->prepare("SELECT * FROM services WHERE id=? AND is_active=1"); $q->bind_param('i', $sid); $q->execute(); $sv = $q->get_result()->fetch_assoc();
  $validDate = preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d) && date('Y-m-d', strtotime($d)) === $d && $d >= date('Y-m-d');
  if (!$sv || !$validDate || !$t || !$make || !$model || !$plate || strlen($notes) > 1000) {
    flash('danger', 'Please complete the required vehicle and appointment details.');
  } else {
    $db->begin_transaction();
    $lock = $db->prepare("SELECT id FROM bookings WHERE booking_date=? FOR UPDATE"); $lock->bind_param('s', $d); $lock->execute(); $lock->get_result()->fetch_all();
    if (!in_array($t, free_slots($db, $d, $sv['duration_minutes'], $rid), true)) {
      $db->rollback(); flash('danger', 'That time is no longer available. Please choose another slot.');
    } else {
      $start = $t . ':00'; $end = date('H:i:s', strtotime("$d $start") + $sv['duration_minutes'] * 60);
      if ($rid) {
        $q = $db->prepare("UPDATE bookings SET service_id=?,booking_date=?,start_time=?,end_time=?,price_at_booking=?,vehicle_make=?,vehicle_model=?,vehicle_plate=?,notes=? WHERE id=? AND user_id=?");
        $q->bind_param('isssdssssii', $sid, $d, $start, $end, $sv['price'], $make, $model, $plate, $notes, $rid, $uid); $q->execute();
        $msg = 'Your booking has been rescheduled.';
      } else {
        $q = $db->prepare("INSERT INTO bookings(user_id,service_id,booking_date,start_time,end_time,price_at_booking,vehicle_make,vehicle_model,vehicle_plate,notes) VALUES(?,?,?,?,?,?,?,?,?,?)");
        $q->bind_param('iisssdssss', $uid, $sid, $d, $start, $end, $sv['price'], $make, $model, $plate, $notes); $q->execute();
        $bid = $db->insert_id; $code = sprintf('BK-%s-%04d', date('Y'), $bid);
        $up = $db->prepare("UPDATE bookings SET booking_code=? WHERE id=?"); $up->bind_param('si', $code, $bid); $up->execute();
        $msg = "Booking received. Your reference is $code. We will confirm it shortly.";
      }
      $db->commit(); flash('success', $msg); header('Location: my_bookings.php'); exit;
    }
  }
}
include 'header.php';
?>
<div class="mb-4"><div class="section-kicker">Schedule your visit</div><h2 class="fw-bold"><?= $rid ? 'Reschedule your service' : 'Book a service appointment' ?></h2><p class="text-muted">Tell us about your vehicle, then choose a convenient appointment.</p></div>
<div class="row g-4">
<div class="col-lg-8">
<form method="post" class="card card-body p-4">
<input type="hidden" name="rid" value="<?= $rid ?>">
<h5 class="fw-bold mb-3">1. Service and vehicle</h5>
<label class="form-label fw-semibold">Select service</label>
<select id="service" name="service_id" class="form-select mb-3" required>
<?php foreach ($services as $sv): ?><option value="<?= (int)$sv['id'] ?>" <?= $sv['id'] == $sel ? 'selected' : '' ?>><?= e($sv['name']) ?> — $<?= number_format($sv['price'],2) ?> · <?= (int)$sv['duration_minutes'] ?> min</option><?php endforeach; ?>
</select>
<div class="row g-3">
<div class="col-md-6"><label class="form-label fw-semibold">Vehicle make</label><input class="form-control" name="vehicle_make" placeholder="e.g. Toyota" value="<?= e($cur['vehicle_make'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Vehicle model</label><input class="form-control" name="vehicle_model" placeholder="e.g. Corolla" value="<?= e($cur['vehicle_model'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Registration number</label><input class="form-control" name="vehicle_plate" placeholder="Vehicle registration" value="<?= e($cur['vehicle_plate'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label fw-semibold">Appointment date</label><input type="date" id="date" name="date" class="form-control" value="<?= e($cur['booking_date'] ?? '') ?>" min="<?= date('Y-m-d') ?>" required></div>
</div>
<hr class="my-4"><h5 class="fw-bold mb-3">2. Choose a time</h5>
<div id="slots" class="mb-3"><span class="text-muted">Choose a date to see available appointments.</span></div>
<input type="hidden" name="time" id="time" value="<?= e(isset($cur['start_time']) ? substr($cur['start_time'],0,5) : '') ?>">
<label class="form-label fw-semibold mt-2">Additional notes <span class="text-muted fw-normal">(optional)</span></label>
<textarea class="form-control mb-3" name="notes" rows="3" maxlength="1000" placeholder="Describe any symptoms or special requests..."><?= e($cur['notes'] ?? '') ?></textarea>
<button class="btn btn-primary btn-lg w-100"><i class="bi bi-calendar-check me-2"></i><?= $rid ? 'Save changes' : 'Request appointment' ?></button>
<p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle me-1"></i>Your appointment remains pending until the service team confirms it.</p>
</form></div>
<div class="col-lg-4"><div class="card p-4"><div class="feature-icon mb-3"><i class="bi bi-shield-check"></i></div><h5 class="fw-bold">Service you can trust</h5><p class="text-muted mb-0">Our team will review your request and confirm the appointment. You can view updates and your booking reference in My Bookings.</p></div></div>
</div>
<script>
const dateInput=document.getElementById('date'), serviceInput=document.getElementById('service'), slotBox=document.getElementById('slots'), timeInput=document.getElementById('time');
function loadSlots(){
  if(!dateInput.value){slotBox.innerHTML='<span class="text-muted">Choose a date to see available appointments.</span>';return;}
  slotBox.innerHTML='<span class="text-muted"><span class="spinner-border spinner-border-sm me-2"></span>Checking availability…</span>';
  fetch(`get_slots.php?date=${encodeURIComponent(dateInput.value)}&service_id=${encodeURIComponent(serviceInput.value)}&skip=<?= $rid ?>`)
  .then(r=>{if(!r.ok)throw new Error('Availability unavailable');return r.json();})
  .then(slots=>{
    slotBox.innerHTML='';
    if(!slots.length){timeInput.value='';slotBox.innerHTML='<span class="text-muted">No available appointments for this date. Please choose another day.</span>';return;}
    slots.forEach(slot=>{
      const button=document.createElement('button');button.type='button';button.className='btn slot m-1 '+(timeInput.value===slot?'btn-primary':'btn-outline-primary');button.textContent=slot;
      button.setAttribute('aria-pressed',timeInput.value===slot?'true':'false');
      button.addEventListener('click',()=>{timeInput.value=slot;slotBox.querySelectorAll('button').forEach(b=>{b.className='btn slot m-1 btn-outline-primary';b.setAttribute('aria-pressed','false');});button.className='btn slot m-1 btn-primary';button.setAttribute('aria-pressed','true');});
      slotBox.appendChild(button);
    });
  }).catch(()=>{slotBox.innerHTML='<span class="text-danger">Could not load availability. Please refresh and try again.</span>';});
}
dateInput.addEventListener('change',()=>{timeInput.value='';loadSlots();});serviceInput.addEventListener('change',()=>{timeInput.value='';loadSlots();});if(dateInput.value)loadSlots();
</script>
<?php include 'footer.php'; ?>
