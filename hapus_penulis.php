<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

error_reporting(0);
ini_set('display_errors', 0);

$id_penulis = isset($_POST['id_penulis']) ? intval($_POST['id_penulis']) : 0;

if ($id_penulis <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "ID penulis tidak valid."
    ]);
    exit;
}

$queryCek = "SELECT foto FROM penulis WHERE id_penulis = '$id_penulis'";
$resultCek = mysqli_query($koneksi, $queryCek);

if (!$resultCek || mysqli_num_rows($resultCek) == 0) {
    echo json_encode([
        "status" => "error",
        "message" => "Data penulis tidak ditemukan."
    ]);
    exit;
}

$data = mysqli_fetch_assoc($resultCek);

$queryHapus = "DELETE FROM penulis WHERE id_penulis = '$id_penulis'";
$resultHapus = mysqli_query($koneksi, $queryHapus);

if ($resultHapus) {
    if ($data['foto'] !== 'default.png' && file_exists('uploads_penulis/' . $data['foto'])) {
        unlink('uploads_penulis/' . $data['foto']);
    }

    echo json_encode([
        "status" => "success",
        "message" => "Data penulis berhasil dihapus."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menghapus data: " . mysqli_error($koneksi)
    ]);
}
?>