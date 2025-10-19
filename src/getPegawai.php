<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'config/koneksi.php';

$query = "SELECT id, nama, jabatan, tgl_masuk, gaji_bulanan, alamat, no_telepon, email, status_kerja 
          FROM tb_pegawai 
          ORDER BY id DESC";
$result = $conn->query($query);

$data = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Format tgl_masuk menjadi ISO 8601
        $row['tgl_masuk'] = date('Y-m-d\TH:i:s', strtotime($row['tgl_masuk']));
        $data[] = $row;
    }
    echo json_encode([
        "isSuccess" => true,
        "message" => "Data ditemukan",
        "data" => $data
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Tidak ada data",
        "data" => []
    ]);
}
?>
