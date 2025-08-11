<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "syariah_db");

// Cek bulan yang dipilih
$bulan_terpilih = isset($_GET['bulan']) ? $_GET['bulan'] : 'juli';

// Ambil data semua santri
$santri = $conn->query("SELECT * FROM santri_putri");

// Daftar nama bulan
$bulan_array = ['juli','agustus','september','oktober','november','desember','januari','februari','maret','april','mei','juni'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekap Pembayaran Santri</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #dfeffc;
        }
        .table-custom {
            background-color: #e3f2fd;
            border-radius: 8px;
            overflow: hidden;
        }
        .table-custom th {
            background-color: #1565c0;
            color: white;
        }
        .nama-santri {
            text-align: left;
            padding-left: 10px;
        }
        .lunas {
            background-color: #d4edda;
            color: green;
            font-weight: bold;
            text-align: center;
        }
        .cicil {
            background-color: #fff3cd;
            color: #856404;
            font-weight: bold;
            text-align: center;
        }
        .belum {
            background-color: #f8d7da;
            color: red;
            font-weight: bold;
            text-align: center;
        }
        th, td {
            text-align: center;
            vertical-align: middle;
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

@media (max-width: 768px) {
  h2 {
    font-size: 20px;
  }

  .table-custom th, 
  .table-custom td {
    font-size: 13px;
    padding: 6px;
  }

  .navbar-brand {
    font-size: 16px;
  }

  .nav-link {
    font-size: 14px;
  }

  form label {
    font-size: 14px;
  }

  form select {
    font-size: 14px;
    padding: 6px;
  }

  .navbar-toggler {
    margin-top: -2px;
  }
}

    </style>
</head>
<body class="container mt-5">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <!-- Header Judul dan Tombol hanya untuk mobile -->
    <div class="d-flex w-100 justify-content-between align-items-center d-lg-none">
      <span class="navbar-brand mb-0 h1">Rekap Syariah Putri</span>

      <!-- Tombol hamburger -->
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown"
        aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
    </div>

    <!-- Desktop: Judul dan menu -->
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <span class="navbar-brand d-none d-lg-block">Rekap Syariah putri</span>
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

<h2 class="mb-4 text-center text-primary">Rekap Pembayaran - Bulan <?= ucfirst($bulan_terpilih); ?></h2>

<form method="GET" class="mb-4">
    <label><strong>Pilih Bulan:</strong></label>
    <select name="bulan" onchange="this.form.submit()" class="form-control" style="max-width: 300px;">
        <?php 
        foreach ($bulan_array as $b) {
            $selected = ($bulan_terpilih == $b) ? 'selected' : '';
            echo "<option value='$b' $selected>".ucfirst($b)."</option>";
        }
        ?>
    </select>
</form>
<div class="table-responsive">
  
<table class="table table-bordered table-custom">
    <thead>
        <tr>
            <th>Nama Santri</th>
            <th>Status Pembayaran</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $santri->fetch_assoc()) { 
            $status = $row[$bulan_terpilih];
            if ($status == 'Lunas') {
                $tampil_status = '✅ Lunas';
                $class = 'lunas';
            } elseif ($status == 'Cicil') {
                $tampil_status = 'C Cicil';
                $class = 'cicil';
            } else {
                $tampil_status = '❌ Belum Bayar';
                $class = 'belum';
            }
        ?>
            <tr class="<?= $class ?>">
                <td class="nama-santri"><strong><?= htmlspecialchars($row['nama_santri']); ?></strong></td>
                <td><?= $tampil_status; ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
