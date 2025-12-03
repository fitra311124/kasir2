<?php
// config/database.php

// Pengaturan koneksi database
 $host = 'localhost';
 $user = 'root'; // Ganti dengan username MySQL Anda
 $password = ''; // Ganti dengan password MySQL Anda
 $db_name = 'kasir_db';

// Buat koneksi ke database
 $conn = new mysqli($host, $user, $password, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    // Hentikan skrip dan tampilkan pesan error jika koneksi gagal
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>