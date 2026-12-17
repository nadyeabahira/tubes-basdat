<?php
require_once 'config/koneksi.php';

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';
$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

try {
    if ($aksi === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin yang dapat membuat kegiatan."];
            header("Location: kegiatan.php");
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO kegiatan (id_admin, judul_keg, jenis_keg, tanggal_pelaksanaan, lokasi, kuota)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            (int) $_POST['id_admin'],
            trim($_POST['judul_keg']),
            $_POST['jenis_keg'],
            $_POST['tanggal_pelaksanaan'],
            trim($_POST['lokasi']),
            (int) $_POST['kuota']
        ]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Agenda kegiatan baru berhasil dipublikasikan!"];
    }

    elseif ($aksi === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin yang dapat mengedit kegiatan."];
            header("Location: kegiatan.php");
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE kegiatan 
            SET id_admin = ?, judul_keg = ?, jenis_keg = ?, tanggal_pelaksanaan = ?, lokasi = ?, kuota = ?
            WHERE id_keg = ?
        ");
        $stmt->execute([
            (int) $_POST['id_admin'],
            trim($_POST['judul_keg']),
            $_POST['jenis_keg'],
            $_POST['tanggal_pelaksanaan'],
            trim($_POST['lokasi']),
            (int) $_POST['kuota'],
            (int) $_POST['id_keg']
        ]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Detail kegiatan berhasil diperbarui!"];
    }

    elseif ($aksi === 'delete' && isset($_GET['id'])) {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin yang dapat menghapus kegiatan."];
            header("Location: kegiatan.php");
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM kegiatan WHERE id_keg = ?");
        $stmt->execute([(int) $_GET['id']]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Kegiatan berhasil dihapus."];
    }

    // Daftarkan Pengguna (Alumni / Mahasiswa) ke Kegiatan — Terbuka untuk Admin & Alumni
    elseif ($aksi === 'daftar_peserta' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $pdo->prepare("
            INSERT INTO pendaftaran_kegiatan (id_keg, id_user, tanggal_daftar, status_kehadiran)
            VALUES (?, ?, NOW(), 'terdaftar')
        ");
        $stmt->execute([(int) $_POST['id_keg'], (int) $_POST['id_user']]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Peserta berhasil didaftarkan ke kegiatan!"];
    }

} catch (PDOException $e) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Kesalahan sistem kegiatan: " . $e->getMessage()];
}

header("Location: kegiatan.php");
exit;