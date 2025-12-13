<?php
$koneksi = mysqli_connect("localhost", "root", "", "login_system");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
