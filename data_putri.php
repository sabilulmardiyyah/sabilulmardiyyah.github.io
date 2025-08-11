<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['cari']) && $_GET['cari'] != '') {
    $cari = mysqli_real_escape_string($koneksi, $_GET['cari']);
    $query = mysqli_query($koneksi,"
        SELECT p.*, s.nama_santri,  s.juli, s.agustus, s.september, s.oktober, s.november, s.desember, s.januari, s.februari, s.maret, s.april, s.mei, s.juni
        FROM pembayaran_putri p
        JOIN santri_putri s ON p.id_santri = s.id_santri
        WHERE s.nama_santri LIKE '%$cari%'
        ORDER BY p.tanggal DESC, p.waktu DESC
    ");
} else {
    $query = mysqli_query($koneksi,"
        SELECT p.*, s.nama_santri, s.juli, s.agustus, s.september, s.oktober, s.november, s.desember, s.januari, s.februari, s.maret, s.april, s.mei, s.juni
        FROM pembayaran_putri p
        JOIN santri_putri s ON p.id_santri = s.id_santri
        ORDER BY p.tanggal DESC, p.waktu DESC
    ");
}



?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Pembayaran putri</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #e9f1fb;
        }

        h2 {
            text-align: center;
            color: #333;
        }
        .table-header {
            background-color: #2980b9;
            color: white;
        }
        .rekap-bulan {
            background-color: #d6eaf8;
            font-weight: bold;
        }
        .action-links a {
            margin: 0 5px;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #ffffff; /* putih bersih */
        }

        .table-striped tbody tr:nth-of-type(even) {
           background-color: #f0f0f0; /* abu terang */
        }

        /*pencraian*/        
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }

        #hasil-pencarian {
            position: absolute;
            top: 38px;
            left: 0;
            width: 250px;
            background: #fff;
            border: 1px solid #ccc;
            z-index: 9999;
            display: none;
            max-height: 200px;
            overflow-y: auto;
        }

        #hasil-pencarian li {
            padding: 8px;
            cursor: pointer;
        }

        #hasil-pencarian li.active {
            background-color: #4a90e2;
            color: #fff;
        }
        h2 {
            text-align: center;
            color: #333;
        }

       /* Hilangkan shadow */
       .navbar-toggler {
            box-shadow: none !important;
            outline: none !important;
            background: none !important;
            margin-left: auto;
        }

        /* Sembunyikan tombol di layar besar */
        @media (min-width: 992px) {
            .navbar-toggler {
                display: none;
            }
        }

        /* Responsive font & layout */
        @media (max-width: 768px) {
            h2 {
                font-size: 20px;
            }

            .navbar-brand {
                font-size: 16px;
            }

            .navbar-toggler {
               margin-top: -2px;
            }

            table {
                font-size: 12px;
            }

            th, td {
                white-space: nowrap;
            }

            form input[type="text"],
            form input[type="number"],
            form input[type="date"],
            form input[type="time"],
            form button,
            form a {
                font-size: 14px;
                padding: 6px 10px;
            }

            form input[type="text"],
            form input[type="number"] {
                width: 100%;
            }

            .navbar-nav .nav-item {
                text-align: center;
            }

            .navbar-nav .nav-item a {
                padding: 8px 10px;
            }

            .back-link {
                font-size: 13px;
            }
        }
    </style>
</head>
<body class="container mt-5">

