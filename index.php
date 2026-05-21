<?php
session_start();

if(!isset($_SESSION['username'])){

    header("Location: auth/login.php");
    exit;

}
?>

<!DOCTYPE html>
<html>
<head>

    <title>SI-KASIR</title>

    <!-- CSS -->
    <link rel="stylesheet"
    href="assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- REDIRECT -->
    <meta http-equiv="refresh"
          content="2;url=admin/dashboard.php">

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

            <i class="fa-solid fa-store"></i>

        </div>

        <h2>

            SI-KASIR

        </h2>

        <p class="subtitle">

            Sistem Informasi Kasir Modern

        </p>

        <br>

        <div style="
            background:#ffe4ec;
            color:#d63384;
            padding:16px;
            border-radius:18px;
            font-weight:600;
        ">

            <i class="fa-solid fa-spinner"></i>

            Membuka Dashboard...

        </div>

    </div>

</div>

</body>
</html>