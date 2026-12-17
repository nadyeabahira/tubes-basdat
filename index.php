<?php
require_once 'config/koneksi.php';

/** @var PDO $pdo */
$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

// Ambil daftar program studi dari tabel `prodi`
$listProdi = $pdo->query("SELECT `id_prodi`, `kode_prodi`, `nama_prodi`, `jenjang` FROM `prodi` ORDER BY `id_prodi` ASC")->fetchAll();

// Mode Edit (Hanya ADMIN)
$editAlumni = null;
if ($isAdmin && isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare("SELECT * FROM `alumni` WHERE `id_alumni` = ?");
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editAlumni = $stmtEdit->fetch();
}

// Ambil daftar akun dari tabel `pengguna`
$listUsers = [];
if ($isAdmin) {
    $listUsers = $pdo->query("SELECT `id_user`, `email`, `peran` FROM `pengguna` WHERE `peran` = 'alumni' ORDER BY `id_user` ASC")->fetchAll();
}

// Ambil seluruh data alumni lengkap dengan prodi & instansi/jabatan aktif
$daftarAlumni = $pdo->query("
    SELECT 
        al.*,
        pr.kode_prodi,
        pr.nama_prodi,
        rp.posisi_jabatan AS jabatan,
        ins.nama_instansi AS instansi
    FROM `alumni` al
    LEFT JOIN `prodi` pr ON al.id_prodi = pr.id_prodi
    LEFT JOIN `riwayat_pekerjaan` rp ON al.id_alumni = rp.id_alumni AND rp.tanggal_selesai IS NULL
    LEFT JOIN `instansi` ins ON rp.id_instansi = ins.id_instansi
    ORDER BY al.tahun_lulus DESC, al.nama_lengkap ASC
")->fetchAll();

// Hitung statistik
$totalAlumni   = count($daftarAlumni);
$totalVerified = 0;
$totalPending  = 0;
foreach ($daftarAlumni as $al) {
    if (($al['status_verif'] ?? '') === 'verified') $totalVerified++;
    elseif (($al['status_verif'] ?? '') === 'pending') $totalPending++;
}

require_once 'includes/header.php';
?>

<main class="container">
    <section class="hero-banner">
        <div>
            <h1>Direktori & <span>Verifikasi Alumni</span></h1>
            <p>Basis data lulusan Pendidikan Ilmu Komputer & Ilmu Komputer FPMIPA UPI</p>
        </div>
        <?php if ($isAdmin): ?>
            <a href="#form-alumni" class="btn btn-primary">+ Tambah Data Alumni</a>
        <?php endif; ?>
    </section>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <span><?= $_SESSION['flash']['msg'] ?></span>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:bold;cursor:pointer;">&times;</button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- RINGKASAN STATISTIK -->
    <section class="stats-grid" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:24px;">
        <div class="card" style="margin-bottom:0; border-left: 5px solid #0b3d26;">
            <small style="color:#666;">Total Alumni Terdata</small>
            <h2 style="margin:6px 0 0; color:#0b3d26;"><?= $totalAlumni ?></h2>
        </div>
        <div class="card" style="margin-bottom:0; border-left: 5px solid #146c43;">
            <small style="color:#666;">Terverifikasi Prodi</small>
            <h2 style="margin:6px 0 0; color:#146c43;"><?= $totalVerified ?></h2>
        </div>
        <div class="card" style="margin-bottom:0; border-left: 5px solid #ffc107;">
            <small style="color:#666;">Menunggu Verifikasi</small>
            <h2 style="margin:6px 0 0; color:#b58900;"><?= $totalPending ?></h2>
        </div>
    </section>

    <!-- FORM TAMBAH & EDIT ALUMNI (KHUSUS ADMIN SAJA) -->
    <?php if ($isAdmin): ?>
        <section class="card" id="form-alumni" style="border-left: 6px solid #0b3d26;">
            <div class="card-header">
                <h3><?= $editAlumni ? '✏️ Edit Data Alumni' : '➕ Tambah Data & Akun Alumni Baru (Admin Prodi)' ?></h3>
                <?php if ($editAlumni): ?>
                    <a href="index.php" class="btn btn-dark btn-sm">Batal Edit</a>
                <?php endif; ?>
            </div>

            <form action="proses_alumni.php" method="POST">
                <input type="hidden" name="aksi" value="<?= $editAlumni ? 'update' : 'create' ?>">
                <?php if ($editAlumni): ?>
                    <input type="hidden" name="id_alumni" value="<?= $editAlumni['id_alumni'] ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="nim">NIM *</label>
                        <input type="text" id="nim" name="nim" class="form-control" required maxlength="7"
                               placeholder="Contoh: 2001234"
                               value="<?= htmlspecialchars($editAlumni['nim'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="nama_lengkap">Nama Lengkap Alumni *</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" required
                               placeholder="Nama lengkap beserta gelar"
                               value="<?= htmlspecialchars($editAlumni['nama_lengkap'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="prodi">Program Studi *</label>
                        <select id="prodi" name="prodi" class="form-control" required>
                            <?php foreach ($listProdi as $lp): ?>
                                <option value="<?= $lp['id_prodi'] ?>"
                                    <?= (isset($editAlumni['id_prodi']) && (int)$editAlumni['id_prodi'] === (int)$lp['id_prodi']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lp['kode_prodi'] . ' - ' . $lp['nama_prodi'] . ' (' . $lp['jenjang'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tahun_lulus">Tahun Lulus *</label>
                        <input type="number" id="tahun_lulus" name="tahun_lulus" class="form-control" required
                               min="1995" max="2030" value="<?= htmlspecialchars($editAlumni['tahun_lulus'] ?? date('Y')) ?>">
                    </div>

                    <div class="form-group">
                        <label for="no_hp">Nomor HP / WhatsApp</label>
                        <input type="text" id="no_hp" name="no_hp" class="form-control"
                               placeholder="08xxxxxxxxxx"
                               value="<?= htmlspecialchars($editAlumni['no_hp'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="status_verifikasi">Status Verifikasi</label>
                        <?php $sv = $editAlumni['status_verif'] ?? 'verified'; ?>
                        <select id="status_verifikasi" name="status_verifikasi" class="form-control">
                            <option value="verified" <?= $sv === 'verified' ? 'selected' : '' ?>>Verified (Terverifikasi)</option>
                            <option value="pending"  <?= $sv === 'pending'  ? 'selected' : '' ?>>Pending (Menunggu)</option>
                            <option value="rejected" <?= $sv === 'rejected' ? 'selected' : '' ?>>Rejected (Ditolak)</option>
                        </select>
                    </div>

                    <!-- BAGIAN PENGATURAN AKUN LOGIN ALUMNI (PASSWORD UNIK) -->
                    <div class="form-group full" style="background:#f4f8f5; padding:14px; border-radius:8px; border:1px solid #d5e3d8; margin-top:8px;">
                        <label style="color:#0b3d26; font-weight:700; margin-bottom:10px; display:block;">
                            🔐 Pengaturan Akun Login Alumni (Password Unik per Akun)
                        </label>

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="mode_akun">Opsi Akun Login</label>
                                <select id="mode_akun" name="mode_akun" class="form-control" onchange="toggleFormAkun(this.value)">
                                    <?php if (!$editAlumni): ?>
                                        <option value="buat_baru" selected>✨ Buat Akun Login Baru Sekaligus</option>
                                    <?php endif; ?>
                                    <option value="pilih_ada" <?= $editAlumni ? 'selected' : '' ?>>🔗 Tautkan ke Akun yang Sudah Ada</option>
                                </select>
                            </div>

                            <!-- Input Buat Akun Baru -->
                            <div class="form-group" id="box_email_baru" style="<?= $editAlumni ? 'display:none;' : '' ?>">
                                <label for="email_baru">Email Login Alumni *</label>
                                <input type="email" id="email_baru" name="email_baru" class="form-control"
                                       placeholder="nama.alumni@gmail.com" <?= !$editAlumni ? 'required' : '' ?>>
                            </div>

                            <div class="form-group" id="box_pass_baru" style="<?= $editAlumni ? 'display:none;' : '' ?>">
                                <label for="password_baru">Password Unik Alumni *</label>
                                <div style="display:flex; gap:8px;">
                                    <input type="text" id="password_baru" name="password_baru" class="form-control"
                                           placeholder="Ketik / klik Acak Password" minlength="6" <?= !$editAlumni ? 'required' : '' ?>>
                                    <button type="button" class="btn btn-dark btn-sm" onclick="generatePasswordUnik()" title="Buat password acak unik">
                                        🎲 Acak
                                    </button>
                                </div>
                            </div>

                            <!-- Dropdown Tautkan Akun yang Sudah Ada -->
                            <div class="form-group" id="box_pilih_akun" style="<?= $editAlumni ? '' : 'display:none;' ?>">
                                <label for="id_user">Pilih Akun Terdaftar</label>
                                <select id="id_user" name="id_user" class="form-control">
                                    <option value="">-- Pilih Akun Alumni --</option>
                                    <?php foreach ($listUsers as $u): ?>
                                        <option value="<?= $u['id_user'] ?>"
                                            <?= (isset($editAlumni['id_user']) && (int)$editAlumni['id_user'] === (int)$u['id_user']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars('#' . $u['id_user'] . ' - ' . $u['email']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top: 16px;">
                    <button type="submit" class="btn btn-green">
                        <?= $editAlumni ? '💾 Simpan Perubahan Data' : '➕ Simpan Data & Akun Alumni' ?>
                    </button>
                </div>
            </form>
        </section>

        <script>
        function generatePasswordUnik() {
            const nimInput = document.getElementById('nim').value.trim();
            const prefix   = nimInput ? 'Alm' + nimInput : 'Kemakom';
            const acak     = Math.floor(1000 + Math.random() * 9000);
            document.getElementById('password_baru').value = prefix + '#' + acak;
        }

        function toggleFormAkun(mode) {
            const boxEmail  = document.getElementById('box_email_baru');
            const boxPass   = document.getElementById('box_pass_baru');
            const boxPilih  = document.getElementById('box_pilih_akun');
            const inpEmail  = document.getElementById('email_baru');
            const inpPass   = document.getElementById('password_baru');

            if (mode === 'buat_baru') {
                boxEmail.style.display = 'block';
                boxPass.style.display  = 'block';
                boxPilih.style.display = 'none';
                inpEmail.required      = true;
                inpPass.required       = true;
            } else {
                boxEmail.style.display = 'none';
                boxPass.style.display  = 'none';
                boxPilih.style.display = 'block';
                inpEmail.required      = false;
                inpPass.required       = false;
            }
        }
        </script>
    <?php endif; ?>

    <!-- TABEL DIREKTORI ALUMNI -->
    <section class="card">
        <div class="card-header">
            <h3>🎓 Direktori Alumni Kemakom FPMIPA UPI</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Program Studi</th>
                        <th>Tahun Lulus</th>
                        <th>Karier & Instansi</th>
                        <th>Status</th>
                        <?php if ($isAdmin): ?><th>Aksi Admin</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftarAlumni)): ?>
                        <tr><td colspan="7" style="text-align:center; padding: 20px;">Belum ada data alumni yang tersimpan.</td></tr>
                    <?php else: ?>
                        <?php foreach ($daftarAlumni as $al): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($al['nim']) ?></strong></td>
                                <td>
                                    <strong><?= htmlspecialchars($al['nama_lengkap']) ?></strong>
                                    <?php if (!empty($al['no_hp']) && $isAdmin): ?>
                                        <br><small style="color:#666;">📞 <?= htmlspecialchars($al['no_hp']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge badge-pending"><?= htmlspecialchars($al['kode_prodi'] ?? '-') ?></span></td>
                                <td><?= htmlspecialchars($al['tahun_lulus']) ?></td>
                                <td>
                                    <?php if (!empty($al['jabatan'])): ?>
                                        <strong><?= htmlspecialchars($al['jabatan']) ?></strong><br>
                                    <?php endif; ?>
                                    <small style="color:#555;"><?= !empty($al['instansi']) ? htmlspecialchars($al['instansi']) : '-' ?></small>
                                </td>
                                <td>
                                    <?php
                                    $stVal = $al['status_verif'] ?? 'pending';
                                    $badge = $stVal === 'verified' ? 'badge-verified' : ($stVal === 'rejected' ? 'badge-rejected' : 'badge-pending');
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= strtoupper(htmlspecialchars($stVal)) ?></span>
                                </td>

                                <?php if ($isAdmin): ?>
                                    <td style="white-space: nowrap;">
                                        <a href="index.php?edit=<?= $al['id_alumni'] ?>#form-alumni" class="btn btn-primary btn-sm">Edit</a>
                                        <a href="proses_alumni.php?aksi=delete&id=<?= $al['id_alumni'] ?>" class="btn btn-danger btn-sm"
                                           onclick="return confirm('Yakin ingin menghapus data alumni ini?')">Hapus</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>