<?php
require_once 'config/koneksi.php';

$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

$listAdmin = $pdo->query("SELECT id_admin, nama_admin, jabatan FROM admin_prodi ORDER BY id_admin ASC")->fetchAll();
$listUsers = $pdo->query("
    SELECT u.id_user, u.email, u.peran, COALESCE(a.nama_lengkap, m.nama_lengkap) AS nama
    FROM pengguna u
    LEFT JOIN alumni a ON u.id_user = a.id_user
    LEFT JOIN mahasiswa m ON u.id_user = m.id_user
    WHERE u.peran IN ('alumni', 'mahasiswa')
    ORDER BY u.peran, nama ASC
")->fetchAll();

$editData = null;
if ($isAdmin && isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare("SELECT * FROM kegiatan WHERE id_keg = ?");
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editData = $stmtEdit->fetch();
}

$dataKegiatan = $pdo->query("
    SELECT k.*, ap.nama_admin,
           (SELECT COUNT(*) FROM pendaftaran_kegiatan pk WHERE pk.id_keg = k.id_keg) AS total_pendaftar
    FROM kegiatan k
    JOIN admin_prodi ap ON k.id_admin = ap.id_admin
    ORDER BY k.tanggal_pelaksanaan DESC
")->fetchAll();

require_once 'includes/header.php';
?>

<main class="container">
    <section class="hero-banner">
        <div>
            <h1>Agenda <span>Kegiatan & Seminar</span></h1>
            <p>Pengelolaan seminar karir, workshop teknis, webinar, dan reuni akbar Kemakom FPMIPA UPI</p>
        </div>
        <?php if ($isAdmin): ?>
            <a href="#form-kegiatan" class="btn btn-primary">+ Buat Agenda Kegiatan</a>
        <?php endif; ?>
    </section>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <span><?= $_SESSION['flash']['msg'] ?></span>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:bold;cursor:pointer;">&times;</button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- HAK AKSES FORM KEGIATAN: KHUSUS ADMIN -->
    <?php if ($isAdmin): ?>
        <section class="card" id="form-kegiatan">
            <div class="card-header">
                <h3><?= $editData ? '✏️ Edit Agenda Kegiatan' : '📅 Publikasi Kegiatan Baru' ?></h3>
                <?php if ($editData): ?><a href="kegiatan.php" class="btn btn-dark btn-sm">Batal Edit</a><?php endif; ?>
            </div>

            <form action="proses_kegiatan.php" method="POST">
                <input type="hidden" name="aksi" value="<?= $editData ? 'update' : 'create' ?>">
                <?php if ($editData): ?><input type="hidden" name="id_keg" value="<?= $editData['id_keg'] ?>"><?php endif; ?>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="judul_keg">Judul Kegiatan *</label>
                        <input type="text" id="judul_keg" name="judul_keg" class="form-control" required
                               placeholder="Contoh: Seminar Karir IT 2026" value="<?= htmlspecialchars($editData['judul_keg'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="jenis_keg">Jenis Kegiatan *</label>
                        <select id="jenis_keg" name="jenis_keg" class="form-control" required>
                            <?php $jk = $editData['jenis_keg'] ?? 'seminar'; ?>
                            <option value="seminar"  <?= $jk === 'seminar'  ? 'selected' : '' ?>>Seminar</option>
                            <option value="workshop" <?= $jk === 'workshop' ? 'selected' : '' ?>>Workshop</option>
                            <option value="webinar"  <?= $jk === 'webinar'  ? 'selected' : '' ?>>Webinar</option>
                            <option value="reuni"    <?= $jk === 'reuni'    ? 'selected' : '' ?>>Reuni Alumni</option>
                            <option value="lainnya"  <?= $jk === 'lainnya'  ? 'selected' : '' ?>>Lainnya</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_pelaksanaan">Waktu Pelaksanaan *</label>
                        <?php
                            $tglVal = isset($editData['tanggal_pelaksanaan'])
                                ? date('Y-m-d\TH:i', strtotime($editData['tanggal_pelaksanaan']))
                                : date('Y-m-d\T09:00');
                        ?>
                        <input type="datetime-local" id="tanggal_pelaksanaan" name="tanggal_pelaksanaan" class="form-control" required
                               value="<?= $tglVal ?>">
                    </div>

                    <div class="form-group">
                        <label for="lokasi">Lokasi / Tautan *</label>
                        <input type="text" id="lokasi" name="lokasi" class="form-control" required
                               placeholder="Auditorium FPMIPA / Zoom Meeting" value="<?= htmlspecialchars($editData['lokasi'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="kuota">Kuota Peserta *</label>
                        <input type="number" id="kuota" name="kuota" class="form-control" min="5" max="1000" required
                               value="<?= htmlspecialchars($editData['kuota'] ?? '100') ?>">
                    </div>

                    <div class="form-group">
                        <label for="id_admin">Penanggung Jawab (Admin Prodi) *</label>
                        <select id="id_admin" name="id_admin" class="form-control" required>
                            <?php foreach ($listAdmin as $adm): ?>
                                <option value="<?= $adm['id_admin'] ?>" <?= (isset($editData['id_admin']) && $editData['id_admin'] == $adm['id_admin']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($adm['nama_admin']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="margin-top: 18px;">
                    <button type="submit" class="btn btn-green"><?= $editData ? '💾 Simpan Perubahan' : '➕ Simpan Agenda Kegiatan' ?></button>
                </div>
            </form>
        </section>
    <?php else: ?>
        <div class="alert alert-success">
            <span>ℹ️ Anda mengakses sebagai <strong>Alumni</strong>. Silakan pilih agenda di bawah untuk mendaftar sebagai peserta.</span>
        </div>
    <?php endif; ?>

    <!-- PENDAFTARAN PESERTA KEGIATAN -->
    <section class="card" style="border-left: 6px solid #ffc107;">
        <div class="card-header">
            <h3>🎟️ Registrasi Peserta Kegiatan (Alumni & Mahasiswa)</h3>
        </div>
        <form action="proses_kegiatan.php" method="POST" class="filter-bar" style="margin-bottom:0;">
            <input type="hidden" name="aksi" value="daftar_peserta">
            <select name="id_keg" class="form-control" style="flex:1;" required>
                <option value="">-- Pilih Agenda Kegiatan --</option>
                <?php foreach ($dataKegiatan as $k): ?>
                    <option value="<?= $k['id_keg'] ?>"><?= htmlspecialchars($k['judul_keg']) ?></option>
                <?php endforeach; ?>
            </select>
            <select name="id_user" class="form-control" style="flex:1;" required>
                <option value="">-- Pilih Alumni / Mahasiswa --</option>
                <?php foreach ($listUsers as $u): ?>
                    <option value="<?= $u['id_user'] ?>">
                        [<?= strtoupper($u['peran']) ?>] <?= htmlspecialchars($u['nama'] . ' (' . $u['email'] . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Daftarkan Peserta</button>
        </form>
    </section>

    <!-- TABEL READ KEGIATAN -->
    <section class="card">
        <div class="card-header">
            <h3>📋 Daftar Agenda & Partisipasi Kegiatan</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Judul Kegiatan</th>
                        <th>Kategori</th>
                        <th>Jadwal & Lokasi</th>
                        <th>Pendaftar / Kuota</th>
                        <th>Penanggung Jawab</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataKegiatan as $row): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($row['judul_keg']) ?></strong></td>
                            <td><span class="badge badge-pending"><?= htmlspecialchars($row['jenis_keg']) ?></span></td>
                            <td>
                                <?= date('d M Y, H:i', strtotime($row['tanggal_pelaksanaan'])) ?> WIB<br>
                                <small style="color:#146c43; font-weight:600;"><?= htmlspecialchars($row['lokasi']) ?></small>
                            </td>
                            <td><strong><?= $row['total_pendaftar'] ?> / <?= $row['kuota'] ?></strong> Peserta</td>
                            <td><small><?= htmlspecialchars($row['nama_admin']) ?></small></td>
                            <td style="white-space: nowrap;">
                                <?php if ($isAdmin): ?>
                                    <a href="kegiatan.php?edit=<?= $row['id_keg'] ?>#form-kegiatan" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="proses_kegiatan.php?aksi=delete&id=<?= $row['id_keg'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Hapus kegiatan <?= htmlspecialchars(addslashes($row['judul_keg'])) ?>?')">Hapus</a>
                                <?php else: ?>
                                    <span class="badge badge-verified">Terbuka</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>