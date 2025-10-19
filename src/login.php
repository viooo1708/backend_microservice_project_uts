<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include './config/koneksi.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['username']) && !empty($data['password'])) {
    $username = $data['username'];
    $password = $data['password'];

    // Ambil user berdasarkan username
    $stmt = $conn->prepare("SELECT * FROM tb_user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Cek password
        if (password_verify($password, $user['password'])) {
            echo json_encode(["isSuccess" => true, "message" => "Login berhasil"]);
        } else {
            echo json_encode(["isSuccess" => false, "message" => "Password salah"]);
        }
    } else {
        echo json_encode(["isSuccess" => false, "message" => "Username tidak ditemukan"]);
    }
} else {
    echo json_encode(["isSuccess" => false, "message" => "Data tidak lengkap"]);
}
?>
