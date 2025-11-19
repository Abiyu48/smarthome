<?php
// File: smarthome/api/predict.php
include __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');


$adm4 = isset($_GET['adm4']) ? $conn->real_escape_string($_GET['adm4']) : null;


// ambil sensor terakhir
$q = "SELECT suhu, kelembapan, rain_sensor, ldr, created_at FROM sensor_data ORDER BY created_at DESC LIMIT 1";
$res = $conn->query($q);
$sensor = $res ? $res->fetch_assoc() : null;


// ambil bmkg terakhir untuk adm4 (jika adm4 disediakan) atau ambil terakhir secara global
if ($adm4) {
$q2 = "SELECT * FROM bmkg_data WHERE adm4_code='{$adm4}' ORDER BY created_at DESC LIMIT 1";
} else {
$q2 = "SELECT * FROM bmkg_data ORDER BY created_at DESC LIMIT 1";
}
$res2 = $conn->query($q2);
$bmkg = $res2 ? $res2->fetch_assoc() : null;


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
if ($sensor['suhu'] !== null && floatval($sensor['suhu']) < 24 && intval($sensor['kelembapan']) > 75) {
if ($status === 'Aman') $status = 'Potensi Hujan (Suhu turun & kelembapan tinggi)';
$reason[] = 'Suhu rendah + kelembapan tinggi';
}
}


// jika status bukan aman, kirim perintah ke ESP32 (opsional)
$esp_ip = 'http://192.168.1.50'; // ganti dengan IP ESP32 di jaringanmu
if ($status !== 'Aman') {
// kirim HTTP sederhana (non-blocking lebih baik di production)
@file_get_contents($esp_ip . '/servo?close=1');
// catat di actions_log
$pstmt = $conn->prepare("INSERT INTO actions_log (action_type, payload) VALUES (?, ?)");
if ($pstmt) {
$atype = 'servo_command_close';
$payload = json_encode(['status'=>$status, 'reason'=>$reason]);
$pstmt->bind_param('ss', $atype, $payload);
$pstmt->execute();
$pstmt->close();
}
}


echo json_encode(['status'=>$status, 'reason'=>$reason, 'sensor'=>$sensor, 'bmkg'=>$bmkg]);