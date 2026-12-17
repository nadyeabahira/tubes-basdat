<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host     = 'localhost';
$dbname   = 'db_alumni_kemakom_fpmipa_upi';
$username = 'root';
$password = ''; // Default Laragon kosong

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

// Proteksi akses halaman: izinkan login.php dan register_mahasiswa.php tanpa sesi login
$halamanPublik = ['login.php', 'register_mahasiswa.php'];
if (!isset($_SESSION['user_aktif']) && !in_array(basename($_SERVER['PHP_SELF']), $halamanPublik, true)) {
    header("Location: login.php");
    exit;
}