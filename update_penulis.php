<?php
header('Content-Type: application/json');
require_once 'koneksi.php';

try {
    $id_penulis   = isset($_POST['id_penulis']) ? (int)$_POST['id_penulis'] : 0;
    $nama_penulis = isset($_POST['nama_penulis']) ? trim($_POST['nama_penulis']) : '';
    $username     = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password     = isset($_POST['password']) ? trim($_POST['password']) : '';

    // VALIDASI EDIT: password BOLEH kosong
    if ($id_penulis <= 0 || $nama_penulis === '' || $username === '') {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data edit tidak lengkap.'
        ]);
        exit;
    }

    // Ambil data lama
    $stmtOld = mysqli_prepare($conn, "SELECT foto FROM penulis WHERE id_penulis = ?");
    if (!$stmtOld) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal mengambil data lama: ' . mysqli_error($conn)
        ]);
        exit;
    }

    mysqli_stmt_bind_param($stmtOld, "i", $id_penulis);
    mysqli_stmt_execute($stmtOld);
    $resultOld = mysqli_stmt_get_result($stmtOld);
    $oldData = mysqli_fetch_assoc($resultOld);
    mysqli_stmt_close($stmtOld);

    if (!$oldData) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Data penulis tidak ditemukan.'
        ]);
        exit;
    }

    $fotoBaru = $oldData['foto'] ?? 'default.png';

    // Proses upload foto baru (jika ada)
    if (isset($_FILES['foto_penulis']) && $_FILES['foto_penulis']['error'] === 0) {
        $folderUpload = __DIR__ . '/uploads_penulis/';

        if (!is_dir($folderUpload)) {
            mkdir($folderUpload, 0777, true);
        }

        $namaAsli = $_FILES['foto_penulis']['name'];
        $tmpFile  = $_FILES['foto_penulis']['tmp_name'];

        $ext = strtolower(pathinfo($namaAsli, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowed)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.'
            ]);
            exit;
        }

        $namaFileBaru = 'penulis_' . time() . '_' . rand(100,999) . '.' . $ext;
        $tujuan = $folderUpload . $namaFileBaru;

        if (!move_uploaded_file($tmpFile, $tujuan)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Gagal upload foto penulis.'
            ]);
            exit;
        }

        // hapus foto lama jika bukan default
        if (!empty($oldData['foto']) && $oldData['foto'] !== 'default.png') {
            $oldPath = $folderUpload . $oldData['foto'];
            if (file_exists($oldPath)) {
                @unlink($oldPath);
            }
        }

        $fotoBaru = $namaFileBaru;
    }

    // Update query: kalau password kosong, jangan diubah
    if ($password !== '') {
        $stmt = mysqli_prepare($conn, "UPDATE penulis SET nama_penulis = ?, username = ?, password = ?, foto = ? WHERE id_penulis = ?");
        if (!$stmt) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Prepare query gagal: ' . mysqli_error($conn)
            ]);
            exit;
        }

        mysqli_stmt_bind_param($stmt, "ssssi", $nama_penulis, $username, $password, $fotoBaru, $id_penulis);
    } else {
        $stmt = mysqli_prepare($conn, "UPDATE penulis SET nama_penulis = ?, username = ?, foto = ? WHERE id_penulis = ?");
        if (!$stmt) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Prepare query gagal: ' . mysqli_error($conn)
            ]);
            exit;
        }

        mysqli_stmt_bind_param($stmt, "sssi", $nama_penulis, $username, $fotoBaru, $id_penulis);
    }

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Data penulis berhasil diperbarui.'
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal update penulis: ' . mysqli_stmt_error($stmt)
        ]);
    }

    mysqli_stmt_close($stmt);

} catch (Throwable $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>