<?php
header("Content-Type: application/json");

// ID lokasi BMKG (contoh Sidoarjo)
$idKota = "501195"; 

// URL BMKG JSON
$url = "https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=35.15.08.1006";

// Ambil data dari BMKG
$response = file_get_contents($url);

// Jika gagal
if (!$response) {
    echo json_encode([
        "status" => false,
        "message" => "Gagal mengambil data BMKG"
    ]);
    exit;
}

$data = json_decode($response, true);

// Ambil data cuaca terdekat (indeks 0)
$cuaca      = $data[0]["cuaca"];
$suhu       = $data[0]["tempC"];
$kelembapan = $data[0]["humidity"];

$statusHujan = (stripos($cuaca, "Hujan") !== false) ? "Hujan" : "Tidak Hujan";

// Output JSON API
echo json_encode([
    "status" => true,
    "cuaca" => $cuaca,
    "suhu" => $suhu,
    "kelembapan" => $kelembapan,
    "status_hujan" => $statusHujan
]);
?>
