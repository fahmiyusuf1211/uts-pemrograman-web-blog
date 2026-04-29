<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$judul       = isset($_POST['judul']) ? trim($_POST['judul']) : '';
$id_penulis  = isset($_POST['id_penulis']) ? (int)$_POST['id_penulis'] : 0;
$id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
$isi_artikel = isset($_POST['isi_artikel']) ? trim($_POST['isi_artikel']) : '';

if ($judul === '' || $id_penulis <= 0 || $id_kategori <= 0 || $isi_artikel === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Semua field artikel wajib diisi."
    ]);
    exit;
}

if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === UPLOAD_ERR_NO_FILE) {
    echo json_encode([
        "status" => "error",
        "message" => "Gambar artikel wajib diupload."
    ]);
    exit;
}

if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode([
        "status" => "error",
        "message" => "Upload gambar gagal."
    ]);
    exit;
}

if ($_FILES['gambar']['size'] > 2 * 1024 * 1024) {
    echo json_encode([
        "status" => "error",
        "message" => "Ukuran gambar maksimal 2 MB."
    ]);
    exit;
}

$tmpName = $_FILES['gambar']['tmp_name'];

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $tmpName);
finfo_close($finfo);

$allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];

if (!isset($allowed[$mime])) {
    echo json_encode([
        "status" => "error",
        "message" => "Format gambar harus JPG, PNG, atau WEBP."
    ]);
    exit;
}

$ext = $allowed[$mime];
$namaFile = 'artikel_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
$target = __DIR__ . '/uploads_artikel/' . $namaFile;

if (!move_uploaded_file($tmpName, $target)) {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menyimpan file gambar."
    ]);
    exit;
}

$tanggal_publish = date('Y-m-d');

$sql = "INSERT INTO artikel (judul_artikel, isi_artikel, gambar, id_penulis, id_kategori, tanggal_publish) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    if (file_exists($target)) unlink($target);
    echo json_encode([
        "status" => "error",
        "message" => "Prepare statement gagal: " . mysqli_error($koneksi)
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "sssiis", $judul, $isi_artikel, $namaFile, $id_penulis, $id_kategori, $tanggal_publish);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Artikel berhasil ditambahkan."
    ]);
} else {
    if (file_exists($target)) unlink($target);
    echo json_encode([
        "status" => "error",
        "message" => "Gagal menyimpan artikel: " . mysqli_error($koneksi)
    ]);
}

mysqli_stmt_close($stmt);
?>