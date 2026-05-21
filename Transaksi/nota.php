<?php
session_start();

$total = 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nota Penjualan</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Poppins',sans-serif;
    background:linear-gradient(135deg,#ffe4ec,#e0e7ff,#ecfeff);
    min-height:100vh;
    color:#333;
}

/* LAYOUT */
.dashboard{
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    min-height:100vh;
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(15px);
    padding:25px;
    position:fixed;
    left:0;
    top:0;
    border-right:1px solid rgba(255,255,255,0.3);
}

.logo{
    font-size:24px;
    font-weight:700;
    margin-bottom:40px;
    color:#ff4d8d;
}

.menu{
    display:flex;
    align-items:center;
    gap:12px;
    padding:14px 16px;
    margin-bottom:12px;
    border-radius:14px;
    text-decoration:none;
    color:#444;
    transition:0.3s;
    font-weight:500;
}

.menu:hover{
    background:#ff4d8d;
    color:white;
    transform:translateX(5px);
}

.active{
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    color:white;
    box-shadow:0 8px 20px rgba(255,77,141,0.3);
}

/* MAIN */
.main{
    margin-left:250px;
    width:100%;
    padding:40px;
}

/* HERO */
.hero{
    background:linear-gradient(135deg,#ff8fab,#ffb3c6);
    padding:40px;
    border-radius:30px;
    color:white;
    margin-bottom:30px;
    position:relative;
    overflow:hidden;
    box-shadow:0 15px 35px rgba(255,105,135,0.25);
}

.hero::before{
    content:'';
    position:absolute;
    width:180px;
    height:180px;
    border-radius:50%;
    background:rgba(255,255,255,0.15);
    top:-60px;
    right:-60px;
}

.hero::after{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    border-radius:50%;
    background:rgba(255,255,255,0.12);
    bottom:-40px;
    left:-40px;
}

.hero-content{
    position:relative;
    z-index:2;
}

.hero h1{
    font-size:38px;
    margin-bottom:10px;
}

/* CARD */
.card{
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(10px);
    border-radius:28px;
    padding:35px;
    margin-bottom:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

/* TABLE */
.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    padding:16px;
    text-align:left;
    color:#666;
    font-size:14px;
}

td{
    padding:16px;
    border-top:1px solid #eee;
}

tr{
    transition:0.3s;
}

tr:hover{
    background:rgba(255,255,255,0.5);
}

/* PRODUK */
.produk-info{
    display:flex;
    align-items:center;
    gap:15px;
}

.produk-icon{
    width:45px;
    height:45px;
    border-radius:12px;
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
}

/* TOTAL */
.harga{
    color:#ff4d8d;
    font-weight:700;
}

/* EMPTY */
.empty-data{
    text-align:center;
    padding:60px 20px;
}

.empty-data i{
    font-size:70px;
    color:#ff4d8d;
    margin-bottom:20px;
}

.empty-data h3{
    margin-bottom:10px;
}

.empty-data p{
    color:#777;
}

/* INPUT */
.input-group{
    margin-bottom:25px;
}

.input-group label{
    display:block;
    margin-bottom:10px;
    font-weight:600;
}

input{
    width:100%;
    padding:16px;
    border:none;
    border-radius:16px;
    background:#f8fafc;
    outline:none;
    font-size:15px;
    transition:0.3s;
}

input:focus{
    border:2px solid #ff4d8d;
    background:white;
}

/* BUTTON */
.btn-submit{
    width:100%;
    padding:16px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    color:white;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    box-shadow:0 10px 20px rgba(255,77,141,0.2);
}

.btn-submit:hover{
    transform:translateY(-2px);
}

/* BACK BUTTON */
.btn-back{
    padding:14px 20px;
    border-radius:16px;
    text-decoration:none;
    background:white;
    color:#ff4d8d;
    font-weight:600;
    display:inline-flex;
    align-items:center;
    gap:10px;
    margin-top:15px;
}

/* RESPONSIVE */
@media(max-width:768px){

    .sidebar{
        width:80px;
        padding:20px 10px;
    }

    .logo{
        font-size:18px;
        text-align:center;
    }

    .menu span{
        display:none;
    }

    .main{
        margin-left:80px;
        padding:20px;
    }

    .hero h1{
        font-size:28px;
    }
}

</style>

</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <i class="fa-solid fa-store"></i> TokoKu
        </div>

        <a href="../admin/produk.php" class="menu">
            <i class="fa-solid fa-box"></i>
            <span>Produk</span>
        </a>

        <a href="../admin/dashboard.php" class="menu">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

        <a href="kasir.php" class="menu active">
            <i class="fa-solid fa-cart-shopping"></i>
            <span>Kasir</span>
        </a>

    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- HERO -->
        <div class="hero">

            <div class="hero-content">

                <h1>
                    <i class="fa-solid fa-receipt"></i>
                    Nota Penjualan
                </h1>

                <p>
                    Detail transaksi pembelian pelanggan
                </p>

                <a href="kasir.php"
                   class="btn-back">

                    <i class="fa-solid fa-arrow-left"></i>
                    Kembali Kasir

                </a>

            </div>

        </div>

        <!-- TABLE -->
        <div class="card">

            <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>

            <div class="table-responsive">

                <table>

                    <thead>

                        <tr>

                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th>Subtotal</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach($_SESSION['cart'] as $item): ?>

                        <tr>

                            <td>

                                <div class="produk-info">

                                    <div class="produk-icon">

                                        <i class="fa-solid fa-box"></i>

                                    </div>

                                    <div>

                                        <b>
                                            <?= $item['nama_produk']; ?>
                                        </b>

                                    </div>

                                </div>

                            </td>

                            <td>

                                Rp
                                <?= number_format($item['harga'],0,',','.'); ?>

                            </td>

                            <td>

                                <?= $item['qty']; ?>

                            </td>

                            <td>

                                <span class="harga">

                                    Rp
                                    <?= number_format($item['subtotal'],0,',','.'); ?>

                                </span>

                            </td>

                        </tr>

                        <?php
                        $total += $item['subtotal'];
                        ?>

                        <?php endforeach; ?>

                    </tbody>

                    <tfoot>

                        <tr>

                            <td colspan="3">

                                <b>Total Pembayaran</b>

                            </td>

                            <td>

                                <b class="harga">

                                    Rp
                                    <?= number_format($total,0,',','.'); ?>

                                </b>

                            </td>

                        </tr>

                    </tfoot>

                </table>

            </div>

            <?php else: ?>

            <div class="empty-data">

                <i class="fa-solid fa-cart-shopping"></i>

                <h3>
                    Keranjang Masih Kosong
                </h3>

                <p>
                    Silahkan tambahkan produk terlebih dahulu
                </p>

            </div>

            <?php endif; ?>

        </div>

        <!-- PEMBAYARAN -->
        <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>

        <div class="card">

            <h3 style="margin-bottom:20px;">

                <i class="fa-solid fa-money-bill-wave"></i>
                Pembayaran

            </h3>

            <form action="proses_transaksi.php"
                  method="POST">

                <div class="input-group">

                    <label>
                        Uang Bayar
                    </label>

                    <input type="number"
                           name="bayar"
                           placeholder="Masukkan uang pembayaran"
                           required>

                </div>

                <button type="submit"
                        class="btn-submit">

                    <i class="fa-solid fa-check"></i>
                    Selesaikan Transaksi

                </button>

            </form>

        </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>