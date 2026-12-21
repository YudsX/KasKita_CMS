<?php
// Halaman ini khusus mengelola data mahasiswa: menambah dan melihat daftar mahasiswa.
require_once __DIR__ . '/../includes/bootstrap.php';
$currentPage = 'mahasiswa';
$pageTitle = 'Data Mahasiswa';
require __DIR__ . '/../includes/header.php';
?>
<section class="page-intro">
    <div><p class="eyebrow">DATA MASTER</p><h2>Kelola Mahasiswa</h2><p class="muted">Simpan identitas mahasiswa yang akan menggunakan layanan kas kelas.</p></div>
    <span class="count-pill"><?= count($daftarMahasiswa) ?> mahasiswa terdaftar</span>
</section>

<section class="content-grid form-list-grid">
    <article class="card form-card">
        <div class="section-heading"><div><h2>Tambah Mahasiswa</h2><p class="muted">Lengkapi informasi di bawah ini.</p></div></div>
        <form method="POST" action="mahasiswa.php" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="aksi" value="tambah_mahasiswa">
            <div class="form-group"><label for="nim">Nomor Induk Mahasiswa (NIM)</label><input class="form-control" type="text" id="nim" name="nim" maxlength="20" placeholder="Contoh: 2530521099" required></div>
            <div class="form-group"><label for="nama">Nama Lengkap</label><input class="form-control" type="text" id="nama" name="nama" maxlength="100" placeholder="Masukkan nama mahasiswa" required></div>
            <div class="form-group"><label for="kelas">Kelas</label><input class="form-control" type="text" id="kelas" name="kelas" maxlength="20" value="3A" required></div>
            <button type="submit" class="btn btn-primary btn-block">Simpan Mahasiswa</button>
        </form>
        <p class="helper-note">NIM harus berbeda untuk setiap mahasiswa.</p>
    </article>

    <article class="card">
        <div class="section-heading"><div><h2>Daftar Mahasiswa</h2><p class="muted">Data mahasiswa yang tersimpan di database.</p></div></div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No.</th><th>NIM</th><th>Nama Mahasiswa</th><th>Kelas</th></tr></thead>
                <tbody>
                <?php if ($daftarMahasiswa === []): ?>
                    <tr><td colspan="4" class="empty-state">Belum ada data mahasiswa.</td></tr>
                <?php else: foreach ($daftarMahasiswa as $index => $mhs): ?>
                    <tr><td><?= $index + 1 ?></td><td><?= e($mhs['nim']) ?></td><td><strong><?= e($mhs['nama']) ?></strong></td><td><span class="class-chip"><?= e($mhs['kelas']) ?></span></td></tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </article>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
