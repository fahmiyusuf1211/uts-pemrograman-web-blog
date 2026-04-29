<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;

if ($id_kategori <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "ID kategori tidak valid."
    ]);
    exit;
}

$sql = "DELETE FROM kategori_artikel WHERE id_kategori = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare delete gagal: " . mysqli_error($koneksi)
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id_kategori);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Kategori berhasil dihapus."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menghapus kategori: " . mysqli_error($koneksi)
    ]);
}

mysqli_stmt_close($stmt);
?>