<?php
/**
 * File: database.php
 * Deskripsi: Membuat koneksi ke database MySQL menggunakan PDO
 * Dibuat oleh: Arnoel Padende (NIM: 223611061)
 */

$host = 'localhost';        // alamat server database
$dbname = 'db_noell'; // nama database kamu
$username = 'root';          // username MySQL (default: root)
$password = '';              // password MySQL (kosong kalau pakai Laragon/XAMPP)

try {
    // Membuat Data Source Name (DSN)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

    // Membuat objek koneksi PDO
    $pdo = new PDO($dsn, $username, $password);

    // Mengatur mode error agar menampilkan exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Pesan kalau koneksi berhasil
    echo "Koneksi ke database berhasil!";
} catch (PDOException $e) {
    // Jika gagal, tampilkan pesan error
    echo "Koneksi gagal: " . $e->getMessage();
}