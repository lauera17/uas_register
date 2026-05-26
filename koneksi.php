<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tb_oke1";

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>