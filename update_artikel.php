<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$id_artikel  = isset($_POST['id_artikel']) ? (int)$_POST['id_artikel'] : 0;
$judul       = isset($_POST['judul']) ? trim($_POST['judul']) : '';
$id_penulis  = isset($_POST['id_penulis']) ? (int)$_POST['id_penulis'] : 0;
$id_kategori = isset($_POST['id_kategori']) ? (int)$_POST['id_kategori'] : 0;
$isi_artikel = isset($_POST['isi_artikel']) ? trim($_POST['isi_artikel']) : '';

if ($id_artikel <= 0 || $judul === '' || $id_penulis <= 0 || $id_kategori <= 0 || $isi_artikel === '') {
    echo json_encode([
        "status" => "error",
        "message" => "Semua field artikel wajib diisi."
    ]);
    exit;
}

// ambil data lama
$sqlOld = "SELECT gambar FROM artikel WHERE id_artikel = ?";
$stmtOld = mysqli_prepare($koneksi, $sqlOld);

if (!$stmtOld) {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal mengambil data lama."
    ]);
    exit;
}

mysqli_stmt_bind_param($stmtOld, "i", $id_artikel);
mysqli_stmt_execute($stmtOld);
$resultOld = mysqli_stmt_get_result($stmtOld);
$oldData = mysqli_fetch_assoc($resultOld);
mysqli_stmt_close($stmtOld);

if (!$oldData) {
    echo json_encode([
        "status" => "error",
        "message" => "Data artikel tidak ditemukan."
    ]);
    exit;
}

$gambarLama = $oldData['gambar'];
$namaFileBaru = $gambarLama;

// jika upload gambar baru
if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] !== UPLOAD_ERR_NO_FILE) {

    if ($_FILES['gambar']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode([
            "status" => "error",
            "message" => "Upload gambar baru gagal."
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
    $namaFileBaru = 'artikel_' . time() . '_' . mt_rand(1000,9999) . '.' . $ext;
    $targetBaru = __DIR__ . '/uploads_artikel/' . $namaFileBaru;

    if (!move_uploaded_file($tmpName, $targetBaru)) {
        echo json_encode([
            "status" => "error",
            "message" => "Gagal menyimpan gambar baru."
        ]);
        exit;
    }

    if (!empty($gambarLama) && $gambarLama !== 'default.png') {
        $pathLama = __DIR__ . '/uploads_artikel/' . $gambarLama;
        if (file_exists($pathLama)) {
            @unlink($pathLama);
        }
    }
}

$sql = "UPDATE artikel 
        SET judul_artikel = ?, isi_artikel = ?, gambar = ?, id_penulis = ?, id_kategori = ?
        WHERE id_artikel = ?";

$stmt = mysqli_prepare($koneksi, $sql);

if (!$stmt) {
    echo json_encode([
        "status" => "error",
        "message" => "Prepare update gagal: " . mysqli_error($koneksi)
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "sssiii", $judul, $isi_artikel, $namaFileBaru, $id_penulis, $id_kategori, $id_artikel);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Artikel berhasil diupdate."
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Gagal update artikel: " . mysqli_error($koneksi)
    ]);
}

mysqli_stmt_close($stmt);
?>