<!-- NAVBAR -->
<div class="container">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <!-- Header Judul dan Tombol hanya untuk mobile -->
            <div class="d-flex w-100 justify-content-between align-items-center d-lg-none">
                <span class="navbar-brand mb-0 h1">Rekap Syariah putri</span>

                <!-- Tombol hamburger -->
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
                aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <!-- Desktop: Judul dan menu -->
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <span class="navbar-brand d-none d-lg-block">Rekap Syariah Putri</span>
                <ul class="navbar-nav ml-auto">
                    <?php if ($_SESSION['role'] == 'admin') { ?>
                        <li class="nav-item"><a class="nav-link" href="input_putri.php">Input Pembayaran</a></li>
                    <?php } ?>
                    <li class="nav-item"><a class="nav-link" href="data_putri.php">Data Pembayaran</a></li>
                    <li class="nav-item"><a class="nav-link" href="rekap 12 bulan putri.php">Rekap 12 Bulan</a></li>
                    <li class="nav-item"><a class="nav-link" href="rekap perbulan putri.php">Rekap Perbulan</a></li>
                    <li class="nav-item"><a class="nav-link" href="rekap pernama putri.php">Rekap Pernama</a></li>
                    <li class="nav-item"><a class="nav-link" href="dashboard coba.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
</div>
<!-- END NAVBAR -->

<h2>Data Pembayaran putri</h2>
<form method="GET" action="" style="text-align: center; margin-bottom: 20px; position: relative; display: flex; justify-content: center; align-items: center; gap: 10px; flex-wrap: wrap;">

    <a href="dashboard coba.php" style="padding: 8px 12px;; color: #4a90e2; border-radius: 4px; text-decoration: none;">← kembali ke Dashboard</a>

    <div style="position: relative;">
        <input type="text" id="cari" name="cari" placeholder="Cari nama santri putri..." value="<?= isset($_GET['cari']) ? $_GET['cari'] : '' ?>" style="padding: 8px; width: 300px; border-radius: 4px; border: 1px solid #ccc;">
        <div id="hasil-pencarian" style="position: absolute; top: 38px; left: 0; width: 300px; background: #fff; border: 1px solid #ccc; z-index: 9999; display: none;"></div>
    </div>

    <button type="submit" style="padding: 8px 12px; border: none; background-color: #4a90e2; color: white; border-radius: 4px;">Cari</button>
    <a href="data_putri.php" style="color: #4a90e2;">Reset</a>
</form>

<div class="clearfix"></div>

<div class="table-responsive">
    <table class="table table-bordered table-striped mt-3">
        <thead class="table-header">
            <tr>
                <th>Nama Santri</th>
                <th>Bulan</th>
                <th>Tahun</th>
                <th>Syariah</th>
                <th>Metode</th>
                <th>Beras</th>
                <th>Uang Beras</th>
                <th>Tanggal</th>
                <th>Waktu</th>
                <th>Status</th>
                <?php if ($_SESSION['role'] == 'admin') echo "<th>Aksi</th>"; ?>
            </tr>
        </thead>
        <tbody>
            <?php 
            $bulanSekarang = '';

            $totalPerBulan = [];
            mysqli_data_seek($query, 0);
            while ($dataCount = mysqli_fetch_array($query)) {
                $bulan_tahun = date('F Y', strtotime($dataCount['tanggal']));
                if (!isset($totalPerBulan[$bulan_tahun])) {
                    $totalPerBulan[$bulan_tahun] = ['syariah' => 0, 'beras' => 0, 'uang_beras' => 0];
                }
                $totalPerBulan[$bulan_tahun]['syariah'] += $dataCount['syariah'];
                $totalPerBulan[$bulan_tahun]['beras'] += $dataCount['beras'];
                $totalPerBulan[$bulan_tahun]['uang_beras'] += $dataCount['beras_dalam_uang'];
            }
            mysqli_data_seek($query, 0);
            while ($data = mysqli_fetch_array($query)) { 
                // Ambil bulan-tahun dari tanggal transaksi
                $bulan_tahun_transaksi = date('F Y', strtotime($data['tanggal']));

                if ($bulanSekarang != $bulan_tahun_transaksi) {
                $jumlah_syariah = number_format($totalPerBulan[$bulan_tahun_transaksi]['syariah'], 0, ',', '.');
                $jumlah_beras = $totalPerBulan[$bulan_tahun_transaksi]['beras'];
                $jumlah_uang_beras = number_format($totalPerBulan[$bulan_tahun_transaksi]['uang_beras'], 0, ',', '.');

    
                echo "<tr style='background:#d3e5ff;'>
                <td colspan='11' style='font-weight:bold; padding:10px;'>
                    📅 Bulan $bulan_tahun_transaksi — Total Syariah: Rp $jumlah_syariah — Total Beras: $jumlah_beras Kg — Total Uang Beras: Rp $jumlah_uang_beras
                </td>
                </tr>";
                $bulanSekarang = $bulan_tahun_transaksi;
            }
            // Ambil status dari tabel santri di kolom sesuai bulan
            $status_bulan = $data[strtolower($data['bulan'])];
            ?>

            <tr>
                <td><?= $data['nama_santri']; ?></td>
                <td><?= $data['bulan']; ?></td>
                <td><?= $data['tahun']; ?></td>
                <td><?= $data['syariah']; ?></td>
                <td><?= $data['metode_beras']; ?></td>
                <td><?= $data['beras']; ?> Kg</td>
    
                <td>Rp <?= number_format($data['beras_dalam_uang'],0,',','.'); ?></td>
                <td><?= $data['tanggal']; ?></td>
                <td><?= $data['waktu']; ?></td>
                <td><b><?= $status_bulan; ?></b></td>
                <?php 
if ($_SESSION['role'] == 'admin') { 
?>
                <td>
                    <a href="edit_pembayaran_putri.php?id=<?= $data['id_pembayaran']; ?>">Edit</a> |
                    <a href="hapus_pembayaran_putri.php?id=<?= $data['id_pembayaran']; ?>" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
                <?php } ?>
            </tr>

            <?php } ?>

    </table>
