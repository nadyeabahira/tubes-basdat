<?php
require_once 'config/koneksi.php';

/** @var PDO $pdo */
$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

// Deteksi otomatis nama tabel kontribusi di database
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

if (!$tblKontribusi) {
    die("Tabel kontribusi alumni tidak ditemukan di database.");
}

// Baca struktur kolom tabel kontribusi secara otomatis
$cols = $pdo->query("DESCRIBE `$tblKontribusi`")->fetchAll(PDO::FETCH_COLUMN);
$pkKontribusi = $cols[0];

// Petakan kolom-kolom yang tersedia di tabel kontribusi
$colJenis  = null;
$colJudul  = null;
$colDesk   = null;
$colTgl    = null;
$colStatus = null;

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

// Deteksi kolom instansi/perusahaan yang sebenarnya ada di tabel alumni
$colsAlumni = $pdo->query("DESCRIBE `alumni`")->fetchAll(PDO::FETCH_COLUMN);
$colInstansi = null;
foreach ($colsAlumni as $ca) {
    if (preg_match('/(instansi|perusahaan|kantor|tempat_kerja|pekerjaan)/i', $ca)) {
        $colInstansi = $ca;
        break;
    }
}

// Mode Edit (Hanya Admin)
$editData = null;
if ($isAdmin && isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare("SELECT * FROM `$tblKontribusi` WHERE `$pkKontribusi` = ?");
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editData = $stmtEdit->fetch();
}

// Ambil daftar alumni untuk dropdown / auto-detect user login
$listAlumni = $pdo->query("SELECT id_alumni, id_user, nim, nama_lengkap, tahun_lulus FROM alumni ORDER BY nama_lengkap ASC")->fetchAll();
$alumniLogin = null;
foreach ($listAlumni as $al) {
    if ($al['id_user'] == $_SESSION['user_aktif']['id_user']) {
        $alumniLogin = $al;
        break;
    }
}

