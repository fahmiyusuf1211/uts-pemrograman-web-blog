<?php
// non-display errors to output, but log them
ini_set('display_errors', 0);
ini_set('log_errors', 1);

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "db_blog";

// create connection and set charset
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Koneksi database gagal: " . mysqli_connect_error()
    ]);
    exit;
}
mysqli_set_charset($conn, 'utf8mb4');

// compatibility alias: many files use $koneksi variable
$koneksi = $conn;
?>