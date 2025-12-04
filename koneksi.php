<?php
$servername = "localhost"; // atau alamat server database Anda
$username = "root"; // username database Anda, biasanya "root" untuk XAMPP
$password = ""; // password database Anda, biasanya kosong untuk XAMPP
$dbname = "cv_website_db"; // ganti dengan nama database Anda

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Mengecek koneksi
if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
// echo "Koneksi berhasil"; // Hapus atau jadikan komentar baris ini setelah pengetesan
?>
