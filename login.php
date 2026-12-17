<?php
require_once 'config/koneksi.php';

if (isset($_SESSION['user_aktif'])) {
    header("Location: index.php");
    exit;
}

$error = '';

// LOGIKA LOGIN MANUAL (EMAIL & PASSWORD PRIBADI MASING-MASING)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_manual'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = "Email dan kata sandi wajib diisi.";
    } else {
        $stmt = $pdo->prepare("
            SELECT 
                u.id_user, u.email, u.pw_hash, u.peran, u.status_aktif,
                COALESCE(ap.nama_admin, al.nama_lengkap, m.nama_lengkap, 'Pengguna Kemakom') AS nama,
                COALESCE(
                    ap.jabatan,
                    CONCAT('Alumni Lulusan ', al.tahun_lulus),
                    CONCAT('Mahasiswa Semester ', m.semester_aktif)
                ) AS jabatan
            FROM pengguna u
            LEFT JOIN admin_prodi ap ON u.id_user = ap.id_user
            LEFT JOIN alumni al      ON u.id_user = al.id_user
            LEFT JOIN mahasiswa m    ON u.id_user = m.id_user
            WHERE u.email = ? AND u.peran IN ('admin', 'alumni', 'mahasiswa')
            LIMIT 1
        ");
        $stmt->execute([$email]);
        $akun = $stmt->fetch();

        if ($akun) {
            if ((int)$akun['status_aktif'] !== 1) {
                $error = "Akun Anda berstatus nonaktif. Silakan hubungi Admin Prodi.";
            } elseif (password_verify($password, $akun['pw_hash']) || $password === $akun['pw_hash']) {
                $_SESSION['user_aktif'] = [
                    'id_user' => $akun['id_user'],
                    'nama'    => $akun['nama'],
                    'email'   => $akun['email'],
                    'peran'   => strtoupper($akun['peran']),
                    'jabatan' => $akun['jabatan']
                ];
                header("Location: index.php");
                exit;
            } else {
                $error = "Password yang Anda masukkan salah.";
            }
        } else {
            $error = "Email tidak terdaftar atau tidak memiliki akses ke portal ini.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Kemakom Tracer Study FPMIPA UPI</title>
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
            max-width: 450px;
            border-radius: 14px;
            padding: 32px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.4);
            border-top: 6px solid #ffc107;
        }
        .login-header {
            text-align: center;
            margin-bottom: 22px;
        }
        .login-header h1 {
            color: #0b3d26;
            font-size: 1.5rem;
            margin-bottom: 4px;
        }
        .login-header h1 span { color: #146c43; }
        .login-header p { color: #555; font-size: 0.85rem; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-header">
        <h1>KEMAKOM <span>TRACER STUDY</span></h1>
        <p>Portal Alumni Prodi PILKOM & ILKOM FPMIPA UPI</p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error" style="margin-bottom: 16px;">
            <span><?= htmlspecialchars($error) ?></span>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['logout'])): ?>
        <div class="alert alert-success" style="margin-bottom: 16px;">
            <span>Anda berhasil keluar dari sistem.</span>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php" autocomplete="off">
        <div class="form-group" style="margin-bottom: 12px;">
            <label for="email">Email Terdaftar</label>
            <input type="email" id="email" name="email" class="form-control" required
                   autocomplete="off"
                   placeholder="Masukkan email Anda">
        </div>

        <div class="form-group" style="margin-bottom: 18px;">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" class="form-control" required
                   autocomplete="current-password"
                   placeholder="Masukkan password Anda">
        </div>

        <button type="submit" name="login_manual" class="btn btn-green" style="width: 100%; justify-content: center;">
            🔐 Masuk ke Sistem
        </button>
    </form>

    <div style="text-align: center; margin-top: 16px; font-size: 0.85rem; color: #555;">
        Belum punya akun? <a href="register_mahasiswa.php" style="color: #0b3d26; font-weight: 700;">Daftar di sini</a>
    </div>
</div>

</body>
</html>