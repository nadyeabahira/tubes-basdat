<?php
require_once 'config/koneksi.php';

/** @var PDO $pdo */
$isAdmin = ($_SESSION['user_aktif']['peran'] === 'ADMIN');

// Ambil semua nama tabel yang benar-benar ada di database saat ini
$semuaTabel = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

$tblTanya = null;
foreach ($semuaTabel as $t) {
    if (preg_match('/(tanya|pertanyaan|soal)/i', $t)) {
        $tblTanya = $t;
        break;
    }
}

if (!$tblTanya) {
    die("Tabel pertanyaan tidak ditemukan di database. Daftar tabel yang ada di database Anda: <b>" . implode(', ', $semuaTabel) . "</b>");
}

// Ambil daftar kolom asli dari tabel pertanyaan secara otomatis
$colsTanya = $pdo->query("DESCRIBE `$tblTanya`")->fetchAll(PDO::FETCH_COLUMN);
$pkTanya   = $colsTanya[0];
$colSoal   = $colsTanya[1];
$colTipe   = null;

foreach ($colsTanya as $col) {
    if (preg_match('/(pertanyaan|soal|teks|isi|nama)/i', $col) && $col !== $pkTanya) {
        $colSoal = $col;
    }
    if (preg_match('/(tipe|jenis|kategori|format)/i', $col)) {
        $colTipe = $col;
    }
}

// Ambil daftar pertanyaan kuesioner
$daftarSoal = $pdo->query("SELECT * FROM `$tblTanya` ORDER BY `$pkTanya` ASC")->fetchAll();

// Mode Edit Soal (Only Admin)
$editSoal = null;
if ($isAdmin && isset($_GET['edit'])) {
    $stmtEdit = $pdo->prepare("SELECT * FROM `$tblTanya` WHERE `$pkTanya` = ?");
    $stmtEdit->execute([(int) $_GET['edit']]);
    $editSoal = $stmtEdit->fetch();
}

// Ambil daftar alumni untuk pengisian kuesioner
$listAlumni = $pdo->query("SELECT id_alumni, id_user, nim, nama_lengkap, tahun_lulus FROM alumni ORDER BY nama_lengkap ASC")->fetchAll();

// Cari apakah user yang sedang login adalah alumni terdaftar
$alumniLogin = null;
foreach ($listAlumni as $al) {
    if ($al['id_user'] == $_SESSION['user_aktif']['id_user']) {
        $alumniLogin = $al;
        break;
    }
}

// Cek kolom pengisian_tracer_study untuk tampilan rekap
$colsPts = $pdo->query("DESCRIBE `pengisian_tracer_study`")->fetchAll(PDO::FETCH_COLUMN);
$pkPts   = $colsPts[0];

