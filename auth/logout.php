<?php
session_start();

// Hapus semua session
session_destroy();
?>

<!DOCTYPE html>
<html>
<head>

    <title>Logout</title>

    <!-- CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- AUTO REDIRECT -->
    <meta http-equiv="refresh"
          content="3;url=login.php">

</head>

<body class="bg-soft">

<div class="container">

    <div class="form-card"
         style="
         max-width:500px;
         text-align:center;
         margin-top:80px;
         ">

        <div class="form-icon">

            <i class="fa-solid fa-right-from-bracket"></i>

        </div>

        <h2>

            Logout Berhasil

        </h2>

        <p class="subtitle">

            Anda telah keluar dari sistem SI-KASIR

        </p>

        <br>

        <div style="
            background:#ffe4ec;
            color:#d63384;
            padding:16px;
            border-radius:18px;
            font-weight:600;
        ">

            <i class="fa-solid fa-clock"></i>

            Mengarahkan ke halaman login...

        </div>

        <br><br>

        <a href="login.php"
           class="btn-back-modern">

            <i class="fa-solid fa-arrow-right-to-bracket"></i>
            Login Kembali

        </a>

    </div>

</div>

</body>
</html>