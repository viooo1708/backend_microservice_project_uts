<?php
$host = "db"; // nama service MySQL di docker-compose.yml
$user = "app_user";
$pass = "password123";
$db   = "db_karyawan";

$conn = mysqli_init();
mysqli_real_connect($conn, $host, $user, $pass, $db, 3306, NULL, MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT);


if (!mysqli_real_connect($conn, $host, $user, $pass, $db, 3306, NULL, MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT)) {
    die(json_encode(["isSuccess" => false, "message" => "Koneksi gagal: " . mysqli_connect_error()]));
}
?>
