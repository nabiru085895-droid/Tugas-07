<?php
include "koneksi.php";
$id = $_GET['id'];
$koneksi->query("DELETE FROM data_jadwal WHERE id_jadwal=$id");
header("Location: index.php");
?>
