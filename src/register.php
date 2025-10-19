<?php
// Header CORS & Content-Type
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Tangani preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Koneksi database
include './config/koneksi.php';

// Ambil data JSON dari Flutter
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['username']) && !empty($data['password']) && !empty($data['nama_lengkap'])) {
    $username = $data['username'];
    $password = password_hash($data['password'], PASSWORD_DEFAULT); // lebih aman
    $nama_lengkap = $data['nama_lengkap'];

    // Cek apakah username sudah terdaftar
    $stmt = $conn->prepare("SELECT * FROM tb_user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["isSuccess" => false, "message" => "Username sudah terdaftar"]);
        exit;
    }

    // Simpan user baru
    $insert = $conn->prepare("INSERT INTO tb_user (username, password, nama_lengkap) VALUES (?, ?, ?)");
    $insert->bind_param("sss", $username, $password, $nama_lengkap);

    if ($insert->execute()) {
        echo json_encode(["isSuccess" => true, "message" => "Registrasi berhasil"]);
    } else {
        echo json_encode(["isSuccess" => false, "message" => "Gagal registrasi"]);
    }

} else {
    echo json_encode(["isSuccess" => false, "message" => "Data tidak lengkap"]);
}
?>
