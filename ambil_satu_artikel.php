<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    echo json_encode([
        "status" => "error",
        "message" => "ID artikel tidak valid."
    ]);
    exit;
}

$sql = "SELECT * FROM artikel WHERE id_artikel = ?";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare statement gagal: " . mysqli_error($koneksi)
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($row = mysqli_fetch_assoc($result)) {
    echo json_encode([
        "status" => "success",
        "data" => $row
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Data artikel tidak ditemukan."
    ]);
}

mysqli_stmt_close($stmt);
?>