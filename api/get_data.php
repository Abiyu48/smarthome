<?php
// File: smarthome/api/get_data.php
include __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');


$adm4 = isset($_GET['adm4']) ? $conn->real_escape_string($_GET['adm4']) : null;


// sensor terakhir
$sq = "SELECT * FROM sensor_data ORDER BY created_at DESC LIMIT 1";
$rs = $conn->query($sq);
$sensor = $rs ? $rs->fetch_assoc() : null;


// bmkg terakhir
if ($adm4) $qb = "SELECT * FROM bmkg_data WHERE adm4_code='{$adm4}' ORDER BY created_at DESC LIMIT 1";
else $qb = "SELECT * FROM bmkg_data ORDER BY created_at DESC LIMIT 1";
$rb = $conn->query($qb);
$bmkg = $rb ? $rb->fetch_assoc() : null;


// prediction (simple reuse logic from predict.php)
$status = 'Aman';
$reason = [];
if ($bmkg && stripos($bmkg['deskripsi'], 'hujan') !== false) {
$status = 'Hujan Tinggi (BMKG)';
$reason[] = 'BMKG: '.($bmkg['deskripsi'] ?? '');
}
if ($sensor) {
if ($sensor['kelembapan'] !== null && intval($sensor['kelembapan']) > 85) {
if ($status === 'Aman') $status = 'Potensi Hujan (Sensor kelembapan tinggi)';
$reason[] = 'Sensor kelembapan ' . $sensor['kelembapan'];
}
}


echo json_encode(['sensor'=>$sensor, 'bmkg'=>$bmkg, 'predict'=>['status'=>$status,'reason'=>$reason]]);