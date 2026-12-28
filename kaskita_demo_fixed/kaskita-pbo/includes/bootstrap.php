<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Pengguna.php';
require_once __DIR__ . '/../classes/Mahasiswa.php';
require_once __DIR__ . '/../classes/TagihanKas.php';
require_once __DIR__ . '/../classes/Pembayaran.php';

function e($nilai): string
{
    return htmlspecialchars((string) ($nilai ?? ''), ENT_QUOTES, 'UTF-8');
}

function rupiah($angka): string
{
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

try {
    $database = new Database();
    $pdo = $database->getKoneksi();
} catch (PDOException $ex) {
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
        . '<title>Koneksi Gagal | KasKita</title></head><body style="font-family:sans-serif;padding:32px">'
        . '<h2>Koneksi database gagal</h2>'
        . '<p>' . e($ex->getMessage()) . '</p>'
        . '<p>Pastikan MySQL sudah berjalan, database <b>db_kaskita_pbo</b> sudah diimpor dari '
        . '<code>database/schema.sql</code>, dan username/password di <code>config/Database.php</code> sudah benar.</p>'
        . '</body></html>';
    exit;
}

$mahasiswaModel  = new Mahasiswa('000000', 'Model Mahasiswa', '3A', $pdo);
$tagihanModel    = new TagihanKas($pdo);
$pembayaranModel = new Pembayaran($pdo, $tagihanModel);

function postStr(string $kunci): string
{
    return trim((string) ($_POST[$kunci] ?? ''));
}

function postInt(string $kunci): int
{
    return (int) ($_POST[$kunci] ?? 0);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $halamanAsal = $_SERVER['REQUEST_URI'];
    $halamanTujuan = $halamanAsal;

    try {
        $tokenKirim = (string) ($_POST['csrf_token'] ?? '');
        if (!hash_equals($_SESSION['csrf_token'], $tokenKirim)) {
            throw new RuntimeException('Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
        }

        $aksi = (string) ($_POST['aksi'] ?? '');
        $pesan = 'Data berhasil disimpan.';

        switch ($aksi) {

            case 'tambah_mahasiswa':
                $mahasiswaModel->tambah(postStr('nim'), postStr('nama'), postStr('kelas'));
                $pesan = 'Mahasiswa berhasil ditambahkan.';
                $halamanTujuan = 'mahasiswa.php';
                break;

            case 'ubah_mahasiswa':
                $mahasiswaModel->ubah(postInt('id_mahasiswa'), postStr('nim'), postStr('nama'), postStr('kelas'));
                $pesan = 'Data mahasiswa berhasil diperbarui.';
                $halamanTujuan = 'mahasiswa.php';
                break;

            case 'hapus_mahasiswa':
                $mahasiswaModel->hapus(postInt('id_mahasiswa'));
                $pesan = 'Mahasiswa berhasil dihapus.';
                $halamanTujuan = 'mahasiswa.php';
                break;

            case 'tambah_tagihan':
                $tagihanModel->tambah(postStr('judul_tagihan'), (float) postStr('nominal'), postStr('jatuh_tempo'));
                $pesan = 'Tagihan berhasil ditambahkan.';
                $halamanTujuan = 'tagihan.php';
                break;

            case 'ubah_tagihan':
                $tagihanModel->ubah(
                    postInt('id_tagihan'),
                    postStr('judul_tagihan'),
                    (float) postStr('nominal'),
                    postStr('jatuh_tempo')
                );
                $pesan = 'Tagihan berhasil diperbarui.';
                $halamanTujuan = 'tagihan.php';
                break;

            case 'hapus_tagihan':
                $tagihanModel->hapus(postInt('id_tagihan'));
                $pesan = 'Tagihan berhasil dihapus.';
                $halamanTujuan = 'tagihan.php';
                break;

            case 'tambah':
                $pembayaranModel->tambah(
                    postInt('id_mahasiswa'),
                    postInt('id_tagihan'),
                    postStr('tanggal_bayar'),
                    (float) postStr('jumlah_bayar'),
                    postStr('keterangan')
                );
                $pesan = 'Pembayaran berhasil dicatat.';
                $halamanTujuan = 'riwayat.php';
                break;

            case 'ubah':
                $pembayaranModel->ubah(
                    postInt('id_bayar'),
                    postInt('id_mahasiswa'),
                    postInt('id_tagihan'),
                    postStr('tanggal_bayar'),
                    (float) postStr('jumlah_bayar'),
                    postStr('keterangan')
                );
                $pesan = 'Pembayaran berhasil diperbarui.';
                $halamanTujuan = 'riwayat.php';
                break;

            case 'hapus':
                $pembayaranModel->hapus(postInt('id_bayar'));
                $pesan = 'Transaksi berhasil dihapus.';
                $halamanTujuan = 'riwayat.php';
                break;

            default:
                throw new RuntimeException('Aksi tidak dikenali.');
        }

        $_SESSION['flash'] = ['type' => 'success', 'msg' => $pesan];
        header('Location: ' . $halamanTujuan);
        exit;
    } catch (Throwable $ex) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => $ex->getMessage()];
        header('Location: ' . $halamanAsal);
        exit;
    }
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$pesanError = '';

$keyword = trim((string) ($_GET['q'] ?? ''));
$filterStatus = trim((string) ($_GET['status'] ?? ''));

$daftarMahasiswa = $mahasiswaModel->semua();
$daftarTagihan   = $tagihanModel->semua();
$daftarPembayaran = $pembayaranModel->semua($keyword, $filterStatus);

$statistik = $pembayaranModel->ringkasanStatistik();
$statistik['jumlah_tagihan']          = count($daftarTagihan);
$statistik['jumlah_pembayaran_masuk'] = (int) $statistik['total_transaksi'];
