<?php require 'config.php'; need(); header('Content-Type: application/json');
$d = $_GET['date'] ?? ''; $sid = (int)($_GET['service_id'] ?? 0);
$q = $db->prepare("SELECT duration_minutes FROM services WHERE id=?"); $q->bind_param('i', $sid); $q->execute();
$sv = $q->get_result()->fetch_assoc();
echo json_encode($sv && preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && $d >= date('Y-m-d') ? free_slots($db, $d, $sv['duration_minutes'], (int)($_GET['skip'] ?? 0)) : []);
