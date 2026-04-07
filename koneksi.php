<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "UKK2026_arinka_widi_mursalina";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>