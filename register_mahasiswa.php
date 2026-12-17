<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['user_aktif'])) {
    header("Location: index.php");
    exit;
}

$error     = '';
$sukses    = '';
$listProdi = $pdo->query("SELECT `id_prodi`, `kode_prodi`, `nama_prodi`, `jenjang` FROM `prodi` ORDER BY `id_prodi` ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['daftar_akun'])) {
    $peranDaftar = ($_POST['peran_daftar'] ?? 'alumni') === 'mahasiswa' ? 'mahasiswa' : 'alumni';
    $nim         = trim($_POST['nim'] ?? '');
    $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
    $idProdi     = (int) ($_POST['id_prodi'] ?? 0);
    $tahunLulus  = (int) ($_POST['tahun_lulus'] ?? date('Y'));
    $noHp        = trim($_POST['no_hp'] ?? '');
    $semester    = (int) ($_POST['semester_aktif'] ?? 1);
    $email       = trim($_POST['email'] ?? '');
    $password    = trim($_POST['password'] ?? '');

    if ($nim === '' || $namaLengkap === '' || $idProdi <= 0 || $email === '' || strlen($password) < 6) {
        $error = "Semua kolom bertanda * wajib diisi dan kata sandi minimal 6 karakter.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } else {
        try {
            $pdo->beginTransaction();

            // 1. Cek duplikasi email di tabel `pengguna`
            $cekEmail = $pdo->prepare("SELECT `id_user` FROM `pengguna` WHERE `email` = ? LIMIT 1");
            $cekEmail->execute([$email]);
            if ($cekEmail->fetch()) {
                throw new Exception("Email sudah terdaftar. Silakan langsung login.");
            }

            // 2. Cari id_akt yang sesuai prodi
            $stmtAkt = $pdo->prepare("SELECT `id_akt` FROM `angkatan` WHERE `id_prodi` = ? ORDER BY `tahun_akt` DESC LIMIT 1");
            $stmtAkt->execute([$idProdi]);
            $idAkt = $stmtAkt->fetchColumn() ?: (int) $pdo->query("SELECT `id_akt` FROM `angkatan` LIMIT 1")->fetchColumn();

            // 3. Simpan ke tabel `pengguna` dengan password unik ter-hash
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmtUser = $pdo->prepare("INSERT INTO `pengguna` (`email`, `pw_hash`, `peran`, `status_aktif`) VALUES (?, ?, ?, 1)");
            $stmtUser->execute([$email, $hash, $peranDaftar]);
            $idUserBaru = (int) $pdo->lastInsertId();

            // 4. Simpan ke tabel `alumni` (status awal 'pending') atau `mahasiswa`
            if ($peranDaftar === 'alumni') {
                $cekNimAlm = $pdo->prepare("SELECT `id_alumni` FROM `alumni` WHERE `nim` = ? LIMIT 1");
                $cekNimAlm->execute([$nim]);
                if ($cekNimAlm->fetch()) {
                    throw new Exception("NIM Alumni tersebut sudah terdaftar dalam sistem.");
                }

                $stmtAlm = $pdo->prepare("
                    INSERT INTO `alumni` (`id_user`, `id_prodi`, `id_akt`, `nim`, `nama_lengkap`, `tahun_lulus`, `no_hp`, `status_verif`)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')
                ");
                $stmtAlm->execute([
                    $idUserBaru,
                    $idProdi,
                    $idAkt,
                    $nim,
                    $namaLengkap,
                    $tahunLulus,
                    $noHp !== '' ? $noHp : null
                ]);

                $pdo->commit();
                $sukses = "Registrasi Alumni berhasil! Akun Anda berstatus <strong>Menunggu Verifikasi Admin (PENDING)</strong> dan sudah dapat digunakan untuk login dengan email <strong>" . htmlspecialchars($email) . "</strong>.";
            } else {
                $cekNimMhs = $pdo->prepare("SELECT `id_mhs` FROM `mahasiswa` WHERE `nim` = ? LIMIT 1");
                $cekNimMhs->execute([$nim]);
                if ($cekNimMhs->fetch()) {
                    throw new Exception("NIM Mahasiswa tersebut sudah terdaftar dalam sistem.");
                }

                $stmtMhs = $pdo->prepare("
                    INSERT INTO `mahasiswa` (`id_user`, `id_prodi`, `id_akt`, `nim`, `nama_lengkap`, `semester_aktif`)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmtMhs->execute([$idUserBaru, $idProdi, $idAkt, $nim, $namaLengkap, $semester]);

                $pdo->commit();
                $sukses = "Registrasi Mahasiswa berhasil! Silakan login menggunakan email <strong>" . htmlspecialchars($email) . "</strong> dan kata sandi Anda.";
            }
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun — Kemakom Tracer Study FPMIPA UPI</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body {
            background: linear-gradient(135deg, #0b3d26 0%, #121417 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            width: 100%;
            max-width: 490px;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            border-top: 6px solid #ffc107;
        }
        .login-header { text-align: center; margin-bottom: 20px; }
        .login-header h1 { color: #0b3d26; font-size: 1.4rem; margin-bottom: 4px; }
        .login-header h1 span { color: #146c43; }
        .login-header p { color: #555; font-size: 0.85rem; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h1>REGISTRASI <span>KEMAKOM</span></h1>
        <p>Pendaftaran Akun Alumni & Mahasiswa PILKOM / ILKOM FPMIPA UPI</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error" style="margin-bottom: 16px;">
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <?php if ($sukses !== ''): ?>
        <div class="alert alert-success" style="margin-bottom: 16px;">
            <span><?= $sukses ?></span>
        </div>
    <?php endif; ?>

    <form method="POST" action="register_mahasiswa.php" autocomplete="off">
        <div class="form-group" style="margin-bottom: 12px;">
            <label for="peran_daftar">Daftar Sebagai *</label>
            <select id="peran_daftar" name="peran_daftar" class="form-control" onchange="ubahRoleForm(this.value)" required>
                <option value="alumni" selected>🎓 Alumni</option>
                <option value="mahasiswa">📘 Mahasiswa Aktif</option>
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 12px;">
            <label for="nim">NIM *</label>
            <input type="text" id="nim" name="nim" class="form-control" required maxlength="7" placeholder="Contoh: 1801233">
        </div>

        <div class="form-group" style="margin-bottom: 12px;">
            <label for="nama_lengkap">Nama Lengkap *</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" required placeholder="Nama lengkap">
        </div>

        <div class="form-group" style="margin-bottom: 12px;">
            <label for="id_prodi">Program Studi *</label>
            <select id="id_prodi" name="id_prodi" class="form-control" required>
                <option value="">-- Pilih Program Studi --</option>
                <?php foreach ($listProdi as $lp): ?>
                    <option value="<?= $lp['id_prodi'] ?>">
                        <?= htmlspecialchars($lp['kode_prodi'] . ' - ' . $lp['nama_prodi'] . ' (' . $lp['jenjang'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- KHUSUS ALUMNI -->
        <div class="form-grid" id="field_alumni" style="margin-bottom: 12px;">
            <div class="form-group">
                <label for="tahun_lulus">Tahun Lulus *</label>
                <input type="number" id="tahun_lulus" name="tahun_lulus" class="form-control" min="1995" max="2030" value="<?= date('Y') ?>">
            </div>

            <div class="form-group">
                <label for="no_hp">No. HP / WhatsApp</label>
                <input type="text" id="no_hp" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx">
            </div>
        </div>

        <!-- KHUSUS MAHASISWA -->
        <div class="form-group" id="field_mahasiswa" style="display:none; margin-bottom: 12px;">
            <label for="semester_aktif">Semester Aktif *</label>
            <input type="number" id="semester_aktif" name="semester_aktif" class="form-control" min="1" max="14" value="7">
        </div>

        <div class="form-group" style="margin-bottom: 12px;">
            <label for="email">Email Login *</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="nama@gmail.com atau @upi.edu">
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="password">Buat Kata Sandi Unik (Min. 6 Karakter) *</label>
            <input type="password" id="password" name="password" class="form-control" required minlength="6" autocomplete="new-password" placeholder="Buat password pribadi Anda">
        </div>

        <button type="submit" name="daftar_akun" class="btn btn-green" style="width: 100%; justify-content: center;">
            ✅ Daftar Akun Sekarang
        </button>
    </form>

    <div style="text-align: center; margin-top: 16px; font-size: 0.85rem;">
        Sudah punya akun? <a href="login.php" style="color: #0b3d26; font-weight: 700;">Masuk di sini</a>
    </div>
</div>

<script>
function ubahRoleForm(peran) {
    const boxAlumni = document.getElementById('field_alumni');
    const boxMhs    = document.getElementById('field_mahasiswa');
    if (peran === 'alumni') {
        boxAlumni.style.display = 'grid';
        boxMhs.style.display    = 'none';
    } else {
        boxAlumni.style.display = 'none';
        boxMhs.style.display    = 'block';
    }
}
</script>

</body>
</html>