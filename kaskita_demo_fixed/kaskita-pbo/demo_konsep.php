<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/classes/Bendahara.php';

$currentPage = 'demo';
$pageTitle = 'Demo Konsep PBO';

function tampilkanInfo(Pengguna $pengguna): string
{
    return $pengguna->ringkasanPeran();
}

$bendahara = new Bendahara('BDH-01', 'Bendahara Kelas 3A');
$mahasiswa = new Mahasiswa('2530521009', 'Raihannisa Fadhilah', '3A', $pdo);
$daftarPengguna = [$bendahara, $mahasiswa];

$logSebelumUnset = count(Pengguna::$logObjek);
$sementara = new Bendahara('BDH-99', 'Objek Sementara');
unset($sementara);
$logDestruktor = array_slice(Pengguna::$logObjek, $logSebelumUnset);

$hasilLunas = $pembayaranModel->hitungRingkasan('lunas');
$hasilBelumLunas = $pembayaranModel->hitungRingkasan('belum_lunas');
$hasilRingkasan = $pembayaranModel->hitungRingkasan();

$errorStatus = '';
try {
    $pembayaranModel->hitungRingkasan('salah');
} catch (InvalidArgumentException $ex) {
    $errorStatus = $ex->getMessage();
}

$errorTipe = '';
try {
    $pembayaranModel->hitungRingkasan(123);
} catch (InvalidArgumentException $ex) {
    $errorTipe = $ex->getMessage();
}

$errorNama = '';
try {
    $pembayaranModel->metodeTidakAda();
} catch (BadMethodCallException $ex) {
    $errorNama = $ex->getMessage();
}

$tagihanPertama = $tagihanModel->semua()[0] ?? null;
$evaluasi = null;
$errorEvaluasi = '';
if ($tagihanPertama !== null) {
    try {
        $evaluasi = $tagihanModel->evaluasiPembayaranDari(
            $pembayaranModel,
            (int) $tagihanPertama['id_tagihan'],
            25000.0
        );
    } catch (Throwable $ex) {
        $errorEvaluasi = $ex->getMessage();
    }
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-intro">
    <div>
        <p class="eyebrow">BUKTI KONSEP PBO</p>
        <h2>Demo Konsep Pemrograman Berorientasi Objek</h2>
        <p class="muted">Halaman ini menunjukkan polimorfisme, destruktor, overloading __call, dan kolaborasi objek.</p>
    </div>
</section>

<article class="card">
    <div class="section-heading"><div><h2>1. Polimorfisme (Pengguna sebagai tipe induk)</h2><p class="muted">Fungsi tampilkanInfo() menerima tipe Pengguna, lalu perilakunya mengikuti kelas turunan.</p></div></div>
    <div class="table-wrap"><table>
        <thead><tr><th>Kelas Asli</th><th>Output tampilkanInfo()</th></tr></thead>
        <tbody>
        <?php foreach ($daftarPengguna as $pengguna): ?>
            <tr>
                <td><strong><?= e(get_class($pengguna)) ?></strong></td>
                <td><?= e(tampilkanInfo($pengguna)) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</article>

<article class="card">
    <div class="section-heading"><div><h2>2. Destruktor (__destruct)</h2><p class="muted">Objek sementara dibuat lalu di-unset. Log berikut dicatat oleh __destruct().</p></div></div>
    <div class="table-wrap"><table>
        <tbody>
        <?php foreach ($logDestruktor as $baris): ?>
            <tr><td><?= e($baris) ?></td></tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <p class="muted">Log koneksi database: <?= e(Database::$logSiklus[0] ?? '-') ?></p>
</article>

<article class="card">
    <div class="section-heading"><div><h2>3. Overloading dengan __call()</h2><p class="muted">Method hitungRingkasan() tidak didefinisikan langsung, ditangani oleh __call() di kelas Pembayaran.</p></div></div>
    <div class="table-wrap"><table>
        <thead><tr><th>Pemanggilan</th><th>Hasil</th></tr></thead>
        <tbody>
            <tr><td>hitungRingkasan('lunas')</td><td><?= e((string) $hasilLunas) ?> transaksi lunas</td></tr>
            <tr><td>hitungRingkasan('belum_lunas')</td><td><?= e((string) $hasilBelumLunas) ?> transaksi belum lunas</td></tr>
            <tr><td>hitungRingkasan()</td><td>Total kas <?= e(rupiah($hasilRingkasan['total_kas'])) ?> dari <?= (int) $hasilRingkasan['total_transaksi'] ?> transaksi</td></tr>
            <tr><td>hitungRingkasan('salah')</td><td><?= e($errorStatus) ?></td></tr>
            <tr><td>hitungRingkasan(123)</td><td><?= e($errorTipe) ?></td></tr>
            <tr><td>metodeTidakAda()</td><td><?= e($errorNama) ?></td></tr>
        </tbody>
    </table></div>
</article>

<article class="card">
    <div class="section-heading"><div><h2>4. Kolaborasi Objek</h2><p class="muted">TagihanKas menerima objek Pembayaran untuk menghitung sisa tagihan.</p></div></div>
    <?php if ($evaluasi !== null): ?>
        <div class="table-wrap"><table>
            <tbody>
                <tr><td>Tagihan</td><td><?= e((string) $tagihanPertama['judul_tagihan']) ?></td></tr>
                <tr><td>Nominal tagihan</td><td><?= e(rupiah($evaluasi['nominal_tagihan'])) ?></td></tr>
                <tr><td>Total terbayar (simulasi)</td><td><?= e(rupiah($evaluasi['total_terbayar'])) ?></td></tr>
                <tr><td>Sisa tagihan</td><td><?= e(rupiah($evaluasi['sisa_tagihan'])) ?></td></tr>
                <tr><td>Status otomatis</td><td><?= e($evaluasi['status_otomatis']) ?></td></tr>
            </tbody>
        </table></div>
    <?php else: ?>
        <p class="muted"><?= e($errorEvaluasi !== '' ? $errorEvaluasi : 'Belum ada tagihan di database.') ?></p>
    <?php endif; ?>
</article>

<?php require __DIR__ . '/includes/footer.php'; ?>
