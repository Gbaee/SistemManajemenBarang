<?php
// Memanggil file koneksi database
include 'koneksi.php';

// Mengambil ID dari URL
$id = $_GET['id'];

// Query untuk DELETE data dari database
$query = "DELETE FROM barang WHERE id = $id";

// Eksekusi query
if (mysqli_query($koneksi, $query)) {
    // Jika berhasil, redirect ke halaman index
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . mysqli_error($koneksi);
}

// Menutup koneksi database
mysqli_close($koneksi);
?>