<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");
    $data = mysqli_fetch_array($query);

    if ($data) {
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role'] = $data['role'];
        header("Location: dashboard coba.php");
        exit();
    } else {
        $error = "❌ Username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Pembayaran Syariah</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      background: linear-gradient(to bottom right,  #8BE990, #1A782A);
      display: flex;
      
      justify-content: center;
      align-items: center;
      height: 100vh;
     
    }

    .container {
      display: flex;
      width: 900px;
      height: 500px;
      border-radius: 25px;
      overflow: hidden;
      box-shadow: 0 0 25px rgba(0, 0, 0, 0.3);
      background: white;
    }

    .left {
      flex: 1.5;
      background: url('img/w.jpg') center center / cover no-repeat;
    }

    .right {
      flex: 1;
      background-color: #014d2a;
      padding: 40px;
      color: white;
      display: flex;
      flex-direction: column;
      justify-content: center;
      text-align: center;
    }

    .right h2 {
      font-size: 28px;
      margin-bottom: 10px;
    }

    .right p {
      font-size: 20px;
      margin-bottom: 30px;
    }

    label {
      margin-top: 15px;
      font-size: 14px;
      display: block;
      text-align: left;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-top: 5px;
      border-radius: 20px;
      border: none;
      background-color: #003d22;
      color: white;
    }

    .btn-login {
      margin-top: 25px;
      padding: 12px;
      background-color: #89b9aa;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      color: #fff;
      font-weight: bold;
      width: 50%;
    }

    .btn-login:hover {
      background-color: #76a89a;
    }

    /* RESPONSIVE HP */
    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        width: 90%;
        height: auto;
        border-radius: 15px;
      }

      .left {
        height: 200px;
      }

      .right {
        padding: 20px;
      }

      .right h2 {
        font-size: 22px;
      }

      .right p {
        font-size: 16px;
        margin-bottom: 20px;
      }

      input[type="text"],
      input[type="password"] {
        padding: 10px;
        font-size: 14px;
        
      }

      .btn-login {
        padding: 10px;
        font-size: 14px;
      }
    }


    /* Sembunyikan di tampilan desktop */
.mobile-header {
  display: none;
}

/* Logo dan teks untuk HP */
@media (max-width: 768px) {
  .mobile-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 20px;
  }

  .mobile-logo {
    width: 100px;
    height: auto;
    margin-bottom: 10px;
  }

  .mobile-title {
    font-size: 20px;
    color: #ffffffff;
    text-align: center;
    line-height: 1.5;
    font-family: Georgia, serif;
    text-shadow:
    1px 1px 0 #FFD700,  
     1px 1px 0 #FFD700,
    1px  1px 0 #FFD700,
     1px  1px 0 #FFD700;
  }
}

  </style>
</head>
<body>
  <div class="container">
    <div class="left"></div>
    <div class="right">

    <div class="mobile-header">
  <img src="img/ppsm.png" alt="Logo" class="mobile-logo">
  <h1 class="mobile-title">Website Pembayaran Syariah<br>Pondok Pesantren Sabilul Mardiyyah</h1>
</div>


      <h2>Selamat Datang</h2>
      <p>Silakan Login</p>
      <form method="POST" action="">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Masukkan username">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Masukkan password">

        <button class="btn-login" type="submit" name="login">Login</button>
      </form>
      <?php if (isset($error)) {
        echo "<div class='error'>$error</div>";
      } ?>
    </div>
  </div>
</body>
</html>

      



