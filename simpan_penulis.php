<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

error_reporting(0);
ini_set('display_errors', 0);

$nama_penulis = isset($_POST['nama_penulis']) ? trim($_POST['nama_penulis']) : '';
$username     = isset($_POST['username']) ? trim($_POST['username']) : '';
$password     = isset($_POST['password']) ? trim($_POST['password']) : '';

if ($nama_penulis === '' || $username === '' || $password === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Semua field wajib harus diisi kecuali foto."
    ]);
    exit;
}

$nama_file_foto = 'default.png';

if (!is_dir(__DIR__ . '/uploads_penulis')) {
    mkdir(__DIR__ . '/uploads_penulis', 0777, true);
}

// NOTE: form uses name="foto_penulis" (lihat index.php), terima kedua kemungkinan agar lebih toleran
$fileKey = null;
if (isset($_FILES['foto_penulis'])) $fileKey = 'foto_penulis';
elseif (isset($_FILES['foto'])) $fileKey = 'foto';

if ($fileKey && isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] === 0) {
    $nama_asli   = $_FILES[$fileKey]['name'];
    $tmp_file    = $_FILES[$fileKey]['tmp_name'];
    $ukuran_file = $_FILES[$fileKey]['size'];

    $ext = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
    $ext_allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ext, $ext_allowed)) {
        echo json_encode([
            "status" => "error",
            "message" => "Format foto harus jpg, jpeg, png, gif, atau webp."
        ]);
        exit;
    }

    if ($ukuran_file > 2 * 1024 * 1024) {
        echo json_encode([
            "status" => "error",
            "message" => "Ukuran foto maksimal 2MB."
        ]);
        exit;
    }

    $nama_file_foto = 'penulis_' . time() . '_' . rand(100,999) . '.' . $ext;
    $tujuan = __DIR__ . '/uploads_penulis/' . $nama_file_foto;

    if (!move_uploaded_file($tmp_file, $tujuan)) {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal upload foto."
        ]);
        exit;
    }
}

// gunakan $conn (alias $koneksi juga tersedia)
$query = "INSERT INTO penulis (nama_penulis, username, password, foto)
          VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);
if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare statement gagal: " . mysqli_error($conn)
    ]);
    exit;
}
mysqli_stmt_bind_param($stmt, "ssss", $nama_penulis, $username, $password, $nama_file_foto);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Data penulis berhasil disimpan."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menyimpan data: " . mysqli_stmt_error($stmt)
    ]);
}
mysqli_stmt_close($stmt);
?>