</div>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function(){
    var selectedItem = -1;

    // Saat ketik (bukan panah)
    $('#cari').on('keyup', function(e){
        if (e.keyCode == 38 || e.keyCode == 40 || e.keyCode == 13) {
            return; // skip biar gak bentrok sama navigasi
        }

        var keyword = $(this).val();
        if (keyword != '') {
            $.ajax({
                url: "cari_santri_putri.php",
                method: "POST",
                data: {keyword: keyword},
                success: function(data){
                    $('#hasil-pencarian').fadeIn().html(data);
                    selectedItem = -1; // reset highlight setelah ketik baru
                }
            });
        } else {
            $('#hasil-pencarian').fadeOut();
        }
    });

    // Navigasi keyboard
    $('#cari').on('keydown', function(e){
        var list = $('#hasil-pencarian li');
        var itemCount = list.length;

        if (itemCount == 0) return;

        if (e.keyCode == 40) { // arrow down
            e.preventDefault();
            if (selectedItem < itemCount - 1) {
                selectedItem++;
                list.removeClass('active');
                list.eq(selectedItem).addClass('active');
            }
        } else if (e.keyCode == 38) { // arrow up
            e.preventDefault();
            if (selectedItem > 0) {
                selectedItem--;
                list.removeClass('active');
                list.eq(selectedItem).addClass('active');
            }
        } else if (e.keyCode == 13) { // enter
            e.preventDefault();
            if (selectedItem > -1) {
                var selectedText = list.eq(selectedItem).text();
                $('#cari').val(selectedText);
                $('#hasil-pencarian').fadeOut();
                $(this).closest('form').submit();
            } else {
                $(this).closest('form').submit();
            }
        }
    });

    // Klik nama dari hasil
    $(document).on('click', '#hasil-pencarian li', function(){
        $('#cari').val($(this).text());
        $('#hasil-pencarian').fadeOut();
        $('#cari').closest('form').submit();
    });

    // Saat input blur
    $('#cari').blur(function(){
        setTimeout(function(){
            $('#hasil-pencarian').fadeOut();
        }, 200);
    });
});





</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
