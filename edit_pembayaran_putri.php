<?php 
session_start();
include 'koneksi.php';

if ($_SESSION['role'] != 'admin') {
    echo "Akses ditolak.";
    exit();
}


$id = $_GET['id'];
$query = mysqli_query($koneksi, "
    SELECT p.*, s.nama_santri, s.id_santri 
    FROM pembayaran_putri p 
    JOIN santri_putri s ON p.id_santri = s.id_santri 
    WHERE p.id_pembayaran = '$id'
");
$data = mysqli_fetch_array($query);
$bulan_lama = $data['bulan'];


if (!$data) {
    echo "<p style='color:red;'>Data tidak ditemukan.</p>";
    exit();
}

$id_santri = $data['id_santri'];
$nama_santri = $data['nama_santri'];

// Ambil batas syariah dari santri
$get_batas = $koneksi->query("SELECT batas_syariah FROM santri_putri WHERE id_santri = '$id_santri'");
$data_batas = $get_batas->fetch_assoc();
$batas_syariah = $data_batas['batas_syariah'] ?? 250000; // fallback jika kosong

if (isset($_POST['update'])) {
    $bulan = strtolower($_POST['bulan']);
    $tahun = $_POST['tahun'];
    $syariah = (int)$_POST['syariah'];
    $metode_beras = $_POST['metode_beras'] ?? '';
    $beras = 0;
    $beras_dalam_uang = 0;
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];

    // Cek total pembayaran syariah dan beras sebelumnya (kecuali yg diedit)
    $total_query = $koneksi->query("SELECT 
        SUM(syariah) AS total_syariah, 
        SUM(beras) AS total_beras, 
        SUM(beras_dalam_uang) AS total_uang_beras 
        FROM pembayaran_putri 
        WHERE id_santri = '$id_santri' 
        AND bulan = '$bulan' 
        AND tahun = '$tahun' 
        AND id_pembayaran != '$id'");

    $total = $total_query->fetch_assoc();
    $total_syariah = $total['total_syariah'] ?? 0;
    $total_beras = $total['total_beras'] ?? 0;
    $total_uang_beras = $total['total_uang_beras'] ?? 0;
    $total_beras_konversi = $total_beras + ($total_uang_beras / 12000);

    $syariah_lunas = ($total_syariah >= $batas_syariah);
    $beras_lunas = ($total_beras_konversi >= 10);

    // Validasi syariah
    if (!$syariah_lunas && $syariah == 0) {
        $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Masukkan nominal syariah.</div>";
        header("Location: ".$_SERVER['PHP_SELF']."?id=".$id);
        exit();
    }

    // Validasi metode beras
    if (!$beras_lunas && !empty($metode_beras)) {
        if ($metode_beras == 'beras') {
            if (empty($_POST['beras'])) {
                $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Masukkan jumlah beras (kg).</div>";
                header("Location: ".$_SERVER['PHP_SELF']."?id=".$id);
                exit();
            }
            $beras = (int)$_POST['beras'];
        } elseif ($metode_beras == 'uang') {
            if (empty($_POST['beras_dalam_uang'])) {
                $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Masukkan jumlah uang untuk beras.</div>";
                header("Location: ".$_SERVER['PHP_SELF']."?id=".$id);
                exit();
            }
            $beras_dalam_uang = (int)$_POST['beras_dalam_uang'];
            if ($beras_dalam_uang > 120000) {
                $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Maksimal uang beras Rp100.000</div>";
                header("Location: ".$_SERVER['PHP_SELF']."?id=".$id);
                exit();
            }
        }
    }

    // Validasi minimal salah satu diisi kalau dua-duanya belum lunas
    if (!$syariah_lunas && $syariah == 0 && !$beras_lunas && $beras == 0 && $beras_dalam_uang == 0) {
        $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Minimal isi syariah atau beras/uangnya dulu.</div>";
        header("Location: ".$_SERVER['PHP_SELF']."?id=".$id);
        exit();
    }

    // Hitung total setelah update
    $new_total_syariah = $total_syariah + $syariah;
    $new_total_beras_konversi = $total_beras_konversi + $beras + ($beras_dalam_uang / 12000);

    // Tentukan status
    $status = ($new_total_syariah >= $batas_syariah && $new_total_beras_konversi >= 10) ? 'Lunas' : 'Cicil';

    // Update pembayaran
    $update = $koneksi->query("UPDATE pembayaran_putri SET 
        bulan='$bulan',
        tahun='$tahun',
        syariah='$syariah',
        beras='$beras',
        beras_dalam_uang='$beras_dalam_uang',
        metode_beras='$metode_beras',
        tanggal='$tanggal',
        waktu='$waktu'
        WHERE id_pembayaran='$id'");

        // Kalau bulan diubah, reset status bulan lama
if ($bulan != $bulan_lama) {
    $koneksi->query("UPDATE santri_putri SET $bulan_lama=NULL WHERE id_santri='$id_santri'");
}

// Update status bulan baru
$update_status = $koneksi->query("UPDATE santri_putri SET $bulan='$status' WHERE id_santri='$id_santri'");

    // Update status santri
    $update_status = $koneksi->query("UPDATE santri_putri SET $bulan='$status' WHERE id_santri='$id_santri'");

    if ($update && $update_status) {
        $_SESSION['pesan'] = "<div class='alert alert-success'>✅ Data berhasil diperbarui. Status: <b>$status</b></div>";
    } else {
        $_SESSION['pesan'] = "<div class='alert alert-danger'>❌ Gagal memperbarui data.</div>";
    }

    header("Location: ".$_SERVER['PHP_SELF']."?id=".$id);
    exit();
}


?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Pembayaran putri</title>
  <style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right, #a1c4fd, #c2e9fb);
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .form-container {
        background-color: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        width: 400px;
    }

    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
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

    a {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #4a90e2;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
    }

    .alert-warning {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
        padding: 10px;
        border-radius: 6px;
        margin-bottom: 15px;
        text-align: center;
    }

    @media (max-width: 768px) {
      html {
          font-size: 65%;
      }
    }
  </style>
</head>
<body>

<div class="form-container">
  <h2>Edit Pembayaran putri</h2>

  <?php
  if (isset($_SESSION['pesan'])) {
      echo $_SESSION['pesan'];
      unset($_SESSION['pesan']);
  }
  ?>

  <form method="POST">
    <p><strong>Nama Santri putri:</strong> <?= htmlspecialchars($nama_santri) ?></p>

    <label>Bulan</label>
    <select name="bulan" required>
        <?php
        $bulan_arr = ['januari','februari','maret','april','mei','juni','juli','agustus','september','oktober','november','desember'];
        foreach ($bulan_arr as $b) {
            $selected = ($data['bulan'] == $b) ? 'selected' : '';
            echo "<option value='$b' $selected>".ucfirst($b)."</option>";
        }
        ?>
    </select>

    <label>Tahun</label>
    <input type="number" name="tahun" value="<?= $data['tahun'] ?>" required>

    <label>Syariah</label>
    <input type="number"  id="syariah_input" name="syariah" value="<?= $data['syariah'] ?>" required>

    <label>Metode Pembayaran Beras</label>
<select name="metode_beras" id="metode_beras" required onchange="toggleInputBeras()">
    <option value="">-- Pilih Metode --</option>
    <option value="beras" <?= $data['metode_beras'] == 'beras' ? 'selected' : '' ?>>Beras</option>
    <option value="uang" <?= $data['metode_beras'] == 'uang' ? 'selected' : '' ?>>Uang</option>
</select>

<div id="input-beras" style="display:none;">
    <label>Beras (Kg)</label>
    <input type="number" name="beras" id="beras_input" value="<?= $data['beras'] ?>">
</div>

<div id="input-uang" style="display:none;">
    <label>Uang untuk Beras (Rp)</label>
    <input type="number" name="beras_dalam_uang" id="uang_input" value="<?= $data['beras_dalam_uang'] ?>">
</div>

    <label>Tanggal</label>
    <input type="date" name="tanggal" value="<?= $data['tanggal'] ?>" required>

    <label>Waktu</label>
    <input type="time" name="waktu" value="<?= $data['waktu'] ?>" required>

    <button type="submit" name="update">Update</button>
  </form>
  <a href='data_putri.php'>Kembali</a>
</div>

<script>

    function toggleInputBeras() {
    const metode = document.getElementById("metode_beras").value;
    document.getElementById("input-beras").style.display = metode === "beras" ? "block" : "none";
    document.getElementById("input-uang").style.display = metode === "uang" ? "block" : "none";
}

// Panggil saat halaman load
document.addEventListener("DOMContentLoaded", function() {
    toggleInputBeras();
    getSisaEditPutri();
});

// Panggil saat bulan diubah
document.querySelector("select[name=bulan]").addEventListener("change", getSisaEditPutri);

function getSisaEditPutri() {
    const bulan = document.querySelector("select[name=bulan]").value;
    const id_santri = <?= $id_santri ?>;
    const id_pembayaran = <?= $id ?>;

    if (bulan) {
        fetch(`get_sisa_edit_putri.php?id_santri=${id_santri}&bulan=${bulan}&id_pembayaran=${id_pembayaran}`)
        .then(response => response.json())
        .then(data => {
            document.querySelector("input[name=syariah]").placeholder = 
              "Sisa maksimal Rp " + data.sisa_syariah;

            document.getElementById("beras_input").placeholder = 
              "Sisa " + data.sisa_beras + " kg";

            document.getElementById("uang_input").placeholder = 
              "Setara max Rp " + (data.sisa_beras * 10000);
        });
    }
}

function toggleInputBeras() {
    const metode = document.getElementById("metode_beras").value;
    document.getElementById("input-beras").style.display = metode === "beras" ? "block" : "none";
    document.getElementById("input-uang").style.display = metode === "uang" ? "block" : "none";
}

// Panggil sekali saat halaman pertama load
document.addEventListener("DOMContentLoaded", function() {
    toggleInputBeras();
});


</script>


</body>
</html>
