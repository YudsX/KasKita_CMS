<?php
// Halaman dashboard hanya menampilkan ringkasan, bukan menampung semua form aplikasi.
require_once __DIR__ . '/includes/bootstrap.php';
$currentPage = 'dashboard';
$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';

$pembayaranTerbaru = array_slice($daftarPembayaran, 0, 5);
?>
<section class="welcome-row">
    <div>
        <p class="eyebrow">RINGKASAN SISTEM</p>
        <h2>Selamat datang, Bendahara!</h2>
        <p class="muted">Pantau data kas, tagihan, dan pembayaran mahasiswa dari satu tempat.</p>
    </div>
    <a class="btn btn-primary" href="pages/pembayaran.php">＋ Catat Pembayaran</a>
</section>

<section class="stats-grid">
    <article class="stat-card stat-blue">
        <div class="stat-icon">Rp</div>
        <div class="stat-label">Total Kas Masuk</div>
        <div class="stat-value"><?= e(rupiah($statistik['total_kas'])) ?></div>
        <div class="stat-sub">Dari <?= (int) $statistik['total_transaksi'] ?> transaksi</div>
    </article>
    <article class="stat-card stat-green">
        <div class="stat-icon">✓</div>
        <div class="stat-label">Transaksi Lunas</div>
        <div class="stat-value"><?= (int) $statistik['jumlah_lunas'] ?></div>
        <div class="stat-sub">Status pembayaran lunas</div>
    </article>
    <article class="stat-card stat-amber">
        <div class="stat-icon">◷</div>
        <div class="stat-label">Belum Lunas</div>
        <div class="stat-value"><?= (int) $statistik['jumlah_belum_lunas'] ?></div>
        <div class="stat-sub">Masih memiliki sisa tagihan</div>
    </article>
    <article class="stat-card stat-purple">
        <div class="stat-icon">♙</div>
        <div class="stat-label">Mahasiswa Terdaftar</div>
        <div class="stat-value"><?= count($daftarMahasiswa) ?></div>
        <div class="stat-sub">Data mahasiswa di sistem</div>
    </article>
</section>

<section class="content-grid dashboard-grid">
    <article class="card">
        <div class="section-heading">
            <div><h2>Aktivitas Pembayaran Terbaru</h2><p class="muted">Lima transaksi yang terakhir dicatat.</p></div>
            <a class="text-link" href="pages/riwayat.php">Lihat semua</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Mahasiswa</th><th>Tagihan</th><th>Jumlah</th><th>Status</th></tr></thead>
                <tbody>
                <?php if ($pembayaranTerbaru === []): ?>
                    <tr><td colspan="4" class="empty-state">Belum ada pembayaran yang dicatat.</td></tr>
                <?php else: foreach ($pembayaranTerbaru as $row): ?>
                    <tr>
                        <td><strong><?= e($row['nama_mahasiswa']) ?></strong><small class="table-sub">NIM <?= e($row['nim']) ?></small></td>
                        <td><?= e($row['judul_tagihan']) ?></td>
                        <td class="amount"><?= e(rupiah($row['jumlah_bayar'])) ?></td>
                        <td><span class="badge <?= $row['status'] === 'lunas' ? 'badge-lunas' : 'badge-belum' ?>"><?= $row['status'] === 'lunas' ? 'Lunas' : 'Belum lunas' ?></span></td>
                    </tr>
                <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </article>

    <article class="card quick-card">
        <div class="section-heading"><div><h2>Akses Cepat</h2><p class="muted">Menu yang sering digunakan.</p></div></div>
        <a class="quick-link" href="pages/mahasiswa.php"><span class="quick-icon">♙</span><span><strong>Data Mahasiswa</strong><small>Tambah dan lihat mahasiswa</small></span><b>›</b></a>
        <a class="quick-link" href="pages/tagihan.php"><span class="quick-icon">▤</span><span><strong>Tagihan Kas</strong><small>Atur jenis dan nominal tagihan</small></span><b>›</b></a>
        <a class="quick-link" href="pages/pembayaran.php"><span class="quick-icon">＋</span><span><strong>Input Pembayaran</strong><small>Catat pembayaran mahasiswa</small></span><b>›</b></a>
        <a class="quick-link" href="pages/laporan.php"><span class="quick-icon">▥</span><span><strong>Laporan</strong><small>Lihat ringkasan transaksi</small></span><b>›</b></a>
    </article>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>