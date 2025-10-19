<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

include 'config/koneksi.php';

// Ambil input JSON
$input = json_decode(file_get_contents("php://input"), true);

$nama = $conn->real_escape_string($input['nama'] ?? '');
$jabatan = $conn->real_escape_string($input['jabatan'] ?? '');
$tgl_masuk = $input['tgl_masuk'] ?? '';
$gaji_bulanan = $input['gaji_bulanan'] ?? 0;
$alamat = $conn->real_escape_string($input['alamat'] ?? '');
$no_telepon = $conn->real_escape_string($input['no_telepon'] ?? '');
$email = $conn->real_escape_string($input['email'] ?? '');
$status_kerja = $input['status_kerja'] ?? 'Aktif';

// Validasi status kerja
$status_kerja = in_array($status_kerja, ['Aktif', 'Nonaktif']) ? $status_kerja : 'Aktif';

// Validasi data wajib
if ($nama && $jabatan && $tgl_masuk && $gaji_bulanan) {
    // Format datetime
    $tgl_masuk_formatted = date('Y-m-d H:i:s', strtotime($tgl_masuk));

    $sql = "INSERT INTO tb_pegawai (nama, jabatan, tgl_masuk, gaji_bulanan, alamat, no_telepon, email, status_kerja)
            VALUES ('$nama', '$jabatan', '$tgl_masuk_formatted', $gaji_bulanan, '$alamat', '$no_telepon', '$email', '$status_kerja')";

    $result = $conn->query($sql);
    
    echo json_encode([
        "isSuccess" => $result,
        "message" => $result ? "Data pegawai berhasil ditambahkan" : "Gagal menambahkan data"
    ]);
} else {
    echo json_encode([
        "isSuccess" => false,
        "message" => "Data tidak lengkap"
    ]);
}
?>
