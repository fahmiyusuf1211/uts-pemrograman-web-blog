<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'koneksi.php';

$sql = "
SELECT 
    a.id_artikel,
    a.judul_artikel AS judul,
    a.isi_artikel,
    a.gambar,
    a.tanggal_publish AS tanggal,
    p.nama_penulis,
    k.nama_kategori
FROM artikel a
LEFT JOIN penulis p ON a.id_penulis = p.id_penulis
LEFT JOIN kategori_artikel k ON a.id_kategori = k.id_kategori
ORDER BY a.id_artikel DESC
";

$result = mysqli_query($koneksi, $sql);

if (!$result) {
    echo json_encode([]);
    exit;
}

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>