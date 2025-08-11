<?php
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    echo "Akses ditolak.";
    exit();
}


if (isset($_POST['simpan'])) {
    $id_santri = $_POST['id_santri'];
    $bulan = strtolower($_POST['bulan']);
    $tahun = $_POST['tahun'];
    $syariah = $_POST['syariah'];
    $metode_beras = $_POST['metode_beras'];
    $beras = 0;
    $beras_dalam_uang = 0;
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];

    // Cek total pembayaran syariah dan beras saat ini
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

$total_beras_konversi = $total_beras + ($total_uang_beras / 12000);

// Cek apakah syariah sudah lunas
$syariah_lunas = ($total_syariah >= $batas_syariah);

// Cek apakah beras sudah lunas
$beras_lunas = ($total_beras_konversi >= 10);

// ambil input syariah dan beras
$syariah = isset($_POST['syariah']) ? (int)$_POST['syariah'] : 0;
$metode_beras = $_POST['metode_beras'] ?? '';
$beras = 0;
$beras_dalam_uang = 0;

if (!$beras_lunas && !empty($metode_beras)) {
    if ($metode_beras === 'beras') {
        $beras = isset($_POST['beras']) ? (int)$_POST['beras'] : 0;
    } elseif ($metode_beras === 'uang') {
        $beras_dalam_uang = isset($_POST['beras_dalam_uang']) ? (int)$_POST['beras_dalam_uang'] : 0;
        if ($beras_dalam_uang > 120000) {
            $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Maksimal uang beras Rp120.000</div>";
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        }
    }
}

// ✅ Validasi minimal salah satu diisi kalau belum lunas dua-duanya
if (!$syariah_lunas && $syariah == 0 && (!$beras_lunas && $beras == 0 && $beras_dalam_uang == 0)) {
    $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Minimal isi syariah atau beras/uang beras.</div>";
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}


