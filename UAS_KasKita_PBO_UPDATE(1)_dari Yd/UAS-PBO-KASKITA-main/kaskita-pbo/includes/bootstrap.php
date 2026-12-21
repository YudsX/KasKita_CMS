<?php
declare(strict_types=1);

// File ini menjadi pusat persiapan aplikasi: session, class, koneksi,
// token keamanan, pemrosesan form, dan data yang dibutuhkan setiap halaman.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../classes/Bendahara.php';
require_once __DIR__ . '/../classes/Mahasiswa.php';
require_once __DIR__ . '/../classes/TagihanKas.php';
require_once __DIR__ . '/../classes/Pembayaran.php';

/** Mengamankan teks sebelum ditampilkan ke HTML agar karakter khusus tidak dibaca sebagai kode. */
function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Mengubah angka menjadi format mata uang Rupiah. */
function rupiah(float|int|string|null $angka): string
{
    return 'Rp ' . number_format((float) ($angka ?? 0), 0, ',', '.');
}

/** Mengarahkan pengguna ke halaman yang sesuai setelah form diproses. */
function redirectTo(string $path): void
{
    header('Location: ' . $path);
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    // Token acak dipakai untuk memastikan form berasal dari sesi pengguna yang sedang aktif.
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesanSukses = (string) ($_SESSION['flash_success'] ?? '');
$pesanError = (string) ($_SESSION['flash_error'] ?? '');
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$bendaharaAktif = new Bendahara('BND-01', 'Bendahara Kelompok 6', 'Bendahara Kelas 3A');
$database = null;
$pdo = null;
$mahasiswaModel = null;
$tagihanModel = null;
$pembayaranModel = null;

$daftarMahasiswa = [];
$daftarTagihan = [];
$daftarPembayaran = [];
$statistik = [
    'total_kas' => 0,
    'total_transaksi' => 0,
    'jumlah_lunas' => 0,
    'jumlah_belum_lunas' => 0,
];

// Membuat objek koneksi dan objek model. Setiap model menangani data sesuai tanggung jawabnya.
try {
    $database = new Database();
    $pdo = $database->getKoneksi();

    $mahasiswaModel = new Mahasiswa('000000', 'Master Mahasiswa', '3A', $pdo);
    $tagihanModel = new TagihanKas($pdo);
    $pembayaranModel = new Pembayaran($pdo, $tagihanModel);
} catch (PDOException $exception) {
    $pesanError = 'Koneksi database gagal. Pastikan Apache dan MySQL aktif serta database db_kaskita_pbo sudah dibuat.';
}

// Semua operasi perubahan data diproses melalui POST dan diperiksa token CSRF-nya.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && $pembayaranModel !== null) {
    $aksi = (string) ($_POST['aksi'] ?? '');
    $idBayarUntukRedirect = (int) ($_POST['id_bayar'] ?? 0);

    try {
        $token = (string) ($_POST['csrf_token'] ?? '');
        if (!hash_equals($_SESSION['csrf_token'], $token)) {
            throw new RuntimeException('Token keamanan tidak valid. Muat ulang halaman lalu coba kembali.');
        }

        // Setiap nilai form diteruskan ke method model, bukan menjalankan query SQL di halaman.
        switch ($aksi) {
            case 'tambah_mahasiswa':
                $mahasiswaModel->tambah(
                    (string) ($_POST['nim'] ?? ''),
                    (string) ($_POST['nama'] ?? ''),
                    (string) ($_POST['kelas'] ?? '')
                );
                $_SESSION['flash_success'] = 'Data mahasiswa berhasil ditambahkan.';
                $tujuan = '../pages/mahasiswa.php';
                break;

            case 'tambah_tagihan':
                $tagihanModel->tambah(
                    (string) ($_POST['judul_tagihan'] ?? ''),
                    (float) ($_POST['nominal'] ?? 0),
                    (string) ($_POST['jatuh_tempo'] ?? '')
                );
                $_SESSION['flash_success'] = 'Jenis tagihan kas berhasil ditambahkan.';
                $tujuan = '../pages/tagihan.php';
                break;

            case 'tambah':
                $hasil = $pembayaranModel->tambah(
                    (int) ($_POST['id_mahasiswa'] ?? 0),
                    (int) ($_POST['id_tagihan'] ?? 0),
                    (string) ($_POST['tanggal_bayar'] ?? ''),
                    (float) ($_POST['jumlah_bayar'] ?? 0),
                    (string) ($_POST['keterangan'] ?? '')
                );
                $labelStatus = $hasil['status_otomatis'] === 'lunas' ? 'LUNAS' : 'BELUM LUNAS';
                $_SESSION['flash_success'] = 'Pembayaran berhasil dicatat. Status otomatis: ' . $labelStatus . '.';
                $tujuan = '../pages/riwayat.php';
                break;

            case 'ubah':
                $hasil = $pembayaranModel->ubah(
                    $idBayarUntukRedirect,
                    (int) ($_POST['id_mahasiswa'] ?? 0),
                    (int) ($_POST['id_tagihan'] ?? 0),
                    (string) ($_POST['tanggal_bayar'] ?? ''),
                    (float) ($_POST['jumlah_bayar'] ?? 0),
                    (string) ($_POST['keterangan'] ?? '')
                );
                $labelStatus = $hasil['status_otomatis'] === 'lunas' ? 'LUNAS' : 'BELUM LUNAS';
                $_SESSION['flash_success'] = 'Perubahan pembayaran berhasil disimpan. Status otomatis: ' . $labelStatus . '.';
                $tujuan = '../pages/riwayat.php';
                break;

            case 'hapus':
                $pembayaranModel->hapus($idBayarUntukRedirect);
                $_SESSION['flash_success'] = 'Data pembayaran berhasil dihapus.';
                $tujuan = '../pages/riwayat.php';
                break;

            default:
                throw new InvalidArgumentException('Jenis tindakan tidak dikenal.');
        }
    } catch (InvalidArgumentException | RuntimeException $exception) {
        $_SESSION['flash_error'] = $exception->getMessage();
        $tujuan = match ($aksi) {
            'tambah_mahasiswa' => '../pages/mahasiswa.php',
            'tambah_tagihan' => '../pages/tagihan.php',
            'ubah' => '../pages/pembayaran.php?edit=' . $idBayarUntukRedirect,
            'tambah' => '../pages/pembayaran.php',
            default => '../pages/riwayat.php',
        };
    } catch (PDOException $exception) {
        $_SESSION['flash_error'] = 'Data tidak dapat diproses. Periksa kembali data yang dipilih dan hubungan antar tabel.';
        $tujuan = '../index.php';
    } catch (Throwable $exception) {
        $_SESSION['flash_error'] = 'Terjadi kesalahan sistem. Silakan periksa kembali data dan konfigurasi aplikasi.';
        $tujuan = '../index.php';
    }

    // Perubahan halaman setelah POST mencegah form terkirim ulang ketika browser di-refresh.
    redirectTo($tujuan);
}

// Mengambil data untuk tampilan. Query tetap berada di dalam class model.
if ($mahasiswaModel !== null && $tagihanModel !== null && $pembayaranModel !== null) {
    try {
        $daftarMahasiswa = $mahasiswaModel->semua();
        $daftarTagihan = $tagihanModel->semua();
        $daftarPembayaran = $pembayaranModel->semua(
            trim((string) ($_GET['q'] ?? '')),
            trim((string) ($_GET['status'] ?? ''))
        );
        // Pemanggilan ini sengaja melewati __call() yang ada di class Pembayaran.
        $statistik = $pembayaranModel->hitungRingkasan();
    } catch (Throwable $exception) {
        if ($pesanError === '') {
            $pesanError = 'Data dari database belum dapat dimuat. Periksa struktur tabel database.';
        }
    }
}
