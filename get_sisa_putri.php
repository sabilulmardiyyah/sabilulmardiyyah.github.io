<?php
include 'koneksi.php';

$id_santri = $_GET['id_santri'];
$bulan = strtolower($_GET['bulan']);
$tahun = date('Y');

// Ambil batas syariah dari data santri
$get_batas = $koneksi->query("SELECT batas_syariah FROM santri_putri WHERE id_santri = '$id_santri'");
if ($get_batas && $data_batas = $get_batas->fetch_assoc()) {
    $batas_syariah = $data_batas['batas_syariah'] ?? 250000; // fallback jika null
} else {
    $batas_syariah = 250000; // fallback jika query gagal
}

// Ambil total pembayaran
$total_query = $koneksi->query("SELECT 
    SUM(syariah) AS total_syariah, 
    SUM(beras) AS total_beras,
    SUM(beras_dalam_uang) AS total_uang_beras
    FROM pembayaran_putri 
    WHERE id_santri = '$id_santri' AND bulan = '$bulan' AND tahun = '$tahun'");

$total = $total_query->fetch_assoc();
$total_syariah = $total['total_syariah'] ?? 0;
$total_beras = $total['total_beras'] ?? 0;
$total_uang_beras = $total['total_uang_beras'] ?? 0;

// Konversi beras dari uang (Rp12.000 per kg)
$total_beras_konversi = $total_beras + ($total_uang_beras / 12000);

// Hitung sisa
$sisa_syariah = $batas_syariah - $total_syariah;
$sisa_beras = 10 - $total_beras_konversi;

echo json_encode([
  'sisa_syariah' => max(0, $sisa_syariah),
  'sisa_beras'   => max(0, $sisa_beras)
]);
?>
