<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$id_kategori   = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
$nama_kategori = isset($_POST['nama_kategori']) ? trim($_POST['nama_kategori']) : '';
$keterangan    = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';

if ($id_kategori <= 0 || $nama_kategori === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Nama kategori wajib diisi."
    ]);
    exit;
}

$sql = "UPDATE kategori_artikel SET nama_kategori = ?, keterangan = ? WHERE id_kategori = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare update gagal: " . mysqli_error($koneksi)
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "ssi", $nama_kategori, $keterangan, $id_kategori);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Kategori berhasil diupdate."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal update kategori: " . mysqli_error($koneksi)
    ]);
}

mysqli_stmt_close($stmt);
?>