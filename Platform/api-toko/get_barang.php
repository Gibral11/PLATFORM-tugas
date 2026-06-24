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

$cari     = isset($_GET['cari']) ? mysqli_real_escape_string($koneksi, $_GET['cari']) : '';
$page     = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 5;
$offset   = ($page - 1) * $per_page;

$where = $cari ? "WHERE nama_barang LIKE '%$cari%'" : '';
$total_result = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM barang $where");
$total_row    = mysqli_fetch_assoc($total_result);
$total_data   = intval($total_row['total']);
$total_page   = ceil($total_data / $per_page);

$query = "SELECT * FROM barang $where ORDER BY id DESC LIMIT $per_page OFFSET $offset";
$hasil = mysqli_query($koneksi, $query);

$data_barang = [];
while ($baris = mysqli_fetch_assoc($hasil)) {
    $data