// Ambil semua data kontribusi beserta seluruh kolom alumni (al.*) tanpa hardcode kolom spesifik
$daftarKontribusi = $pdo->query("
    SELECT k.*, al.*
    FROM `$tblKontribusi` k
    JOIN alumni al ON k.id_alumni = al.id_alumni
    ORDER BY k.`$pkKontribusi` DESC
")->fetchAll();

require_once 'includes/header.php';
?>

<main class="container">
    <section class="hero-banner">
        <div>
            <h1>Kontribusi <span>Alumni Kemakom</span></h1>
            <p>Rekam jejak sumbangsih alumni untuk pengembangan Prodi PILKOM & ILKOM FPMIPA UPI</p>
        </div>
        <a href="#form-kontribusi" class="btn btn-primary">+ Catat Kontribusi Baru</a>
    </section>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <span><?= $_SESSION['flash']['msg'] ?></span>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:bold;cursor:pointer;">&times;</button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- FORM INPUT / EDIT KONTRIBUSI -->
    <section class="card" id="form-kontribusi" style="border-left: 6px solid #146c43;">
        <div class="card-header">
            <h3>
                <?php if ($editData && $isAdmin): ?>
                    ✏️ Edit & Verifikasi Kontribusi Alumni
                <?php else: ?>
                    🤝 <?= $isAdmin ? 'Input Data Kontribusi Alumni (Admin)' : 'Ajukan Catatan Kontribusi Alumni' ?>
                <?php endif; ?>
            </h3>
            <?php if ($editData && $isAdmin): ?>
                <a href="kontribusi.php" class="btn btn-dark btn-sm">Batal Edit</a>
            <?php endif; ?>
        </div>

        <form action="proses_kontribusi.php" method="POST">
            <input type="hidden" name="aksi" value="<?= ($editData && $isAdmin) ? 'update' : 'create' ?>">
            <?php if ($editData && $isAdmin): ?>
                <input type="hidden" name="id_kontribusi" value="<?= $editData[$pkKontribusi] ?>">
            <?php endif; ?>

            <div class="form-grid">
                <!-- Identitas Alumni -->
                <div class="form-group">
                    <label for="id_alumni">Nama Alumni Pemberi Kontribusi *</label>
                    <?php if ($alumniLogin && !$isAdmin): ?>
                        <input type="hidden" name="id_alumni" value="<?= $alumniLogin['id_alumni'] ?>">
                        <input type="text" class="form-control" readonly style="background:#f0f4f1; font-weight:600;"
                               value="<?= htmlspecialchars($alumniLogin['nim'] . ' - ' . $alumniLogin['nama_lengkap']) ?>">
                    <?php else: ?>
                        <select id="id_alumni" name="id_alumni" class="form-control" required>
                            <option value="">-- Pilih Alumni --</option>
                            <?php foreach ($listAlumni as $al): ?>
                                <option value="<?= $al['id_alumni'] ?>"
                                    <?= (isset($editData['id_alumni']) && $editData['id_alumni'] == $al['id_alumni']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($al['nim'] . ' - ' . $al['nama_lengkap'] . ' (Lulus ' . $al['tahun_lulus'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>

                <!-- Jenis Kontribusi -->
                <?php if ($colJenis): ?>
                    <div class="form-group">
                        <label for="jenis_kontribusi">Jenis Kontribusi *</label>
                        <?php $jn = $editData[$colJenis] ?? 'lowongan_kerja'; ?>
                        <select id="jenis_kontribusi" name="jenis_kontribusi" class="form-control" required>
                            <option value="lowongan_kerja"  <?= $jn === 'lowongan_kerja'  ? 'selected' : '' ?>>Info Lowongan Kerja / Magang</option>
                            <option value="narasumber"      <?= $jn === 'narasumber'      ? 'selected' : '' ?>>Narasumber / Dosen Tamu / Juri</option>
                            <option value="donasi_beasiswa" <?= $jn === 'donasi_beasiswa' ? 'selected' : '' ?>>Donasi / Beasiswa Mahasiswa</option>
                            <option value="hibah_fasilitas" <?= $jn === 'hibah_fasilitas' ? 'selected' : '' ?>>Hibah Perangkat / Buku / Software</option>
                            <option value="lainnya"         <?= $jn === 'lainnya'         ? 'selected' : '' ?>>Kontribusi Lainnya</option>
                        </select>
                    </div>
                <?php endif; ?>

                <!-- Judul (Jika kolom judul ada di tabel) -->
                <?php if ($colJudul): ?>
                    <div class="form-group">
                        <label for="judul_kontribusi">Judul / Topik Kontribusi *</label>
                        <input type="text" id="judul_kontribusi" name="judul_kontribusi" class="form-control" required
                               placeholder="Contoh: Rekrutmen Software Engineer Intern atau Hibah Buku Algoritma"
                               value="<?= htmlspecialchars($editData[$colJudul] ?? '') ?>">
                    </div>
                <?php endif; ?>

                <!-- Tanggal Kontribusi -->
                <?php if ($colTgl): ?>
                    <div class="form-group">
                        <label for="tanggal_kontribusi">Tanggal Pelaksanaan / Penyerahan *</label>
                        <input type="date" id="tanggal_kontribusi" name="tanggal_kontribusi" class="form-control" required
                               value="<?= htmlspecialchars($editData[$colTgl] ?? date('Y-m-d')) ?>">
                    </div>
                <?php endif; ?>

                <!-- Status Verifikasi (Hanya muncul untuk Admin) -->
                <?php if ($isAdmin && $colStatus): ?>
                    <div class="form-group">
                        <label for="status_kontribusi">Status Validasi Prodi</label>
                        <?php $st = $editData[$colStatus] ?? 'verified'; ?>
                        <select id="status_kontribusi" name="status_kontribusi" class="form-control">
                            <option value="pending"  <?= $st === 'pending'  ? 'selected' : '' ?>>Pending (Menunggu Cek)</option>
                            <option value="verified" <?= $st === 'verified' ? 'selected' : '' ?>>Verified (Terkonfirmasi)</option>
                            <option value="rejected" <?= $st === 'rejected' ? 'selected' : '' ?>>Rejected (Ditolak)</option>
                        </select>
                    </div>
                <?php endif; ?>

                <!-- Deskripsi Lengkap -->
                <?php if ($colDesk): ?>
                    <div class="form-group full">
                        <label for="deskripsi">Rincian / Keterangan Kontribusi *</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" required
                                  placeholder="Jelaskan detail kontribusi, tautan pendaftaran lowongan, nominal donasi, atau spesifikasi barang..."><?= htmlspecialchars($editData[$colDesk] ?? '') ?></textarea>
                    </div>
                <?php endif; ?>
            </div>

            <div style="margin-top: 16px;">
                <button type="submit" class="btn btn-green">
                    <?= ($editData && $isAdmin) ? '💾 Simpan Perubahan' : '📤 Kirim Catatan Kontribusi' ?>
                </button>
            </div>
        </form>
    </section>

    <!-- TABEL REKAP KONTRIBUSI ALUMNI -->
    <section class="card">
        <div class="card-header">
            <h3>📋 Daftar Kontribusi Alumni Terdaftar</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Alumni & Instansi</th>
                        <?php if ($colJenis): ?><th>Kategori</th><?php endif; ?>
                        <?php if ($colJudul): ?><th>Judul</th><?php endif; ?>
                        <?php if ($colDesk): ?><th>Rincian Kontribusi</th><?php endif; ?>
                        <?php if ($colTgl): ?><th>Tanggal</th><?php endif; ?>
                        <?php if ($colStatus): ?><th>Status</th><?php endif; ?>
                        <?php if ($isAdmin): ?><th>Aksi Admin</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($daftarKontribusi)): ?>
                        <tr><td colspan="8" style="text-align:center; padding: 20px;">Belum ada data kontribusi alumni yang tercatat.</td></tr>
                    <?php else: ?>
                        <?php foreach ($daftarKontribusi as $idx => $row): ?>
                            <?php
                            $infoInstansi = ($colInstansi && !empty($row[$colInstansi]))
                                ? $row[$colInstansi]
                                : 'Lulusan ' . ($row['tahun_lulus'] ?? 'UPI');
                            ?>
                            <tr>
                                <td><strong><?= $idx + 1 ?></strong></td>
                                <td>
                                    <strong><?= htmlspecialchars($row['nama_lengkap']) ?></strong><br>
                                    <small style="color:#666;">NIM: <?= htmlspecialchars($row['nim']) ?> • <?= htmlspecialchars($infoInstansi) ?></small>
                                </td>
                                <?php if ($colJenis): ?>
                                    <td><span class="badge badge-pending"><?= htmlspecialchars(str_replace('_', ' ', strtoupper($row[$colJenis]))) ?></span></td>
                                <?php endif; ?>
                                <?php if ($colJudul): ?>
                                    <td><strong><?= htmlspecialchars($row[$colJudul]) ?></strong></td>
                                <?php endif; ?>
                                <?php if ($colDesk): ?>
                                    <td><?= nl2br(htmlspecialchars($row[$colDesk])) ?></td>
                                <?php endif; ?>
                                <?php if ($colTgl): ?>
                                    <td style="white-space: nowrap;"><?= htmlspecialchars($row[$colTgl]) ?></td>
                                <?php endif; ?>
                                <?php if ($colStatus): ?>
                                    <td>
                                        <?php
                                        $badge = $row[$colStatus] === 'verified' ? 'badge-verified' : ($row[$colStatus] === 'rejected' ? 'badge-rejected' : 'badge-pending');
                                        ?>
                                        <span class="badge <?= $badge ?>"><?= strtoupper(htmlspecialchars($row[$colStatus])) ?></span>
                                    </td>
                                <?php endif; ?>

                                <!-- TOMBOL EDIT & HAPUS HANYA UNTUK ADMIN -->
                                <?php if ($isAdmin): ?>
                                    <td style="white-space: nowrap;">
                                        <a href="kontribusi.php?edit=<?= $row[$pkKontribusi] ?>#form-kontribusi" class="btn btn-primary btn-sm">Edit</a>
                                        <a href="proses_kontribusi.php?aksi=delete&id=<?= $row[$pkKontribusi] ?>" class="btn btn-danger btn-sm"
                                           onclick="return confirm('Hapus catatan kontribusi alumni ini?')">Hapus</a>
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