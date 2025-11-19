<?php
// File: smarthome/api/insert_data.php
include __DIR__ . '/../includes/db.php';
header('Content-Type: application/json');


$token_expected = 'YOUR_SIMPLE_TOKEN_123'; // ganti dengan token acak lalu gunakan di ESP32
$token = isset($_REQUEST['token']) ? $_REQUEST['token'] : null;
if ($token !== $token_expected) {
echo json_encode(['status'=>'error','msg'=>'invalid_token']);
exit;
}


$suhu = isset($_REQUEST['suhu']) ? floatval($_REQUEST['suhu']) : null;
$hum = isset($_REQUEST['hum']) ? intval($_REQUEST['hum']) : null;
$device = isset($_REQUEST['device']) ? $_REQUEST['device'] : 'esp32';
$rain = isset($_REQUEST['rain']) ? intval($_REQUEST['rain']) : null;
$ldr = isset($_REQUEST['ldr']) ? intval($_REQUEST['ldr']) : null;


if ($suhu === null || $hum === null) {
echo json_encode(['status'=>'error','msg'=>'missing_params']);
exit;
}


$stmt = $conn->prepare("INSERT INTO sensor_data (device_id, suhu, kelembapan, rain_sensor, ldr) VALUES (?, ?, ?, ?, ?)");
if ($stmt) {
$stmt->bind_param('sdiii', $device, $suhu, $hum, $rain, $ldr);
$ok = $stmt->execute();
$stmt->close();
} else {
// fallback
$device_e = $conn->real_escape_string($device);
$sql = "INSERT INTO sensor_data (device_id, suhu, kelembapan, rain_sensor, ldr) VALUES ('{$device_e}', {$suhu}, {$hum}, ".($rain===null?'NULL':$rain).", ".($ldr===null?'NULL':$ldr).")";
$ok = $conn->query($sql);
}


if ($ok) echo json_encode(['status'=>'ok']);
else echo json_encode(['status'=>'error','msg'=>$conn->error]);