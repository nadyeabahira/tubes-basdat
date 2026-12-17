<?php
require_once 'config/koneksi.php';

/** @var PDO $pdo */
$aksi    = $_POST['aksi'] ?? $_GET['aksi'] ?? '';
$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

// Deteksi nama tabel kontribusi
$semuaTabel = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
$tblKontribusi = in_array('kontribusi_alumni', $semuaTabel) ? 'kontribusi_alumni' : null;
if (!$tblKontribusi) {
    foreach ($semuaTabel as $t) {
        if (preg_match('/kontribusi/i', $t)) {
            $tblKontribusi = $t;
            break;
        }
    }
}

$cols = $pdo->query("DESCRIBE `$tblKontribusi`")->fetchAll(PDO::FETCH_COLUMN);
$pkKontribusi = $cols[0];

$colJenis  = null;
$colJudul  = null;
$colDesk   = null;
$colTgl    = null;
$colStatus = null;
$hasAdmin  = in_array('id_admin', $cols);

foreach ($cols as $c) {
    if (preg_match('/(jenis|kategori|tipe)/i', $c)) $colJenis = $c;
    if (preg_match('/(judul|nama_kontribusi|topik)/i', $c)) $colJudul = $c;
    if (preg_match('/(deskripsi|keterangan|detail|uraian|isi)/i', $c)) $colDesk = $c;
    if (preg_match('/(tanggal|tgl|waktu)/i', $c)) $colTgl = $c;
    if (preg_match('/(status|verifikasi)/i', $c)) $colStatus = $c;
}

if (!$colDesk) {
    foreach ($cols as $c) {
        if (!in_array($c, [$pkKontribusi, 'id_alumni', 'id_admin', $colJenis, $colJudul, $colTgl, $colStatus])) {
            $colDesk = $c;
            break;
        }
    }
}

try {
    // 1. CREATE (BOLEH ADMIN & ALUMNI)
    if ($aksi === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $fields = ['`id_alumni`'];
        $vals   = [(int) $_POST['id_alumni']];

        if ($colJenis && isset($_POST['jenis_kontribusi'])) {
            $fields[] = "`$colJenis`";
            $vals[]   = trim($_POST['jenis_kontribusi']);
        }
        if ($colJudul && isset($_POST['judul_kontribusi'])) {
            $fields[] = "`$colJudul`";
            $vals[]   = trim($_POST['judul_kontribusi']);
        }
        if ($colDesk && isset($_POST['deskripsi'])) {
            $fields[] = "`$colDesk`";
            $vals[]   = trim($_POST['deskripsi']);
        }
        if ($colTgl) {
            $fields[] = "`$colTgl`";
            $vals[]   = $_POST['tanggal_kontribusi'] ?? date('Y-m-d');
        }
        if ($colStatus) {
            // Jika alumni yang input, status otomatis 'pending'. Jika admin, sesuai pilihan admin.
            $fields[] = "`$colStatus`";
            $vals[]   = $isAdmin ? ($_POST['status_kontribusi'] ?? 'verified') : 'pending';
        }
        if ($hasAdmin) {
            $idAdmin = $pdo->query("SELECT id_admin FROM admin_prodi LIMIT 1")->fetchColumn();
            if ($idAdmin) {
                $fields[] = "`id_admin`";
                $vals[]   = $idAdmin;
            }
        }

        $placeholders = implode(', ', array_fill(0, count($vals), '?'));
        $stmt = $pdo->prepare("INSERT INTO `$tblKontribusi` (" . implode(', ', $fields) . ") VALUES ($placeholders)");
        $stmt->execute($vals);

        $pesan = $isAdmin
            ? "Data kontribusi alumni berhasil ditambahkan dan diverifikasi!"
            : "Terima kasih! Catatan kontribusi Anda berhasil dikirim dan menunggu validasi Admin Prodi.";
        $_SESSION['flash'] = ['type' => 'success', 'msg' => $pesan];
    }

    // 2. UPDATE (ONLY ADMIN)
    elseif ($aksi === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin Prodi yang dapat mengedit data kontribusi."];
            header("Location: kontribusi.php");
            exit;
        }

        $id   = (int) $_POST['id_kontribusi'];
        $sets = ['`id_alumni` = ?'];
        $vals = [(int) $_POST['id_alumni']];

        if ($colJenis && isset($_POST['jenis_kontribusi'])) {
            $sets[] = "`$colJenis` = ?";
            $vals[] = trim($_POST['jenis_kontribusi']);
        }
        if ($colJudul && isset($_POST['judul_kontribusi'])) {
            $sets[] = "`$colJudul` = ?";
            $vals[] = trim($_POST['judul_kontribusi']);
        }
        if ($colDesk && isset($_POST['deskripsi'])) {
            $sets[] = "`$colDesk` = ?";
            $vals[] = trim($_POST['deskripsi']);
        }
        if ($colTgl && isset($_POST['tanggal_kontribusi'])) {
            $sets[] = "`$colTgl` = ?";
            $vals[] = $_POST['tanggal_kontribusi'];
        }
        if ($colStatus && isset($_POST['status_kontribusi'])) {
            $sets[] = "`$colStatus` = ?";
            $vals[] = $_POST['status_kontribusi'];
        }

        $vals[] = $id;
        $stmt = $pdo->prepare("UPDATE `$tblKontribusi` SET " . implode(', ', $sets) . " WHERE `$pkKontribusi` = ?");
        $stmt->execute($vals);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Data kontribusi alumni berhasil diperbarui!"];
    }

    // 3. DELETE (ONLY ADMIN)
    elseif ($aksi === 'delete' && isset($_GET['id'])) {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin Prodi yang dapat menghapus data kontribusi."];
            header("Location: kontribusi.php");
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM `$tblKontribusi` WHERE `$pkKontribusi` = ?");
        $stmt->execute([(int) $_GET['id']]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Data kontribusi alumni berhasil dihapus."];
    }

} catch (PDOException $e) {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Terjadi kesalahan sistem: " . $e->getMessage()];
}

header("Location: kontribusi.php");
exit;