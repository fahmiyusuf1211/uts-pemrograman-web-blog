<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$id_artikel = isset($_POST['id_artikel']) ? (int)$_POST['id_artikel'] : 0;

if ($id_artikel <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "ID artikel tidak valid."
    ]);
    exit;
}

$sqlGet = "SELECT gambar FROM artikel WHERE id_artikel = ?";
$stmtGet = mysqli_prepare($koneksi, $sqlGet);

if (!$stmtGet) {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal mengambil data artikel."
    ]);
    exit;
}

mysqli_stmt_bind_param($stmtGet, "i", $id_artikel);
mysqli_stmt_execute($stmtGet);
$resultGet = mysqli_stmt_get_result($stmtGet);
$data = mysqli_fetch_assoc($resultGet);
mysqli_stmt_close($stmtGet);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Artikel tidak ditemukan."
    ]);
    exit;
}

$gambar = $data['gambar'];

$sql = "DELETE FROM artikel WHERE id_artikel = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare delete gagal."
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id_artikel);

if (mysqli_stmt_execute($stmt)) {

    if (!empty($gambar) && $gambar !== 'default.png') {
        $path = __DIR__ . '/uploads_artikel/' . $gambar;
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    echo json_encode([
        "status" => "success",
        "message" => "Artikel berhasil dihapus."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menghapus artikel: " . mysqli_error($koneksi)
    ]);
}

mysqli_stmt_close($stmt);
?>