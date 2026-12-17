<?php
require_once 'config/koneksi.php';

if ($_SESSION['user_aktif']['peran'] !== 'ADMIN') {
    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Akses ditolak! Halaman Data Mahasiswa hanya untuk Admin Prodi."];
    header("Location: index.php");
    exit;
}

$listProdi    = $pdo->query("SELECT id_prodi, kode_prodi, nama_prodi, jenjang FROM prodi ORDER BY id_prodi ASC")->fetchAll();
$listAngkatan = $pdo->query("SELECT a.id_akt, a.tahun_akt, p.kode_prodi FROM angkatan a JOIN prodi p ON a.id_prodi = p.id_prodi ORDER BY a.tahun_akt DESC")->fetchAll();

$editData = null;
if (isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare("SELECT m.*, u.email FROM mahasiswa m JOIN pengguna u ON m.id_user = u.id_user WHERE m.id_mhs = ?");
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editData = $stmtEdit->fetch();
}

$keyword = trim($_GET['q'] ?? '');
$sql = "
    SELECT m.*, p.kode_prodi, p.nama_prodi, akt.tahun_akt, u.email
    FROM mahasiswa m
    JOIN prodi p ON m.id_prodi = p.id_prodi
    JOIN angkatan akt ON m.id_akt = akt.id_akt
    JOIN pengguna u ON m.id_user = u.id_user
    WHERE 1=1
";
$params = [];
if ($keyword !== '') {
    $sql .= " AND (m.nama_lengkap LIKE ? OR m.nim LIKE ?)";
    $params[] = "%$keyword%";
    $params[] = "%$keyword%";
}
$sql .= " ORDER BY m.id_mhs DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$dataMahasiswa = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<main class="container">
    <section class="hero-banner">
        <div>
            <h1>Direktori <span>Mahasiswa Aktif</span></h1>
            <p>Pendataan mahasiswa PILKOM & ILKOM sebagai calon alumni dan peserta jejaring mentoring</p>
        </div>
        <a href="#form-mhs" class="btn btn-primary">+ Tambah Mahasiswa</a>
    </section>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <span><?= $_SESSION['flash']['msg'] ?></span>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:bold;cursor:pointer;">&times;</button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <section class="card" id="form-mhs">
        <div class="card-header">
            <h3><?= $editData ? '✏️ Edit Mahasiswa: ' . htmlspecialchars($editData['nama_lengkap']) : '📝 Tambah Data Mahasiswa Aktif' ?></h3>
            <?php if ($editData): ?>
                <a href="mahasiswa.php" class="btn btn-dark btn-sm">Batal Edit</a>
            <?php endif; ?>
        </div>

        <form action="proses_mahasiswa.php" method="POST">
            <input type="hidden" name="aksi" value="<?= $editData ? 'update' : 'create' ?>">
            <?php if ($editData): ?>
                <input type="hidden" name="id_mhs" value="<?= $editData['id_mhs'] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label for="nim">NIM (7 Digit) *</label>
                    <input type="text" id="nim" name="nim" class="form-control" maxlength="7" required
                           placeholder="Contoh: 2304112" value="<?= htmlspecialchars($editData['nim'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap *</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" required
                           placeholder="Nama mahasiswa" value="<?= htmlspecialchars($editData['nama_lengkap'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Mahasiswa (@student.upi.edu) *</label>
                    <input type="email" id="email" name="email" class="form-control" required
                           <?= $editData ? 'readonly style="background:#eee;"' : '' ?>
                           placeholder="nama@student.upi.edu" value="<?= htmlspecialchars($editData['email'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label for="id_prodi">Program Studi *</label>
                    <select id="id_prodi" name="id_prodi" class="form-control" required>
                        <option value="">-- Pilih Prodi --</option>
                        <?php foreach ($listProdi as $p): ?>
                            <option value="<?= $p['id_prodi'] ?>" <?= (isset($editData['id_prodi']) && $editData['id_prodi'] == $p['id_prodi']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['kode_prodi'] . ' - ' . $p['nama_prodi']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_akt">Angkatan *</label>
                    <select id="id_akt" name="id_akt" class="form-control" required>
                        <option value="">-- Pilih Angkatan --</option>
                        <?php foreach ($listAngkatan as $a): ?>
                            <option value="<?= $a['id_akt'] ?>" <?= (isset($editData['id_akt']) && $editData['id_akt'] == $a['id_akt']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($a['tahun_akt'] . ' (' . $a['kode_prodi'] . ')') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="semester_aktif">Semester Aktif *</label>
                    <input type="number" id="semester_aktif" name="semester_aktif" class="form-control" min="1" max="14" required
                           value="<?= htmlspecialchars($editData['semester_aktif'] ?? '3') ?>">
                </div>
            </div>

            <div style="margin-top: 18px; display: flex; gap: 10px;">
                <button type="submit" class="btn btn-green"><?= $editData ? '💾 Simpan Perubahan' : '➕ Simpan Mahasiswa' ?></button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h3>📋 Daftar Mahasiswa Aktif Kemakom</h3>
        </div>

        <form method="GET" class="filter-bar">
            <input type="text" name="q" class="form-control" style="flex:1;" placeholder="Cari nama atau NIM mahasiswa..." value="<?= htmlspecialchars($keyword) ?>">
            <button type="submit" class="btn btn-green">Cari</button>
            <?php if ($keyword !== ''): ?><a href="mahasiswa.php" class="btn btn-dark">Reset</a><?php endif; ?>
        </form>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>Semester</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dataMahasiswa as $mhs): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($mhs['nim']) ?></strong></td>
                            <td>
                                <?= htmlspecialchars($mhs['nama_lengkap']) ?><br>
                                <small style="color:#555;"><?= htmlspecialchars($mhs['email']) ?></small>
                            </td>
                            <td><span style="font-weight:700; color:#146c43;"><?= htmlspecialchars($mhs['kode_prodi']) ?></span> — <?= htmlspecialchars($mhs['nama_prodi']) ?></td>
                            <td><?= htmlspecialchars($mhs['tahun_akt']) ?></td>
                            <td><span class="badge badge-verified">Semester <?= htmlspecialchars($mhs['semester_aktif']) ?></span></td>
                            <td style="white-space: nowrap;">
                                <a href="mahasiswa.php?edit=<?= $mhs['id_mhs'] ?>#form-mhs" class="btn btn-primary btn-sm">Edit</a>
                                <a href="proses_mahasiswa.php?aksi=delete&id_user=<?= $mhs['id_user'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Hapus data mahasiswa <?= htmlspecialchars(addslashes($mhs['nama_lengkap'])) ?>?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>