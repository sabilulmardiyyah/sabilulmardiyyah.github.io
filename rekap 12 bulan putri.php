<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "syariah_db");

// Ambil semua data santri
$santri = $conn->query("SELECT * FROM santri_putri");

// Daftar nama bulan
$bulan_array = ['juli','agustus','september','oktober','november','desember','januari','februari','maret','april','mei','juni'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekap Pembayaran Setahun</title>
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
        .kosong {
            background-color: #f8f9fa;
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
    font-size: 8px;
    padding: 6px;
  }

  .navbar-brand {
    font-size: 16px;
  }

  .nav-link {
    font-size: 14px;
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
      <span class="navbar-brand mb-0 h1">Rekap Syariah putri</span>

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

    <h2 class="mb-4 text-center text-primary">Rekap Pembayaran 12 Bulan</h2>
<div class="table-responsive">

    <table class="table table-bordered table-custom">
        <thead>
            <tr>
                <th>Nama Santri</th>
                <?php foreach ($bulan_array as $b): ?>
                    <th><?= ucfirst($b); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $santri->fetch_assoc()): ?>
                <tr>
                    <td class="nama-santri"><strong><?= htmlspecialchars($row['nama_santri']); ?></strong></td>
                    <?php foreach ($bulan_array as $b): ?>
                        <?php
                        $status = $row[$b];
                        if ($status == 'Lunas') {
                            echo "<td class='lunas'>✅</td>";
                        } elseif ($status == 'Cicil') {
                            echo "<td class='cicil'>C</td>";
                        } else {
                            echo "<td class='kosong'></td>";
                        }
                        ?>
                    <?php endforeach; ?>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