$get_batas = $koneksi->query("SELECT batas_syariah FROM santri_putri WHERE id_santri = '$id_santri'");
$data_batas = $get_batas->fetch_assoc();
$batas_syariah = $data_batas['batas_syariah'] ?? 250000; // fallback jika null



    if (!empty($bulan) && !empty($id_santri)) {
        $cek_status = $koneksi->query("SELECT $bulan FROM santri_putri WHERE id_santri = '$id_santri'");
        $row_status = $cek_status->fetch_assoc();
        $status_bulan = $row_status[$bulan];

        if ($status_bulan === 'Lunas') {
            $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Santri ini sudah Lunas untuk bulan $bulan!</div>";
        } else {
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

            // Hitung total beras hasil konversi uang
            $total_beras_konversi = $total_beras + ($total_uang_beras / 12000);
            $new_total_syariah = $total_syariah + $syariah;
            $new_total_beras_konversi = $total_beras_konversi + $beras + ($beras_dalam_uang / 12000);

            if ($new_total_syariah > $batas_syariah || $new_total_beras_konversi > 10) {
                $sisa_uang = $batas_syariah - $total_syariah;

                $sisa_beras = 10 - $total_beras_konversi;

                $get_santri = $koneksi->query("SELECT nama_santri FROM santri_putri WHERE id_santri = '$id_santri'");
                $data_santri = $get_santri->fetch_assoc();
                $nama_santri = $data_santri['nama_santri'];

                $_SESSION['pesan'] = "<div class='alert alert-warning'>⚠ Pembayaran melebihi batas. Sisa kewajiban <b>$nama_santri</b>: Rp $sisa_uang dan $sisa_beras kg beras.</div>";
            } else {
                $insert = $koneksi->query("INSERT INTO pembayaran_putri 
                    (id_santri, bulan, tahun, syariah, beras, beras_dalam_uang, metode_beras, tanggal, waktu)
                    VALUES 
                    ('$id_santri', '$bulan', '$tahun', '$syariah', '$beras', '$beras_dalam_uang', '$metode_beras', '$tanggal', '$waktu')");

                if ($new_total_syariah >= $batas_syariah && $new_total_beras_konversi >= 10) {

                    $status = 'Lunas';
                } else {
                    $status = 'Cicil';
                }

                $update_santri = $koneksi->query("UPDATE santri_putri SET $bulan = '$status' WHERE id_santri = '$id_santri'");

                if ($insert && $update_santri) {
                    $get_santri = $koneksi->query("SELECT nama_santri FROM santri_putri WHERE id_santri = '$id_santri'");
                    $data_santri = $get_santri->fetch_assoc();
                    $nama_santri = $data_santri['nama_santri'];

                    $_SESSION['pesan'] = "<div class='alert alert-success'>✅ Pembayaran atas nama <b>$nama_santri</b> berhasil disimpan! Status bulan $bulan: <b>$status</b></div>";
                } else {
                    $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Gagal menyimpan data pembayaran.</div>";
                }
            }
        }
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Input Pembayaran Santri putri</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            background-color: #dfeffc;
        }
        .form-container {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            max-width: 500px;
            margin: 50px auto;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .form-title {
            text-align: center;
            margin-bottom: 30px;
            color: #1565c0;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: 	#1E90FF;
        }

        label {
            display: block;
            margin-top: 10px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        input[type="time"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        button {
            background-color: #4a90e2;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            width: 100%;
            font-size: 16px;
            cursor: pointer;
            margin-top: 20px;

            box-shadow:
            -2px -2px 4px white,
            2px 2px 4px rgb(80, 80, 80);
        }

        button:hover {
            background-color: #357ab8;
            box-shadow:
        inset -2px -2px 4px white,
        inset 2px 2px 4px rgb(80, 80, 80);
        }

        .back-link {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #4a90e2;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .alert-message {
            padding: 10px;
            border-radius: 6px;
            text-align: center;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
              background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.alert-warning {
    background-color: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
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




    </style>
</head>
<body>

<div class="container mt-5">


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




</div>

<div class="form-container mx-auto">
            <h2>Input Pembayaran putri</h2>
            <?php
            if (isset($_SESSION['pesan'])) {
                echo '<div style="margin: 15px 0;">'.$_SESSION['pesan'].'</div>';
                unset($_SESSION['pesan']);
            }
            ?>
    
            <form method="POST">
                <label>Nama Santri</label>
                <select name="id_santri" required>
                    <option value="">-- Pilih Santri Putri --</option>
                    <?php $santri = mysqli_query($koneksi, "SELECT * FROM santri_putri");
                    while ($row = $santri->fetch_assoc()) {
                        echo "<option value='{$row['id_santri']}'>{$row['nama_santri']}</option>";
                    } ?>
                </select>

                <label>Bulan</label>
                
                <select name="bulan" id="bulan_select" required onchange="setTahun()">

                    <option value="">-- Pilih Bulan --</option>
                   
                    <option value="juli">Juli</option>
                    <option value="agustus">Agustus</option>
                    <option value="september">September</option>
                    <option value="oktober">Oktober</option>
                    <option value="november">November</option>
                    <option value="desember">Desember</option>
                     <option value="januari">Januari</option>
                    <option value="februari">Februari</option>
                    <option value="maret">Maret</option>
                    <option value="april">April</option>
                    <option value="mei">Mei</option>
                    <option value="juni">Juni</option>
                </select>

                <label>Tahun</label>
                <input type="number" name="tahun" value="<?php echo date('Y'); ?>" required>

                <label>Syariah (Rp)</label>
                <input type="number" id="syariah_input" name="syariah" value="<?= $_POST['syariah'] ?? '' ?>" required>


                <label>Metode Pembayaran Beras</label>
                <select name="metode_beras" id="metode_beras" required onchange="toggleInputBeras()">
                    <option value="">-- Pilih Metode --</option>
                    <option value="beras">Beras</option>
                    <option value="uang">Uang</option>
                </select>

                <div id="input-beras" style="display: none;">
                    <label>Beras (Kg)</label>
                    <input type="number" name="beras" id="beras_input">
                </div>

                <div id="input-uang" style="display: none;">
                    <label>Uang untuk Beras (Rp)</label>
                    <input type="number" name="beras_dalam_uang" id="uang_input">
                </div>

                <label>Tanggal</label>
                <input type="date" name="tanggal" required>

                <label>Waktu</label>
                <input type="time" name="waktu" required>

                <button type="submit" name="simpan">Simpan</button>
            </form>
           <a class="back-link" href="dashboard coba.php">← Kembali ke Dashboard</a>
        </div>
<script>
function toggleInputBeras() {
    const metode = document.getElementById("metode_beras").value;
    document.getElementById("input-beras").style.display = metode === "beras" ? "block" : "none";
    document.getElementById("input-uang").style.display = metode === "uang" ? "block" : "none";
}

function toggleInputBeras() {
  const metode = document.getElementById("metode_beras").value;
  document.getElementById("input-beras").style.display = metode === "beras" ? "block" : "none";
  document.getElementById("input-uang").style.display = metode === "uang" ? "block" : "none";
}

function getSisaPutri() {
  const id_santri = document.querySelector("select[name=id_santri]").value;
  const bulan = document.querySelector("select[name=bulan]").value;

  if (id_santri && bulan) {
    fetch(`get_sisa_putri.php?id_santri=${id_santri}&bulan=${bulan}`)
    .then(response => response.json())
    .then(data => {
      document.querySelector("input[name=syariah]").placeholder = 
        "Maksimal bayar Rp " + data.sisa_syariah;

      document.getElementById("beras_input").placeholder = 
        "Sisa " + data.sisa_beras + " kg beras";

      document.getElementById("uang_input").placeholder = 
        "Setara max Rp " + (data.sisa_beras * 12000);
    });
  }
}

// tahun 2025 dan 2026
function setTahun() {
  const bulan = document.getElementById("bulan_select").value;
  const tahunInput = document.querySelector("input[name=tahun]");
  const tahunSekarang = new Date().getFullYear();

  if (["juli", "agustus", "september", "oktober", "november", "desember"].includes(bulan)) {
    tahunInput.value = tahunSekarang;
  } else if (["januari", "februari", "maret", "april", "mei", "juni"].includes(bulan)) {
    tahunInput.value = tahunSekarang + 1;
  } else {
    tahunInput.value = "";  // kosongkan kalau belum pilih bulan
  }
}


document.querySelector("select[name=id_santri]").addEventListener("change", getSisaPutri);
document.querySelector("select[name=bulan]").addEventListener("change", getSisaPutri);


</script>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
