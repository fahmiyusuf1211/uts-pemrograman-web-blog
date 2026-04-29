<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$nama_kategori = isset($_POST['nama_kategori']) ? trim($_POST['nama_kategori']) : '';
$keterangan    = isset($_POST['keterangan']) ? trim($_POST['keterangan']) : '';

if ($nama_kategori === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Nama kategori wajib diisi."
    ]);
    exit;
}

$sql = "INSERT INTO kategori_artikel (nama_kategori, keterangan) VALUES (?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare statement gagal: " . mysqli_error($koneksi)
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "ss", $nama_kategori, $keterangan);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Kategori berhasil ditambahkan."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menambahkan kategori: " . mysqli_error($koneksi)
    ]);
}

mysqli_stmt_close($stmt);
?>