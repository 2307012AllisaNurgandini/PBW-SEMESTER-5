<?php
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Hash password dengan bcrypt
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert ke database
$query = mysqli_query($koneksi, "INSERT INTO users (username, password) VALUES ('$username', '$hashed')");

if ($query) {
    echo "<script>alert('Registrasi Berhasil!'); window.location='login.php';</script>";
} else {
    echo "Gagal registrasi: " . mysqli_error($koneksi);
}
?>
