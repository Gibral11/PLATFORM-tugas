<?php
include "koneksi.php";

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Ambil 10 barang dengan harga tertinggi
$query = "SELECT nama_barang, harga FROM barang ORDER BY harga DESC LIMIT 10";
$hasil = mysqli_query($koneksi, $query);

$labels = [];
$values = [];

while ($baris = mysqli_fetch_assoc($hasil)) {
    $labels[] = $baris['nama_barang'];
    $values[] = intval($baris['harga']);
}

echo json_encode([
    "status" => "success",
    "labels" => $labels,
    "values" => $values
]);
?>