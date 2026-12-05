<?php
$shots = "localhost";
$user = "root";   
$pass = "";
$db = "db_praktikum";

$koneksi = mysqli_connect($shots, $user, $pass, $db);

if (!$koneksi) {
    die ("koneksi gagal: " .mysqli_connect_error());
}
?>