<?php
$mahasiswa = [
    "nama" => "Inaya Faridah",
    "prodi" => "D3 Sistem Informasi",
    "fakultas" => "Fakultas Ilmu Terapan",
    "sisa_uang" => 5000000,
    "hutang_perpustakaan" => false,
    "ipk" => 3.9
];

$jumlah_sks = 20;
$harga_per_sks = 150000;

$total_tagihan = $jumlah_sks * $harga_per_sks;

$sisa_uang_akhir = $mahasiswa["sisa_uang"] - $total_tagihan;

function cekKeuangan($sisa_duit) {
    if ($sisa_duit >= 0) {
        return "Lunas, bisa ambil KRS";
    } else {
        return "Ditolak, uang kurang!";
    }
}

$status_keuangan = cekKeuangan($sisa_uang_akhir);

$syarat_1 = ($mahasiswa["ipk"] > 3.0 && $sisa_uang_akhir >= 0);
$syarat_2 = ($mahasiswa["hutang_perpustakaan"] == false && $sisa_uang_akhir >= 0);

$lolos_krs = $syarat_1 || $syarat_2;

echo "<h3>--- HASIL TUGAS STUDY GROUP #2 ---</h3>";
echo "<b>Nama Mahasiswa:</b> " . $mahasiswa["nama"] . "<br>";
echo "<b>Sisa Uang Awal:</b> Rp " . number_format($mahasiswa["sisa_uang"]) . "<br>";
echo "<b>Total Tagihan SKS:</b> Rp " . number_format($total_tagihan) . "<br>";
echo "<b>Sisa Uang Akhir:</b> Rp " . number_format($sisa_uang_akhir) . "<br><br>";

echo "<b>Status Keuangan:</b> " . $status_keuangan . "<br>";
echo "<b>Status Validasi KRS:</b> ";

if ($lolos_krs) {
    echo "<span style='color:green; font-weight:bold;'>LOLOS</span>";
} else {
    echo "<span style='color:red; font-weight:bold;'>TIDAK LOLOS</span>";
}
?>