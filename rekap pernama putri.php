<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "syariah_db");

// Cek santri yang dipilih
$id_santri = isset($_GET['id_santri']) ? $_GET['id_santri'] : '';

// Ambil semua santri untuk dropdown
$santri_list = $conn->query("SELECT * FROM santri_putri");

// Ambil data santri terpilih
$santri_data = null;
if ($id_santri) {
    $santri_data = $conn->query("SELECT * FROM santri_putri WHERE id_santri = '$id_santri'")->fetch_assoc();
}

// Daftar nama bulan
$bulan_array = ['juli','agustus','september','oktober','november','desember','januari','februari','maret','april','mei','juni'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rekap Pembayaran Per Santri Putri</title>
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

  h4 {
    font-size: 16px;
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

<h2 class="mb-4 text-center text-primary">Rekap Pembayaran per Santri Putri</h2>

<form method="GET" class="mb-4">
    <label><strong>Pilih Nama Santri putri:</strong></label>
    <select name="id_santri" onchange="this.form.submit()" class="form-control" style="max-width: 300px;">
        <option value="">-- Pilih Santri Putri --</option>
        <?php while ($s = $santri_list->fetch_assoc()) {
            $selected = ($id_santri == $s['id_santri']) ? 'selected' : '';
            echo "<option value='".htmlspecialchars($s['id_santri'])."' $selected>".htmlspecialchars($s['nama_santri'])."</option>";
        } ?>
    </select>
</form>

<?php if ($santri_data) { ?>
    <h4 class="mb-3">Nama: <?= htmlspecialchars($santri_data['nama_santri']) ?></h4>
<div class="table-responsive">
    <table class="table table-bordered table-custom">
        <thead>
            <tr>
                <?php foreach ($bulan_array as $b): ?>
                    <th><?= ucfirst($b); ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php foreach ($bulan_array as $b): 
                    $status = $santri_data[$b];
                    if ($status == 'Lunas') {
                        $tampil_status = '✅';
                        $class = 'lunas';
                    } elseif ($status == 'Cicil') {
                        $tampil_status = 'C';
                        $class = 'cicil';
                    } else {
                        $tampil_status = '';
                        $class = 'belum';
                    }
                ?>
                    <td class="<?= $class ?>"><?= $tampil_status ?></td>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>
</div>
<?php } ?>

<script>
    // Toggle class active
const navbarNav = document.querySelector('.navbar-nav');
// ketika hamburger menu di klik
document.querySelector('#hamburger-menu').onclick = () => {
    navbarNav.classList.toggle('active');
};

//klik di luar sidebar untung menghilangkan hav
const hamburger = document.querySelector('#hamburger-menu');

document.addEventListener('click', function(e) {
    if(!hamburger.contains(e.target) && !navbarNav.contains(e.target)) {
        navbarNav.classList.remove('active');
    }
}); 
</script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
