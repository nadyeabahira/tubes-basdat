<?php
require_once 'config/koneksi.php';

/** @var PDO $pdo */
$aksi    = $_POST['aksi'] ?? $_GET['aksi'] ?? '';
$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

// Deteksi otomatis nama tabel pertanyaan & jawaban yang ada di database
$semuaTabel = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
$tblTanya   = null;
$tblJawab   = null;
$tblPts     = 'pengisian_tracer_study';

foreach ($semuaTabel as $t) {
    if (preg_match('/(tanya|pertanyaan|soal)/i', $t)) {
        $tblTanya = $t;
    }
    if (preg_match('/(jawab|jawaban|respon)/i', $t)) {
        $tblJawab = $t;
    }
}

$infoTanya = $pdo->query("DESCRIBE `$tblTanya`")->fetchAll(PDO::FETCH_ASSOC);
$pkTanya   = $infoTanya[0]['Field'];
$colSoal   = $infoTanya[1]['Field'];
$colTipe   = null;
$colAdminTanya = null;

foreach ($infoTanya as $col) {
    $f = $col['Field'];
    if (preg_match('/(pertanyaan|soal|teks|isi|nama)/i', $f) && $f !== $pkTanya) {
        $colSoal = $f;
    }
    if (preg_match('/(tipe|jenis|kategori|format)/i', $f)) {
        $colTipe = $f;
    }
    if ($f === 'id_admin') {
        $colAdminTanya = $f;
    }
}

try {
    // 1. CREATE PERTANYAAN (ONLY ADMIN)
    if ($aksi === 'create_soal' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin Prodi yang dapat menambah pertanyaan."];
            header("Location: kuesioner.php");
            exit;
        }

        $teks   = trim($_POST['teks_pertanyaan']);
        $fields = ["`$colSoal`"];
        $vals   = [$teks];

        if ($colTipe) {
            $fields[] = "`$colTipe`";
            $vals[]   = $_POST['tipe_jawaban'] ?? 'teks';
        }
        if ($colAdminTanya) {
            $idAdmin = $pdo->query("SELECT id_admin FROM admin_prodi LIMIT 1")->fetchColumn();
            if ($idAdmin) {
                $fields[] = "`id_admin`";
                $vals[]   = $idAdmin;
            }
        }

        $placeholders = implode(', ', array_fill(0, count($vals), '?'));
        $stmt = $pdo->prepare("INSERT INTO `$tblTanya` (" . implode(', ', $fields) . ") VALUES ($placeholders)");
        $stmt->execute($vals);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Pertanyaan kuesioner berhasil ditambahkan!"];
    }

    // 2. UPDATE PERTANYAAN (ONLY ADMIN)
    elseif ($aksi === 'update_soal' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin Prodi yang dapat mengedit pertanyaan."];
            header("Location: kuesioner.php");
            exit;
        }

        $idSoal = (int) $_POST['id_soal'];
        $teks   = trim($_POST['teks_pertanyaan']);

        if ($colTipe) {
            $tipe = $_POST['tipe_jawaban'] ?? 'teks';
            $stmt = $pdo->prepare("UPDATE `$tblTanya` SET `$colSoal` = ?, `$colTipe` = ? WHERE `$pkTanya` = ?");
            $stmt->execute([$teks, $tipe, $idSoal]);
        } else {
            $stmt = $pdo->prepare("UPDATE `$tblTanya` SET `$colSoal` = ? WHERE `$pkTanya` = ?");
            $stmt->execute([$teks, $idSoal]);
        }

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Pertanyaan kuesioner berhasil diperbarui!"];
    }

    // 3. DELETE PERTANYAAN (ONLY ADMIN)
    elseif ($aksi === 'delete_soal' && isset($_GET['id'])) {
        if (!$isAdmin) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Hanya Admin Prodi yang dapat menghapus pertanyaan."];
            header("Location: kuesioner.php");
            exit;
        }

        $stmt = $pdo->prepare("DELETE FROM `$tblTanya` WHERE `$pkTanya` = ?");
        $stmt->execute([(int) $_GET['id']]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Pertanyaan berhasil dihapus dari kuesioner."];
    }

    // 4. SUBMIT JAWABAN KUESIONER ALUMNI (ADMIN & ALUMNI)
    elseif ($aksi === 'submit_survei' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $idAlumni    = (int) $_POST['id_alumni'];
        $tahunSurvei = (int) $_POST['tahun_survei'];
        $jawabanList = $_POST['jawaban'] ?? [];

        $colsPts   = $pdo->query("DESCRIBE `$tblPts`")->fetchAll(PDO::FETCH_COLUMN);
        $colsJawab = $pdo->query("DESCRIBE `$tblJawab`")->fetchAll(PDO::FETCH_COLUMN);

        $fkPtsInJawab   = in_array('id_pengisian', $colsJawab) ? 'id_pengisian' : $colsJawab[1];
        $fkTanyaInJawab = in_array($pkTanya, $colsJawab) ? $pkTanya : $colsJawab[2];
        $colIsiJawab    = $colsJawab[count($colsJawab) - 1];
        foreach ($colsJawab as $cj) {
            if (preg_match('/(jawaban|isi|teks|respon)/i', $cj) && $cj !== $colsJawab[0]) {
                $colIsiJawab = $cj;
                break;
            }
        }

        $pdo->beginTransaction();

        $ptsFields = ['`id_alumni`'];
        $ptsVals   = [$idAlumni];

        if (in_array('tahun_survei', $colsPts)) {
            $ptsFields[] = '`tahun_survei`';
            $ptsVals[]   = $tahunSurvei;
        }
        if (in_array('tanggal_isi', $colsPts)) {
            $ptsFields[] = '`tanggal_isi`';
            $ptsVals[]   = date('Y-m-d');
        } elseif (in_array('tgl_isi', $colsPts)) {
            $ptsFields[] = '`tgl_isi`';
            $ptsVals[]   = date('Y-m-d');
        }
        if (in_array('status_pengisian', $colsPts)) {
            $ptsFields[] = '`status_pengisian`';
            $ptsVals[]   = 'selesai';
        }

        $ptsPlaceholders = implode(', ', array_fill(0, count($ptsVals), '?'));
        $stmtPts = $pdo->prepare("INSERT INTO `$tblPts` (" . implode(', ', $ptsFields) . ") VALUES ($ptsPlaceholders)");
        $stmtPts->execute($ptsVals);

        $idPengisianBaru = $pdo->lastInsertId();

        $stmtJwb = $pdo->prepare("INSERT INTO `$tblJawab` (`$fkPtsInJawab`, `$fkTanyaInJawab`, `$colIsiJawab`) VALUES (?, ?, ?)");
        foreach ($jawabanList as $idSoal => $isiJawab) {
            $stmtJwb->execute([$idPengisianBaru, (int) $idSoal, trim($isiJawab)]);
        }

        $pdo->commit();
        $_SESSION['flash'] = ['type' => 'success', 'msg' => "Terima kasih! Jawaban kuesioner Tracer Study Anda berhasil direkam."];
    }

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Terjadi kesalahan kuesioner: " . $e->getMessage()];
}

header("Location: kuesioner.php");
exit;