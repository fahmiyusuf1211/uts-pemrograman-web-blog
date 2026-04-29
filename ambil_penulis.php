<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

try {
    $sql = "SELECT id_penulis, nama_penulis, username, password, foto FROM penulis ORDER BY id_penulis DESC";
    $result = mysqli_query($conn, $sql);

    $data = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    echo json_encode($data);

} catch (Throwable $e) {
    echo json_encode([]);
}
?>