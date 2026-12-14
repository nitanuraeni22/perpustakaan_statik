<?php

class Perpustakaan {
    // Static property terpusat milik class
    public static $namaPerpustakaan = "Perpustakaan Kota Bandung";
    private static $totalCekJudul = 0;
    private static $totalDendaDihitung = 0;

    // Static method untuk validasi judul buku
    public static function judulValid($judul) {
        self::$totalCekJudul++;
        $judulBersih = trim($judul);
        return strlen($judulBersih) >= 3;
    }

    // Static method untuk hitung denda keterlambatan (misal Rp2.000 / hari)
    public static function hitungDenda($hariTerlambat, $tarifPerHari = 2000) {
        if (!is_numeric($hariTerlambat) || $hariTerlambat <= 0) {
            return 0;
        }

        self::$totalDendaDihitung++;
        return $hariTerlambat * $tarifPerHari;
    }

    // Static method untuk melihat statistik pemakaian method
    public static function getStatistik() {
        return [
            'cek_judul' => self::$totalCekJudul,
            'hitung_denda' => self::$totalDendaDihitung,
        ];
    }
}

// ==========================================
// PEMANGGILAN LANGSUNG VIA STATIC (TANPA NEW)
// ==========================================

echo "<h3>" . Perpustakaan::$namaPerpustakaan . "</h3>";
echo "<hr>";

$cek1 = Perpustakaan::judulValid("Pemrograman Web PHP");
$cek2 = Perpustakaan::judulValid("   ");

echo "Cek judul 'Pemrograman Web PHP': " . ($cek1 ? "Valid" : "Tidak Valid") . "<br>";
echo "Cek judul spasi kosong: " . ($cek2 ? "Valid" : "Tidak Valid") . "<br><br>";

$denda1 = Perpustakaan::hitungDenda(3);
$denda2 = Perpustakaan::hitungDenda(0);

echo "Denda terlambat 3 hari: Rp " . number_format($denda1, 0, ',', '.') . "<br>";
echo "Denda terlambat 0 hari: Rp " . number_format($denda2, 0, ',', '.') . "<br><br>";

$statistik = Perpustakaan::getStatistik();
echo "<b>Total pengecekan judul: " . $statistik['cek_judul'] . " kali</b><br>";
echo "<b>Total perhitungan denda: " . $statistik['hitung_denda'] . " kali</b>";

?>