<?php
include 'koneksi.php'; //Hubungkan dengan koneksi database

// Ambil ID dari URL (mwnggunakan metode GET)
$id = $_GET['id'];

// Query untuk menghapus data berdasarkan ID
$query = "DELETE FROM pengaduan WHERE id = $id";

if (mysqli_query($conn, $query)) {
    // Jika berhasil, redirect kembali ke index.php
    header("Location: index.php");
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>