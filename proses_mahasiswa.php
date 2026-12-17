<?php
require_once 'config/koneksi.php';

if ($_SESSION['user_aktif']['peran'] !== 'ADMIN') {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin Prodi yang dapat mengelola data mahasiswa."];
    header("Location: index.php");
    exit;
}

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

try {
    if ($aksi === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $email          = trim($_POST['email']);
        $nim            = trim($_POST['nim']);
        $nama_lengkap   = trim($_POST['nama_lengkap']);
        $id_prodi       = (int) $_POST['id_prodi'];
        $id_akt         = (int) $_POST['id_akt'];
        $semester_aktif = (int) $_POST['semester_aktif'];

        $pdo->beginTransaction();

        $pwHash = password_hash($nim, PASSWORD_DEFAULT);
        $stmtUser = $pdo->prepare("INSERT INTO pengguna (email, pw_hash, peran, status_aktif) VALUES (?, ?, 'mahasiswa', 1)");
        $stmtUser->execute([$email, $pwHash]);
        $idUserBaru = $pdo->lastInsertId();

        $stmtMhs = $pdo->prepare("
            INSERT INTO mahasiswa (id_user, id_prodi, id_akt, nim, nama_lengkap, semester_aktif)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmtMhs->execute([$idUserBaru, $id_prodi, $id_akt, $nim, $nama_lengkap, $semester_aktif]);

        $pdo->commit();
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Mahasiswa <strong>$nama_lengkap</strong> ($nim) berhasil ditambahkan!"];
    }

    elseif ($aksi === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_mhs         = (int) $_POST['id_mhs'];
        $nim            = trim($_POST['nim']);
        $nama_lengkap   = trim($_POST['nama_lengkap']);
        $id_prodi       = (int) $_POST['id_prodi'];
        $id_akt         = (int) $_POST['id_akt'];
        $semester_aktif = (int) $_POST['semester_aktif'];

        $stmt = $pdo->prepare("
            UPDATE mahasiswa 
            SET id_prodi = ?, id_akt = ?, nim = ?, nama_lengkap = ?, semester_aktif = ?
            WHERE id_mhs = ?
        ");
        $stmt->execute([$id_prodi, $id_akt, $nim, $nama_lengkap, $semester_aktif, $id_mhs]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Data mahasiswa <strong>$nama_lengkap</strong> berhasil diperbarui!"];
    }

    elseif ($aksi === 'delete' && isset($_GET['id_user'])) {
        $id_user = (int) $_GET['id_user'];
        $stmt = $pdo->prepare("DELETE FROM pengguna WHERE id_user = ? AND peran = 'mahasiswa'");
        $stmt->execute([$id_user]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Data mahasiswa berhasil dihapus."];
    }

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Gagal memproses data mahasiswa: " . $e->getMessage()];
}

header("Location: mahasiswa.php");
exit;