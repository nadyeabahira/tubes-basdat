<?php
require_once 'config/koneksi.php';

/** @var PDO $pdo */
$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

if (!$isAdmin) {
    $_SESSION['flash'] = [
        'type' => 'error',
        'msg'  => 'Akses ditolak! Hanya Admin Prodi yang berhak menambah, mengubah, atau menghapus data alumni.'
    ];
    header("Location: index.php");
    exit;
}

$aksi = $_POST['aksi'] ?? $_GET['aksi'] ?? '';

// Fungsi bantu membuat akun baru di tabel `pengguna` dengan password unik
function buatAkunUserBaru(PDO $pdo, string $email, string $passwordRaw): int {
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Format email tidak valid.");
    }
    if (strlen($passwordRaw) < 6) {
        throw new Exception("Password unik alumni wajib diisi minimal 6 karakter.");
    }

    // Pastikan email belum terdaftar
    $cek = $pdo->prepare("SELECT `id_user` FROM `pengguna` WHERE `email` = ? LIMIT 1");
    $cek->execute([$email]);
    if ($cek->fetch()) {
        throw new Exception("Email '$email' sudah terdaftar di tabel pengguna. Gunakan email lain.");
    }

    $hash = password_hash($passwordRaw, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO `pengguna` (`email`, `pw_hash`, `peran`, `status_aktif`) VALUES (?, ?, 'alumni', 1)");
    $stmt->execute([$email, $hash]);

    return (int) $pdo->lastInsertId();
}

try {
    // 1. CREATE ALUMNI + AKUN BARU DENGAN PASSWORD UNIK
    if ($aksi === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo->beginTransaction();

        $nim         = trim($_POST['nim'] ?? '');
        $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
        $idProdi     = (int) ($_POST['prodi'] ?? 1);
        $tahunLulus  = (int) ($_POST['tahun_lulus'] ?? date('Y'));
        $noHp        = trim($_POST['no_hp'] ?? '');
        $statusVerif = $_POST['status_verifikasi'] ?? 'verified';
        $modeAkun    = $_POST['mode_akun'] ?? 'buat_baru';
        $idUserFinal = null;
        $infoAkun    = '';

        if ($nim === '' || $namaLengkap === '') {
            throw new Exception("NIM dan Nama Lengkap wajib diisi.");
        }

        if ($modeAkun === 'buat_baru') {
            $emailBaru = trim($_POST['email_baru'] ?? '');
            $passBaru  = trim($_POST['password_baru'] ?? '');

            $idUserFinal = buatAkunUserBaru($pdo, $emailBaru, $passBaru);
            $infoAkun    = " beserta akun login (" . htmlspecialchars($emailBaru) . " | Password Unik: <strong>" . htmlspecialchars($passBaru) . "</strong>)";
        } elseif ($modeAkun === 'pilih_ada' && !empty($_POST['id_user'])) {
            $idUserFinal = (int) $_POST['id_user'];
        } else {
            throw new Exception("Setiap alumni wajib memiliki akun pengguna di tabel pengguna (pilih Buat Akun Baru atau Tautkan Akun).");
        }

        // Cari id_akt yang sesuai dengan id_prodi di tabel angkatan
        $stmtAkt = $pdo->prepare("SELECT `id_akt` FROM `angkatan` WHERE `id_prodi` = ? ORDER BY `tahun_akt` DESC LIMIT 1");
        $stmtAkt->execute([$idProdi]);
        $idAkt = $stmtAkt->fetchColumn();
        if (!$idAkt) {
            $idAkt = (int) $pdo->query("SELECT `id_akt` FROM `angkatan` LIMIT 1")->fetchColumn();
        }

        $stmt = $pdo->prepare("
            INSERT INTO `alumni` (`id_user`, `id_prodi`, `id_akt`, `nim`, `nama_lengkap`, `tahun_lulus`, `no_hp`, `status_verif`)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $idUserFinal,
            $idProdi,
            $idAkt,
            $nim,
            $namaLengkap,
            $tahunLulus,
            $noHp !== '' ? $noHp : null,
            $statusVerif
        ]);

        $pdo->commit();
        $_SESSION['flash'] = [
            'type' => 'success',
            'msg'  => "Data alumni baru berhasil ditambahkan{$infoAkun}!"
        ];
    }

    // 2. UPDATE ALUMNI
    elseif ($aksi === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo->beginTransaction();

        $idAlumni    = (int) ($_POST['id_alumni'] ?? 0);
        $nim         = trim($_POST['nim'] ?? '');
        $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
        $idProdi     = (int) ($_POST['prodi'] ?? 1);
        $tahunLulus  = (int) ($_POST['tahun_lulus'] ?? date('Y'));
        $noHp        = trim($_POST['no_hp'] ?? '');
        $statusVerif = $_POST['status_verifikasi'] ?? 'verified';
        $modeAkun    = $_POST['mode_akun'] ?? 'pilih_ada';
        $idUserFinal = null;

        if ($modeAkun === 'buat_baru') {
            $emailBaru   = trim($_POST['email_baru'] ?? '');
            $passBaru    = trim($_POST['password_baru'] ?? '');
            $idUserFinal = buatAkunUserBaru($pdo, $emailBaru, $passBaru);
        } elseif ($modeAkun === 'pilih_ada' && !empty($_POST['id_user'])) {
            $idUserFinal = (int) $_POST['id_user'];
        } else {
            throw new Exception("Akun pengguna tidak boleh kosong.");
        }

        $stmt = $pdo->prepare("
            UPDATE `alumni`
            SET `id_user` = ?, `id_prodi` = ?, `nim` = ?, `nama_lengkap` = ?, `tahun_lulus` = ?, `no_hp` = ?, `status_verif` = ?
            WHERE `id_alumni` = ?
        ");
        $stmt->execute([
            $idUserFinal,
            $idProdi,
            $nim,
            $namaLengkap,
            $tahunLulus,
            $noHp !== '' ? $noHp : null,
            $statusVerif,
            $idAlumni
        ]);

        $pdo->commit();
        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Data alumni berhasil diperbarui!'];
    }

    // 3. DELETE ALUMNI
    elseif ($aksi === 'delete' && isset($_GET['id'])) {
        $stmt = $pdo->prepare("DELETE FROM `alumni` WHERE `id_alumni` = ?");
        $stmt->execute([(int) $_GET['id']]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Data alumni berhasil dihapus.'];
    }

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Gagal memproses data alumni: ' . $e->getMessage()];
}

header("Location: index.php");
exit;