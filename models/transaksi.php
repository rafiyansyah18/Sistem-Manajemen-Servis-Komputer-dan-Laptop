<?php
/**
 * 1. ABSTRACTION (Abstraksi - Abstract Class)
 * Kata kunci 'abstract' menjadikan 'Transaksi' sebagai kelas kerangka (blueprint)
 * yang tidak bisa diinstansiasi langsung menjadi objek (new Transaksi),
 * melainkan wajib diwarisi oleh kelas turunannya (seperti class Servis).
 */
abstract class Transaksi {

/**
     * 2. ENCAPSULATION (Enkapsulasi - Access Modifier 'protected' & 'private')
     * - 'protected $conn': Hanya bisa diakses oleh class Transaksi dan class turunannya (Servis).
     * - 'private $biayaAdmin': Dikunci ketat hanya di dalam class Transaksi agar nilai Rp 5.000
     *   tidak bisa diubah sembarangan dari luar class maupun dari class turunan.
     */
    protected $conn;
    private $biayaAdmin = 5000;

    /**
     * 3. CONSTRUCTOR (__construct)
     * Method khusus yang otomatis dijalankan saat objek turunan dibuat (new Servis($conn))
     * untuk menyuntikkan (dependency injection) koneksi database ke properti $this->conn.
     */
    public function __construct($koneksi) {
        $this->conn = $koneksi;
    }

    /**
     * 4. ENCAPSULATION (Getter Method)
     * Memberikan akses baca yang aman bagi class turunan terhadap properti 'private $biayaAdmin'
     * tanpa mengizinkan perubahan nilainya.
     */
    protected function getBiayaAdmin() {
        return $this->biayaAdmin;
    }

    /**
     * 5. ABSTRACTION & POLYMORPHISM (Abstract Methods)
     * Kontrak wajib tanpa isi kode: setiap class yang mewarisi 'Transaksi'
     * dipaksa untuk mengimplementasikan ulang (override) kedua method ini
     * sesuai aturan bisnis masing-masing.
     */
    abstract public function hitungTotal($biayaJasa, $hargaPart = 0);
    abstract public function simpan($data);
}
?>