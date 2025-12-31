<?php
// Konfigurasi koneksi database
$host = "localhost";      // Host database
$user = "root";           // Username MySQL (default XAMPP: root)
$pass = "";               // Password MySQL (default XAMPP: kosong)
$db   = "db_barang";      // Nama database

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Cek koneksi
if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
