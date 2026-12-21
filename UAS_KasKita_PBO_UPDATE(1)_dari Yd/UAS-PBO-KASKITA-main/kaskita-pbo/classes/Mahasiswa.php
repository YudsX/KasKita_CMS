<?php
declare(strict_types=1);

require_once __DIR__ . '/Pengguna.php';

/**
 * Mahasiswa mewarisi identitas dasar dari Pengguna.
 * Class ini juga menyediakan operasi data mahasiswa melalui koneksi PDO.
 */
class Mahasiswa extends Pengguna
{
    // private: kelas dan koneksi hanya dikelola melalui method di dalam class.
    private string $kelas;
    private ?PDO $db;

    public function __construct(string $nim = '000000', string $nama = 'Mahasiswa', string $kelas = '3A', ?PDO $db = null)
    {
        parent::__construct($nim, $nama);
        $this->kelas = trim($kelas) !== '' ? trim($kelas) : '3A';
        $this->db = $db;
    }

    // Getter untuk membaca kelas mahasiswa.
    public function getKelas(): string
    {
        return $this->kelas;
    }

    // Override: ringkasan peran mahasiswa berbeda dengan ringkasan bendahara.
    public function ringkasanPeran(): string
    {
        return "Mahasiswa Kelas {$this->kelas}: {$this->identitasBaku()} — Membayar dan memantau status tagihan kas.";
    }

    // Operasi tambah dipusatkan di model agar halaman hanya bertugas menampilkan form.
    public function tambah(string $nim, string $nama, string $kelas): bool
    {
        if ($this->db === null) {
            throw new RuntimeException('Koneksi database belum diatur pada model Mahasiswa.');
        }

        $nim = trim($nim);
        $nama = trim($nama);
        $kelas = trim($kelas);

        if ($nim === '' || $nama === '' || $kelas === '') {
            throw new InvalidArgumentException('NIM, nama mahasiswa, dan kelas wajib diisi.');
        }

        $cek = $this->db->prepare("SELECT COUNT(*) FROM mahasiswa WHERE nim = :nim");
        $cek->execute([':nim' => $nim]);
        if ((int) $cek->fetchColumn() > 0) {
            throw new InvalidArgumentException("NIM '{$nim}' sudah terdaftar di sistem.");
        }

        $stmt = $this->db->prepare("INSERT INTO mahasiswa (nim, nama, kelas) VALUES (:nim, :nama, :kelas)");
        return $stmt->execute([
            ':nim'   => $nim,
            ':nama'  => $nama,
            ':kelas' => $kelas,
        ]);
    }

    // Mengambil seluruh mahasiswa untuk ditampilkan pada tabel dan pilihan pembayaran.
    public function semua(): array
    {
        if ($this->db === null) {
            return [];
        }
        $stmt = $this->db->query("SELECT id_mahasiswa, nim, nama, kelas FROM mahasiswa ORDER BY nama ASC");
        return $stmt->fetchAll();
    }

    // Mengambil satu mahasiswa berdasarkan ID, atau null jika tidak ditemukan.
    public function cariById(int $idMahasiswa): ?array
    {
        if ($this->db === null) {
            return null;
        }
        $stmt = $this->db->prepare("SELECT id_mahasiswa, nim, nama, kelas FROM mahasiswa WHERE id_mahasiswa = :id");
        $stmt->execute([':id' => $idMahasiswa]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