// Ambil riwayat pengisian tracer study untuk rekap
$riwayatPengisian = $pdo->query("
    SELECT pts.*, al.nim, al.nama_lengkap, al.tahun_lulus
    FROM pengisian_tracer_study pts
    JOIN alumni al ON pts.id_alumni = al.id_alumni
    ORDER BY pts.`$pkPts` DESC
")->fetchAll();

require_once 'includes/header.php';
?>

<main class="container">
    <section class="hero-banner">
        <div>
            <h1>Kuesioner <span>Tracer Study</span></h1>
            <p>Instrumen evaluasi kompetensi lulusan, masa tunggu kerja, dan keselarasan kurikulum FPMIPA UPI</p>
        </div>
        <?php if ($isAdmin): ?>
            <a href="#form-soal" class="btn btn-primary">+ Tambah Pertanyaan</a>
        <?php else: ?>
            <a href="#form-isi-survei" class="btn btn-primary">✍️ Isi Kuesioner Sekarang</a>
        <?php endif; ?>
    </section>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <span><?= $_SESSION['flash']['msg'] ?></span>
            <button onclick="this.parentElement.remove()" style="background:none;border:none;font-weight:bold;cursor:pointer;">&times;</button>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <!-- BAGIAN 1: KELOLA BANK PERTANYAAN (ONLY ADMIN) -->
    <?php if ($isAdmin): ?>
        <section class="card" id="form-soal">
            <div class="card-header">
                <h3><?= $editSoal ? '✏️ Edit Butir Pertanyaan' : '🛠️ Kelola Pertanyaan Kuesioner (Admin Prodi)' ?></h3>
                <?php if ($editSoal): ?>
                    <a href="kuesioner.php" class="btn btn-dark btn-sm">Batal Edit</a>
                <?php endif; ?>
            </div>

            <form action="proses_kuesioner.php" method="POST">
                <input type="hidden" name="aksi" value="<?= $editSoal ? 'update_soal' : 'create_soal' ?>">
                <?php if ($editSoal): ?>
                    <input type="hidden" name="id_soal" value="<?= $editSoal[$pkTanya] ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <div class="form-group full">
                        <label for="teks_pertanyaan">Teks Pertanyaan Kuesioner *</label>
                        <input type="text" id="teks_pertanyaan" name="teks_pertanyaan" class="form-control" required
                               placeholder="Contoh: Berapa bulan masa tunggu Anda mendapatkan pekerjaan pertama setelah lulus?"
                               value="<?= htmlspecialchars($editSoal[$colSoal] ?? '') ?>">
                    </div>

                    <?php if ($colTipe): ?>
                        <div class="form-group">
                            <label for="tipe_jawaban">Format / Kategori Jawaban</label>
                            <select id="tipe_jawaban" name="tipe_jawaban" class="form-control">
                                <?php $tp = $editSoal[$colTipe] ?? 'teks'; ?>
                                <option value="teks"  <?= $tp === 'teks'  ? 'selected' : '' ?>>Teks Singkat / Isian</option>
                                <option value="angka" <?= $tp === 'angka' ? 'selected' : '' ?>>Angka / Durasi</option>
                                <option value="skala" <?= $tp === 'skala' ? 'selected' : '' ?>>Skala Penilaian (1-5)</option>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>

                <div style="margin-top: 16px;">
                    <button type="submit" class="btn btn-green">
                        <?= $editSoal ? '💾 Simpan Perubahan Soal' : '➕ Tambahkan ke Kuesioner' ?>
                    </button>
                </div>
            </form>

            <!-- Daftar Pertanyaan Aktif (Edit & Hapus Only Admin) -->
            <div class="table-responsive" style="margin-top: 24px;">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Daftar Pertanyaan Kuesioner</th>
                            <?php if ($colTipe): ?><th>Tipe</th><?php endif; ?>
                            <th style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftarSoal)): ?>
                            <tr><td colspan="4" style="text-align:center;">Belum ada pertanyaan kuesioner. Silakan tambahkan di atas.</td></tr>
                        <?php else: ?>
                            <?php foreach ($daftarSoal as $idx => $s): ?>
                                <tr>
                                    <td><strong><?= $idx + 1 ?></strong></td>
                                    <td><?= htmlspecialchars($s[$colSoal]) ?></td>
                                    <?php if ($colTipe): ?>
                                        <td><span class="badge badge-pending"><?= htmlspecialchars($s[$colTipe]) ?></span></td>
                                    <?php endif; ?>
                                    <td style="white-space: nowrap;">
                                        <a href="kuesioner.php?edit=<?= $s[$pkTanya] ?>#form-soal" class="btn btn-primary btn-sm">Edit</a>
                                        <a href="proses_kuesioner.php?aksi=delete_soal&id=<?= $s[$pkTanya] ?>" class="btn btn-danger btn-sm"
                                           onclick="return confirm('Hapus pertanyaan ini dari kuesioner?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    <?php endif; ?>

    <!-- BAGIAN 2: FORM PENGISIAN KUESIONER OLEH ALUMNI -->
    <section class="card" id="form-isi-survei" style="border-left: 6px solid #146c43;">
        <div class="card-header">
            <h3>📝 Formulir Pengisian Tracer Study Alumni</h3>
        </div>

        <?php if (empty($daftarSoal)): ?>
            <p style="color:#666;">Belum ada pertanyaan kuesioner yang tersedia saat ini.</p>
        <?php else: ?>
            <form action="proses_kuesioner.php" method="POST">
                <input type="hidden" name="aksi" value="submit_survei">

                <div class="form-grid" style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px dashed #ccc;">
                    <div class="form-group">
                        <label for="id_alumni">Identitas Alumni Pengisi *</label>
                        <?php if ($alumniLogin && !$isAdmin): ?>
                            <input type="hidden" name="id_alumni" value="<?= $alumniLogin['id_alumni'] ?>">
                            <input type="text" class="form-control" readonly style="background:#f0f4f1; font-weight:600;"
                                   value="<?= htmlspecialchars($alumniLogin['nim'] . ' - ' . $alumniLogin['nama_lengkap']) ?>">
                        <?php else: ?>
                            <select id="id_alumni" name="id_alumni" class="form-control" required>
                                <option value="">-- Pilih Nama Alumni --</option>
                                <?php foreach ($listAlumni as $al): ?>
                                    <option value="<?= $al['id_alumni'] ?>">
                                        <?= htmlspecialchars($al['nim'] . ' - ' . $al['nama_lengkap'] . ' (Lulus ' . $al['tahun_lulus'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label for="tahun_survei">Periode Tahun Survei *</label>
                        <input type="number" id="tahun_survei" name="tahun_survei" class="form-control" required
                               value="<?= date('Y') ?>" min="2020" max="2030">
                    </div>
                </div>

                <!-- LOOP SELURUH PERTANYAAN -->
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <?php foreach ($daftarSoal as $idx => $soal): ?>
                        <div class="form-group" style="background: #f9fbf9; padding: 14px; border-radius: 8px; border: 1px solid #e1e8e3;">
                            <label style="color: #0b3d26; margin-bottom: 8px;">
                                <?= ($idx + 1) . '. ' . htmlspecialchars($soal[$colSoal]) ?> *
                            </label>
                            <input type="text" name="jawaban[<?= $soal[$pkTanya] ?>]" class="form-control" required
                                   placeholder="Tuliskan jawaban Anda di sini...">
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top: 20px;">
                    <button type="submit" class="btn btn-green">📤 Kirim Jawaban Tracer Study</button>
                </div>
            </form>
        <?php endif; ?>
    </section>

    <!-- BAGIAN 3: REKAP ALUMNI YANG SUDAH MENGISI KUESIONER -->
    <section class="card">
        <div class="card-header">
            <h3>📊 Riwayat Partisipasi Kuesioner Alumni</h3>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Pengisian</th>
                        <th>NIM</th>
                        <th>Nama Alumni</th>
                        <th>Tahun Lulus</th>
                        <th>Waktu / Periode</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayatPengisian)): ?>
                        <tr><td colspan="6" style="text-align:center; padding: 20px;">Belum ada alumni yang mengisi kuesioner.</td></tr>
                    <?php else: ?>
                        <?php foreach ($riwayatPengisian as $rp): ?>
                            <tr>
                                <td><strong>#<?= $rp[$pkPts] ?></strong></td>
                                <td><?= htmlspecialchars($rp['nim']) ?></td>
                                <td><?= htmlspecialchars($rp['nama_lengkap']) ?></td>
                                <td><?= htmlspecialchars($rp['tahun_lulus']) ?></td>
                                <td><?= htmlspecialchars($rp['tahun_survei'] ?? $rp['tanggal_isi'] ?? $rp['tgl_isi'] ?? date('Y')) ?></td>
                                <td><span class="badge badge-verified"><?= htmlspecialchars($rp['status_pengisian'] ?? 'Terekam') ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require_once 'includes/footer.php'; ?>