<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$sql = "SELECT id_kategori, nama_kategori, keterangan FROM kategori_artikel ORDER BY id_kategori DESC";
$result = mysqli_query($koneksi, $sql);

if (!$result) {
    echo json_encode([]);
    exit;
}

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>