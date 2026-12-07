<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "keterlabatan_siswa";

$koneksi = mysqli_connect($host, $user, $pass, $db) or die("Database gagal terhubung: " . mysqli_connect_error());
?>