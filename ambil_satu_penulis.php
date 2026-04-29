<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

try {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id <= 0) {
        echo json_encode([
            'status' => 'error',
            'message' => 'ID penulis tidak valid.'
        ]);
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT id_penulis, nama_penulis, username, password, foto FROM penulis WHERE id_penulis = ?");
    if (!$stmt) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Prepare query gagal: ' . mysqli_error($conn)
        ]);
        exit;
    }

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    if (!$data) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data penulis tidak ditemukan.'
        ]);
        exit;
    }

    echo json_encode([
        'status' => 'success',
        'data' => $data
    ]);

} catch (Throwable $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>