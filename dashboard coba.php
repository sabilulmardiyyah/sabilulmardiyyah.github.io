<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$link_pembayaran = ($_SESSION['role'] == 'admin') ? 'input_putra.php' : 'data_putra.php';

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin</title>
  <style>

    body {
      margin: 0;
      padding: 0;
      font-family: sans-serif;
      background-color: #eee;
    }

    .container {
      max-width: 1000px;
      margin: 50px auto;
      text-align: center;
      background-color: #dfeffc;
      padding: 50px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h1 {
      margin-bottom: 30px;
    }

    .card-container {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    .card {
      border: 1px solid #333;
      border-radius: 6px;
      padding: 20px;
      width: 200px;
      background-color: white;
    }

    .card p {
      margin-bottom: 15px;
      font-size: 16px; 
    }

    .btn-group {
      display: flex;
      gap: 10px;
      justify-content: center;
    }

    a {
      display: inline-block;
      margin: 10px 8px;
      padding: 10px 15px;
      background-color: #4a90e2;
      color: white;
      border-radius: 8px;
      text-decoration: none;
      transition: 0.3s;
      font-size: 12px;
    }

    a:hover {
      background-color: #f0f0f0;
    }
  </style>
</head>

<body>
  <div class="container">
    <h1>Selamat Datang di Dasboard, <?= $_SESSION['username'] ?> (<?= $_SESSION['role'] ?>)</h1>
    <div class="card-container">
      <div class="card">
        <p>Tahun Ajaran 2025 - 2026</p>
        <div class="btn-group">
          <div class="btn-group">
  <a href="<?= ($_SESSION['role'] == 'admin') ? 'input_putra.php' : 'data_putra.php' ?>">Santri Putra</a>
  <a href="<?= ($_SESSION['role'] == 'admin') ? 'input_putri.php' : 'data_putri.php' ?>">Santri Putri</a>

</div>

        </div>
      </div>
    </div>
  </div>
</body>
</html>
