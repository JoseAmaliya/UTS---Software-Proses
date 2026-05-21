<?php
session_start();

// Cek apakah sudah login
if(!isset($_SESSION['username'])){

    header("Location: ../auth/login.php");
    exit;

}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Admin</title>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <!-- GOOGLE FONT -->
    <link rel="preconnect"
    href="https://fonts.googleapis.com">

    <link rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <style>

        body{

            font-family:'Poppins',sans-serif;

            background:
            linear-gradient(
            135deg,
            #ffd6e7,
            #ffc2d1,
            #ffeef5
            );

            min-height:100vh;

            margin:0;
            padding:0;
        }

        .dashboard-container{

            width:90%;
            max-width:1200px;

            margin:40px auto;
        }

        .dashboard-header{

            background:
            rgba(255,255,255,0.35);

            backdrop-filter:blur(15px);

            border:
            1px solid rgba(255,255,255,0.3);

            padding:35px;

            border-radius:30px;

            box-shadow:
            0 10px 30px rgba(255,105,135,0.15);

            margin-bottom:30px;
        }

        .dashboard-header h1{

            margin:0;

            font-size:38px;

            color:#7a284b;
        }

        .dashboard-header p{

            margin-top:10px;

            color:#7a284b;
        }

        .menu{

            display:grid;

            grid-template-columns:
            repeat(auto-fit,minmax(250px,1fr));

            gap:25px;
        }

        .menu a{

            text-decoration:none;

            background:
            rgba(255,255,255,0.45);

            backdrop-filter:blur(12px);

            border:
            1px solid rgba(255,255,255,0.3);

            border-radius:28px;

            padding:30px;

            transition:0.3s;

            color:#7a284b;

            box-shadow:
            0 8px 25px rgba(255,105,135,0.1);

            position:relative;

            overflow:hidden;
        }

        .menu a::before{

            content:'';

            position:absolute;

            width:120px;
            height:120px;

            background:
            rgba(255,255,255,0.25);

            border-radius:50%;

            top:-40px;
            right:-40px;
        }

        .menu a:hover{

            transform:
            translateY(-8px)
            scale(1.02);

            box-shadow:
            0 15px 35px rgba(255,105,135,0.2);
        }

        .menu-icon{

            width:70px;
            height:70px;

            border-radius:20px;

            display:flex;
            justify-content:center;
            align-items:center;

            font-size:28px;

            margin-bottom:20px;

            color:white;
        }

        .pink{
            background:
            linear-gradient(135deg,#ff5c8a,#ff8fab);
        }

        .purple{
            background:
            linear-gradient(135deg,#9b5de5,#c77dff);
        }

        .blue{
            background:
            linear-gradient(135deg,#3a86ff,#5fa8ff);
        }

        .green{
            background:
            linear-gradient(135deg,#06d6a0,#38e2b5);
        }

        .orange{
            background:
            linear-gradient(135deg,#ff8500,#ffb347);
        }

        .red{
            background:
            linear-gradient(135deg,#ef476f,#ff758f);
        }

        .menu h3{

            margin:0 0 10px;

            font-size:22px;

            color:#7a284b;
        }

        .menu p{

            margin:0;

            color:#7a284b;

            font-size:14px;

            line-height:1.6;
        }

        @media(max-width:768px){

            .dashboard-header h1{

                font-size:28px;
            }

            .menu{

                grid-template-columns:1fr;
            }

        }

    </style>

</head>

<body>

<div class="dashboard-container">

    <!-- HEADER -->
    <div class="dashboard-header">

        <h1>

            <i class="fa-solid fa-chart-line"></i>
            Dashboard Admin

        </h1>

        <p>

            Selamat datang kembali,
            <b><?= $_SESSION['username']; ?></b>

        </p>

    </div>

    <!-- MENU -->
    <div class="menu">

        <a href="produk.php">

            <div class="menu-icon pink">

                <i class="fa-solid fa-box"></i>

            </div>

            <h3>Data Produk</h3>

            <p>
                Kelola seluruh produk toko
            </p>

        </a>

        <a href="../transaksi/kasir.php">

            <div class="menu-icon purple">

                <i class="fa-solid fa-cart-shopping"></i>

            </div>

            <h3>Transaksi Kasir</h3>

            <p>
                Melakukan transaksi penjualan
            </p>

        </a>

        <a href="../laporan/laporan_harian.php">

            <div class="menu-icon blue">

                <i class="fa-solid fa-chart-column"></i>

            </div>

            <h3>Laporan Harian</h3>

            <p>
                Melihat laporan penjualan harian
            </p>

        </a>

        <a href="../laporan/best_seller.php">

            <div class="menu-icon orange">

                <i class="fa-solid fa-fire"></i>

            </div>

            <h3>Best Seller</h3>

            <p>
                Produk paling laris
            </p>

        </a>

        <a href="../laporan/mutasi_stok.php">

            <div class="menu-icon green">

                <i class="fa-solid fa-warehouse"></i>

            </div>

            <h3>Mutasi Stok</h3>

            <p>
                Riwayat stok masuk & keluar
            </p>

        </a>

        <a href="../auth/logout.php">

            <div class="menu-icon red">

                <i class="fa-solid fa-right-from-bracket"></i>

            </div>

            <h3>Logout</h3>

            <p>
                Keluar dari sistem
            </p>

        </a>

    </div>

</div>

</body>
</html>