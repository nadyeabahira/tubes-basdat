<?php
require_once 'config/koneksi.php';

$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

$listAlumni    = $pdo->query("SELECT id_alumni, nim, nama_lengkap FROM alumni WHERE status_verif = 'verified' ORDER BY nama_lengkap ASC")->fetchAll();
$listMahasiswa = $pdo->query("SELECT id_mhs, nim, nama_lengkap FROM mahasiswa ORDER BY nama_lengkap ASC")->fetchAll();

$editData = null;
if ($isAdmin && isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare("SELECT * FROM program_mentoring WHERE id_mentoring = ?");
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editData = $stmtEdit->fetch();
}

$dataMentoring = $pdo->query("
    SELECT pm.*, a.nama_lengkap AS nama_mentor, a.tahun_lulus,
           (SELECT COUNT(*) FROM peserta_mentoring psm WHERE psm.id_mentoring = pm.id_mentoring) AS jumlah_peserta
    FROM program_mentoring pm
    JOIN alumni a ON pm.id_alumni_mentor = a.id_alumni
    ORDER BY pm.id_mentoring DESC
")->fetchAll();

require_once 'includes/header.php';
?>

<main class="container">
    <section class="hero-banner">
        <div>
            <h1>Program <span>Mentoring Alumni</span></h1>
            <p>Jembatan bimbingan karir, riset, dan keahlian teknis dari alumni kepada mahasiswa aktif</p>
        </div>
        <a href="#form-mentoring" class="btn btn-primary">+ Buat Kelas Mentoring</a>
    </section>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <span><?= $_SESSION['flash']['msg'] ?></span>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:bold;cursor:pointer;">&times;</button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- FORM CREATE / UPDATE PROGRAM MENTORING -->
    <section class="card" id="form-mentoring">
        <div class="card-header">
            <h3><?= $editData ? '✏️ Edit Program Mentoring' : '🤝 Buka Program Mentoring Baru' ?></h3>
            <?php if ($editData): ?><a href="mentoring.php" class="btn btn-dark btn-sm">Batal Edit</a><?php endif; ?>
        </div>

        <form action="proses_mentoring.php" method="POST">
            <input type="hidden" name="aksi" value="<?= $editData ? 'update' : 'create' ?>">
            <?php if ($editData): ?><input type="hidden" name="id_mentoring" value="<?= $editData['id_mentoring'] ?>"><?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="id_alumni_mentor">Alumni Mentor *</label>
                    <select id="id_alumni_mentor" name="id_alumni_mentor" class="form-control" required>
                        <option value="">-- Pilih Mentor Alumni --</option>
                        <?php foreach ($listAlumni as $al): ?>
                            <option value="<?= $al['id_alumni'] ?>" <?= (isset($editData['id_alumni_mentor']) && $editData['id_alumni_mentor'] == $al['id_alumni']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($al['nama_lengkap'] . ' (' . $al['nim'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="topik_mentoring">Topik Mentoring *</label>
                    <input type="text" id="topik_mentoring" name="topik_mentoring" class="form-control" required
                           placeholder="Contoh: Persiapan Karir Software Engineer" value="<?= htmlspecialchars($editData['topik_mentoring'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="kuota_mentee">Kuota Peserta (Mentee) *</label>
                    <input type="number" id="kuota_mentee" name="kuota_mentee" class="form-control" min="1" max="50" required
                           value="<?= htmlspecialchars($editData['kuota_mentee'] ?? '10') ?>">
                </div>

                <div class="form-group">
                    <label for="tanggal_mulai">Tanggal Mulai *</label>
                    <input type="date" id="tanggal_mulai" name="tanggal_mulai" class="form-control" required
                           value="<?= htmlspecialchars($editData['tanggal_mulai'] ?? date('Y-m-d')) ?>">
                </div>

                <div class="form-group">
                    <label for="status_program">Status Program *</label>
                    <select id="status_program" name="status_program" class="form-control" required>
                        <?php $st = $editData['status_program'] ?? 'buka'; ?>
                        <option value="buka"     <?= $st === 'buka'     ? 'selected' : '' ?>>Buka Pendaftaran</option>
                        <option value="berjalan" <?= $st === 'berjalan' ? 'selected' : '' ?>>Sedang Berjalan</option>
                        <option value="selesai"  <?= $st === 'selesai'  ? 'selected' : '' ?>>Selesai</option>
                    </select>
                </div>

                <div class="form-group full">
                    <label for="deskripsi">Deskripsi & Silabus Singkat</label>
                    <input type="text" id="deskripsi" name="deskripsi" class="form-control"
                           placeholder="Penjelasan singkat materi mentoring..." value="<?= htmlspecialchars($editData['deskripsi'] ?? '') ?>">
                </div>
            </div>

            <div style="margin-top: 18px;">
                <button type="submit" class="btn btn-green"><?= $editData ? '💾 Simpan Perubahan' : '➕ Publikasikan Mentoring' ?></button>
            </div>
        </form>
    </section>

    <!-- PENDAFTARAN MENTEE -->
    <section class="card" style="border-left: 6px solid #ffc107;">
        <div class="card-header">
            <h3>🧑‍🎓 Daftarkan Mahasiswa ke Program Mentoring</h3>
        </div>
        <form action="proses_mentoring.php" method="POST" class="filter-bar" style="margin-bottom:0;">
            <input type="hidden" name="aksi" value="daftar_mentee">
            <select name="id_mentoring" class="form-control" style="flex:1;" required>
                <option value="">-- Pilih Kelas Mentoring --</option>
                <?php foreach ($dataMentoring as $pm): ?>
                    <option value="<?= $pm['id_mentoring'] ?>">
                        <?= htmlspecialchars($pm['topik_mentoring'] . ' — Mentor: ' . $pm['nama_mentor']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select name="id_mhs" class="form-control" style="flex:1;" required>
                <option value="">-- Pilih Mahasiswa --</option>
                <?php foreach ($listMahasiswa as $m): ?>
                    <option value="<?= $m['id_mhs'] ?>"><?= htmlspecialchars($m['nim'] . ' - ' . $m['nama_lengkap']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Daftarkan Mentee</button>
        </form>
    </section>

    <!-- TABEL READ PROGRAM MENTORING -->
    <section class="card">
        <div class="card-header">
            <h3>📋 Daftar Kelas Mentoring Aktif</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Topik Mentoring</th>
                        <th>Mentor Alumni</th>
                        <th>Mulai</th>
                        <th>Kuota Terisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataMentoring as $row): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($row['topik_mentoring']) ?></strong><br>
                                <small style="color:#555;"><?= htmlspecialchars($row['deskripsi']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['nama_mentor']) ?> <small>(Lulus <?= $row['tahun_lulus'] ?>)</small></td>
                            <td><?= htmlspecialchars($row['tanggal_mulai']) ?></td>
                            <td><strong><?= $row['jumlah_peserta'] ?> / <?= $row['kuota_mentee'] ?></strong> Mentee</td>
                            <td>
                                <span class="badge <?= $row['status_program'] === 'buka' ? 'badge-verified' : 'badge-pending' ?>">
                                    <?= htmlspecialchars($row['status_program']) ?>
                                </span>
                            </td>
                            <td style="white-space: nowrap;">
                                <?php if ($isAdmin): ?>
                                    <a href="mentoring.php?edit=<?= $row['id_mentoring'] ?>#form-mentoring" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="proses_mentoring.php?aksi=delete&id=<?= $row['id_mentoring'] ?>" class="btn btn-danger btn-sm"
                                       onclick="return confirm('Hapus program mentoring ini?')">Hapus</a>
                                <?php else: ?>
                                    <span style="color:#888; font-size:0.8rem;">Hanya Lihat</span>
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