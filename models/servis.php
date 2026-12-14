<?php
require_once 'Transaksi.php';

/**
 * 1. INHERITANCE (Pewarisan)
 * Class 'Servis' mewarisi seluruh properti ($conn) dan method (getBiayaAdmin)
 * dari parent class 'Transaksi' menggunakan kata kunci 'extends'.
 */
class Servis extends Transaksi
{

    /**
     * 2. ENCAPSULATION (Enkapsulasi - Access Modifier 'private')
     * Method 'buatNomorTiket()' disembunyikan (private) karena hanya boleh
     * dipanggil di dalam class Servis sendiri saat transaksi baru dibuat,
     * sehingga format kode tiket (SRV-YYYYMM-XXX) tidak bisa dimanipulasi dari luar.
     */
    private function buatNomorTiket()
    {
        $ym = date('Ym');
        $query = mysqli_query($this->conn, "SELECT COUNT(*) AS total FROM servis");
        $row = mysqli_fetch_assoc($query);
        $urut = str_pad($row['total'] + 1, 3, '0', STR_PAD_LEFT);
        return "SRV-{$ym}-{$urut}";
    }

    /**
     * 3. POLYMORPHISM (Polimorfisme - Method Overriding)
     * Mengimplementasikan ulang (override) abstract method 'hitungTotal()' milik class Transaksi
     * dengan rumus spesifik servis (Biaya Jasa + Harga Sparepart + Biaya Admin).
     */
    public function hitungTotal($biayaJasa, $hargaPart = 0)
    {
        return $biayaJasa + $hargaPart + $this->getBiayaAdmin();
    }

    /**
     * 4. ABSTRACTION & POLYMORPHISM (Realisasi Kontrak Abstract Method)
     * Mengimplementasikan kontrak abstract method 'simpan($data)' dari Transaksi.
     * Menangani alur transaksi multi-tabel (pelanggan, servis, detail_servis, sparepart, pembayaran)
     * dalam satu pintu method public agar file pemanggil tetap ringkas.
     */
    public function simpan($data)
    {
        $nomorServis = $this->buatNomorTiket();
        $idPelanggan = $data['id_pelanggan'] ?? '';

        if (empty($idPelanggan)) {
            $nama = mysqli_real_escape_string($this->conn, $data['nama_pelanggan']);
            $hp   = mysqli_real_escape_string($this->conn, $data['no_hp']);
            mysqli_query($this->conn, "INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES ('$nama', '$hp')");
            $idPelanggan = mysqli_insert_id($this->conn);
        }

        $hargaPart = 0;
        $idPart = $data['id_sparepart'] ?? '';
        if (!empty($idPart)) {
            $idPartInt = (int)$idPart;
            $qPart = mysqli_query($this->conn, "SELECT harga FROM sparepart WHERE id_sparepart = $idPartInt");
            $dPart = mysqli_fetch_assoc($qPart);
            $hargaPart = $dPart ? (float)$dPart['harga'] : 0;
        }

        $totalInput = (float)$data['total_biaya'];
        $biayaJasa  = max(0, $totalInput - $hargaPart);

        $idTeknisi = !empty($data['id_teknisi']) ? (int)$data['id_teknisi'] : "NULL";
        $jenis     = mysqli_real_escape_string($this->conn, $data['jenis_perangkat']);
        $merek     = mysqli_real_escape_string($this->conn, $data['merek']);
        $keluhan   = mysqli_real_escape_string($this->conn, $data['keluhan']);
        $tindakan  = mysqli_real_escape_string($this->conn, $data['tindakan'] ?? '');
        $status    = mysqli_real_escape_string($this->conn, $data['status'] ?? 'Menunggu');

        $sql = "INSERT INTO servis (nomor_servis, id_pelanggan, id_teknisi, jenis_perangkat, merek, keluhan, tindakan, status, biaya_jasa) 
                VALUES ('$nomorServis', '$idPelanggan', $idTeknisi, '$jenis', '$merek', '$keluhan', '$tindakan', '$status', '$biayaJasa')";

        if (mysqli_query($this->conn, $sql)) {
            $idServis = mysqli_insert_id($this->conn);

            if (!empty($idPart)) {
                $idPartInt = (int)$idPart;
                mysqli_query($this->conn, "INSERT INTO detail_servis (id_servis, id_sparepart, jumlah, harga_satuan) VALUES ($idServis, $idPartInt, 1, '$hargaPart')");
                mysqli_query($this->conn, "UPDATE sparepart SET stok = GREATEST(0, stok - 1) WHERE id_sparepart = $idPartInt");
            }

            if (($data['pembayaran'] ?? '') === 'Lunas') {
                mysqli_query($this->conn, "INSERT INTO pembayaran (id_servis, jumlah_bayar, metode) VALUES ($idServis, '$totalInput', 'Tunai')");
            }
            return true;
        }
        return false;
    }
}
