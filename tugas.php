<?php

class Pegawai
{
    private string $nip;
    private string $nama;
    protected float $gajiPokok;

    public function __construct(string $nip, string $nama, float $gajiPokok)
    {
        $this->nip = $nip;
        $this->nama = $nama;
        $this->gajiPokok = $gajiPokok;
    }

    // Method final: tidak boleh di-override oleh class turunan
    final public function getNip(): string
    {
        return $this->nip;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    // Method biasa: dapat di-override untuk polymorphism
    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai
{
    private float $tunjanganTetap;

    public function __construct(string $nip, string $nama, float $gajiPokok, float $tunjanganTetap)
    {
        parent::__construct($nip, $nama, $gajiPokok);
        $this->tunjanganTetap = $tunjanganTetap;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok + $this->tunjanganTetap;
    }
}

class PegawaiKontrak extends Pegawai
{
    private float $bonusProyek;

    public function __construct(string $nip, string $nama, float $gajiPokok, float $bonusProyek)
    {
        parent::__construct($nip, $nama, $gajiPokok);
        $this->bonusProyek = $bonusProyek;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok + $this->bonusProyek;
    }
}

// Final class: tidak dapat diwariskan
final class LaporanPegawai
{
    public function tampilkan(Pegawai $pegawai): void
    {
        $gajiFormatted = number_format($pegawai->hitungGaji(), 0, ',', '.');
        echo $pegawai->getNip() . " - " . $pegawai->getNama() . ": Rp" . $gajiFormatted . "<br>";
    }
}

// Array objek (tanpa database)
$daftarPegawai = [
    new Pegawai("P001", "Raka", 4000000),
    new PegawaiTetap("P002", "Nadia", 4500000, 1500000),
    new PegawaiKontrak("P003", "Dimas", 3800000, 1200000),
];

$laporan = new LaporanPegawai();
foreach ($daftarPegawai as $pegawai) {
    $laporan->tampilkan($pegawai);
}