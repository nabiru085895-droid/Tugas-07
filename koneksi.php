<?php
$host = "localhost";
$user = "xiirpl3-22";
$pass = "0076031961";
$db   = "db_xiirpl3-22_1";

$koneksi = new mysqli($host, $user, $pass, $db);

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
?>
