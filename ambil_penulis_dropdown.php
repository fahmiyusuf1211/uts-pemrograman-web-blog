<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

error_reporting(0);
ini_set('display_errors', 0);

$query = "SELECT id_penulis, nama_penulis FROM penulis ORDER BY nama_penulis ASC";
$result = mysqli_query($koneksi, $query);

$data = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
}

echo json_encode($data);
?>