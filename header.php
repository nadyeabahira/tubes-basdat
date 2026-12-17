<?php
$user = $_SESSION['user_aktif'];
$inisial = strtoupper(substr($user['nama'], 0, 1));
$halamanAktif = basename($_SERVER['PHP_SELF']);
$isAdmin = ($user['peran'] === 'ADMIN');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kemakom Tracer Study — FPMIPA UPI</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<!-- HEADER: HANYA HAMBURGER MENU & KETERANGAN PENGGUNA AKTIF -->
<header class="topbar">
    <button class="hamburger-btn" id="btnHamburger" aria-label="Buka Menu Navigasi" title="Menu Navigasi">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <div class="user-access-info">
        <div class="user-meta">
            <span class="user-name"><?= htmlspecialchars($user['nama']) ?></span>
            <span class="user-role"><?= htmlspecialchars($user['peran']) ?> • <?= htmlspecialchars($user['email']) ?></span>
        </div>
        <div class="user-avatar" title="<?= htmlspecialchars($user['jabatan']) ?>">
            <?= $inisial ?>
        </div>
    </div>
</header>

<!-- SIDEBAR DRAWER -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<aside class="sidebar-drawer" id="sidebarDrawer">
    <div class="drawer-header">
        <div class="drawer-brand">
            <h2>KEMAKOM TRACER</h2>
            <p>PILKOM & ILKOM FPMIPA UPI</p>
        </div>
        <button class="close-drawer" id="btnCloseDrawer">&times;</button>
    </div>

    <nav class="drawer-nav">
        <a href="index.php" class="<?= $halamanAktif === 'index.php' ? 'active' : '' ?>">
            🎓 Data & Verifikasi Alumni
        </a>

        <a href="kuesioner.php" class="<?= $halamanAktif === 'kuesioner.php' ? 'active' : '' ?>">
            📋 Kuesioner Tracer Study
        </a>

        <a href="kontribusi.php" class="<?= $halamanAktif === 'kontribusi.php' ? 'active' : '' ?>">
            🎁 Kontribusi Alumni
        </a>

        <?php if ($isAdmin): ?>
            <a href="mahasiswa.php" class="<?= $halamanAktif === 'mahasiswa.php' ? 'active' : '' ?>">
                🧑‍🎓 Data Mahasiswa Aktif
            </a>
        <?php endif; ?>

        <a href="mentoring.php" class="<?= $halamanAktif === 'mentoring.php' ? 'active' : '' ?>">
            🤝 Program Mentoring
        </a>
        <a href="kegiatan.php" class="<?= $halamanAktif === 'kegiatan.php' ? 'active' : '' ?>">
            📅 Kegiatan & Seminar
        </a>
    </nav>

    <div class="drawer-footer">
        <div style="margin-bottom: 10px; font-size: 0.78rem; color: #ccc;">
            Login sebagai: <strong style="color: #ffc107;"><?= htmlspecialchars($user['peran']) ?></strong>
        </div>
        <a href="logout.php" class="btn btn-danger btn-sm" style="width: 100%; justify-content: center;"
           onclick="return confirm('Yakin ingin keluar dari sistem?')">
            🚪 Keluar (Logout)
        </a>
    </div>
</aside>