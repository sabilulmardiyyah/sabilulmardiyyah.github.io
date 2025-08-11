<?php
session_start();
include 'koneksi.php';
if ($_SESSION['role'] != 'admin') {
    echo "Akses ditolak.";
    exit();
}

$id = $_GET['id'];

// Ambil data id_santri & bulan dari pembayaran yang mau dihapus
$query = mysqli_query($koneksi, "SELECT id_santri, bulan FROM pembayaran_putra WHERE id_pembayaran='$id'");
$data = mysqli_fetch_assoc($query);

$id_santri = $data['id_santri'];
$bulan = $data['bulan'];

// Hapus transaksi dari tabel pembayaran
mysqli_query($koneksi, "DELETE FROM pembayaran_putra WHERE id_pembayaran='$id'");

// Cek ulang total pembayaran santri untuk bulan itu
$total_query = mysqli_query($koneksi, "
    SELECT 
        SUM(syariah) AS total_syariah, 
        SUM(beras) AS total_beras, 
        SUM(beras_dalam_uang) AS total_uang_beras
    FROM pembayaran_putra 
    WHERE id_santri='$id_santri' AND bulan='$bulan'
");
$total = mysqli_fetch_assoc($total_query);

// Hitung total beras konversi
$total_syariah = $total['total_syariah'] ?? 0;
$total_beras = $total['total_beras'] ?? 0;
$total_uang_beras = $total['total_uang_beras'] ?? 0;
$total_beras_konversi = $total_beras + ($total_uang_beras / 10000);

// Tentukan status
if ($total_syariah >= 200000 && $total_beras_konversi >= 10) {
    $status = 'Lunas';
} elseif ($total_syariah > 0 || $total_beras_konversi > 0) {
    $status = 'Cicil';
} else {
    $status = '';
}

// Update status bulan di tabel santri
mysqli_query($koneksi, "UPDATE santri_putra SET `$bulan`='$status' WHERE id_santri='$id_santri'");

header("Location: data_putra.php");
?>
