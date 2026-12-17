<?php
require_once 'config/koneksi.php';

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';
$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

try {
    if ($aksi === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $pdo->prepare("
            INSERT INTO program_mentoring (id_alumni_mentor, topik_mentoring, deskripsi, kuota_mentee, tanggal_mulai, status_program)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            (int) $_POST['id_alumni_mentor'],
            trim($_POST['topik_mentoring']),
            trim($_POST['deskripsi']),
            (int) $_POST['kuota_mentee'],
            $_POST['tanggal_mulai'],
            $_POST['status_program']
        ]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Program mentoring baru berhasil dipublikasikan!"];
    }

    elseif ($aksi === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin yang dapat mengedit program mentoring."];
            header("Location: mentoring.php");
            exit;
        }

        $stmt = $pdo->prepare("
            UPDATE program_mentoring 
            SET id_alumni_mentor = ?, topik_mentoring = ?, deskripsi = ?, kuota_mentee = ?, tanggal_mulai = ?, status_program = ?
            WHERE id_mentoring = ?
        ");
        $stmt->execute([
            (int) $_POST['id_alumni_mentor'],
            trim($_POST['topik_mentoring']),
            trim($_POST['deskripsi']),
            (int) $_POST['kuota_mentee'],
            $_POST['tanggal_mulai'],
            $_POST['status_program'],
            (int) $_POST['id_mentoring']
        ]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Program mentoring berhasil diperbarui!"];
    }

    elseif ($aksi === 'delete' && isset($_GET['id'])) {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin yang dapat menghapus program mentoring."];
            header("Location: mentoring.php");
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM program_mentoring WHERE id_mentoring = ?");
        $stmt->execute([(int) $_GET['id']]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Program mentoring berhasil dihapus."];
    }

    elseif ($aksi === 'daftar_mentee' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $stmt = $pdo->prepare("
            INSERT INTO peserta_mentoring (id_mentoring, id_mhs, tanggal_gabung, status_peserta)
            VALUES (?, ?, CURDATE(), 'aktif')
        ");
        $stmt->execute([(int) $_POST['id_mentoring'], (int) $_POST['id_mhs']]);
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Mahasiswa berhasil didaftarkan sebagai mentee!"];
    }

} catch (PDOException $e) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Kesalahan sistem mentoring: " . $e->getMessage()];
}

header("Location: mentoring.php");
exit;