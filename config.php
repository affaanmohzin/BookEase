<?php
session_start();
$db = new mysqli('localhost', 'root', '', 'bookease_db');
if ($db->connect_error) die('Database connection failed');
function e($s) { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function me() { return $_SESSION['user'] ?? null; }
function need($role = null) {
  $u = me();
  if (!$u) { header('Location: login.php'); exit; }
  if ($role && $u['role'] !== $role) { http_response_code(403); die('Access denied'); }
}
function flash($t = null, $m = null) {
  if ($t) { $_SESSION['f'] = [$t, $m]; return; }
  if (!empty($_SESSION['f'])) { [$t, $m] = $_SESSION['f']; unset($_SESSION['f']); return "<div class='alert alert-$t'>" . e($m) . "</div>"; }
}
function badge($s) {
  $map = ['pending' => 'warning text-dark', 'confirmed' => 'primary', 'completed' => 'success', 'cancelled' => 'danger']; $c = $map[$s] ?? 'secondary';
  return "<span class='badge bg-$c'>" . ucfirst($s) . "</span>";
}
// Overlap rule: new starts before old ends AND new ends after old starts
function clash($db, $d, $s, $en, $skip = 0) {
  $q = $db->prepare("SELECT COUNT(*) FROM bookings WHERE booking_date=? AND status IN('pending','confirmed') AND start_time<? AND end_time>? AND id<>?");
  $q->bind_param('sssi', $d, $en, $s, $skip); $q->execute(); $q->bind_result($n); $q->fetch(); $q->close();
  return $n > 0;
}
// Free start times (every 30 min) for a date and service duration
function free_slots($db, $date, $dur, $skip = 0) {
  $dow = (int)date('w', strtotime($date));
  $h = $db->query("SELECT * FROM business_hours WHERE day_of_week=$dow")->fetch_assoc();
  if (!$h || $h['is_closed']) return [];
  $out = []; $close = strtotime("$date {$h['close_time']}");
  for ($t = strtotime("$date {$h['open_time']}"); $t + $dur * 60 <= $close; $t += 1800) {
    if ($t < time()) continue;
    if (clash($db, $date, date('H:i:s', $t), date('H:i:s', $t + $dur * 60), $skip)) continue;
    $out[] = date('H:i', $t);
  }
  return $out;
}
