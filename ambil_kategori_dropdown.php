<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

error_reporting(0);
ini_set('display_errors', 0);

$query = "SELECT id_kategori, nama_kategori FROM kategori_artikel ORDER BY nama_kategori ASC";
$result = mysqli_query($koneksi, $query);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>