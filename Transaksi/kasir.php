<?php
session_start();

include '../config/koneksi.php';

// AMBIL PRODUK
$sql = "SELECT * FROM m_produk ORDER BY nama_produk ASC";
$stmt = $pdo->query($sql);
$produk = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Transaksi Kasir</title>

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

/* FORM ICON */
.form-icon{
    width:80px;
    height:80px;
    border-radius:20px;
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:30px;
    margin-bottom:25px;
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

.input-group label i{
    color:#ff4d8d;
    margin-right:5px;
}

select,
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

select:focus,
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

/* KERANJANG */
.keranjang-content{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
}

.btn-lihat{
    padding:14px 20px;
    border-radius:16px;
    text-decoration:none;
    background:#eef2ff;
    color:#4338ca;
    font-weight:600;
    transition:0.3s;
}

.btn-lihat:hover{
    transform:translateY(-2px);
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

    .keranjang-content{
        flex-direction:column;
        align-items:flex-start;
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

        <a href="transaksi.php" class="menu active">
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
                    <i class="fa-solid fa-cart-shopping"></i>
                    Transaksi Kasir
                </h1>

                <p>
                    Tambahkan produk ke dalam keranjang transaksi
                </p>

            </div>

        </div>

        <!-- FORM -->
        <div class="card">

            <div class="form-icon">
                <i class="fa-solid fa-basket-shopping"></i>
            </div>

            <form action="keranjang.php"
                  method="POST">

                <!-- PRODUK -->
                <div class="input-group">

                    <label>
                        <i class="fa-solid fa-box"></i>
                        Pilih Produk
                    </label>

                    <select name="id_produk" required>

                        <option value="">
                            -- Pilih Produk --
                        </option>

                        <?php foreach($produk as $row): ?>

                        <option value="<?= $row['id_produk']; ?>">

                            <?= $row['nama_produk']; ?>
                            -
                            Stok <?= $row['stok']; ?>

                        </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <!-- QTY -->
                <div class="input-group">

                    <label>
                        <i class="fa-solid fa-layer-group"></i>
                        Jumlah Barang
                    </label>

                    <input type="number"
                           name="qty"
                           placeholder="Masukkan jumlah barang"
                           required>

                </div>

                <!-- BUTTON -->
                <button type="submit"
                        name="tambah"
                        class="btn-submit">

                    <i class="fa-solid fa-cart-plus"></i>
                    Tambah Ke Keranjang

                </button>

            </form>

        </div>

        <!-- KERANJANG -->
        <div class="card">

            <div class="keranjang-content">

                <div>

                    <h3 style="margin-bottom:10px;">

                        <i class="fa-solid fa-receipt"></i>
                        Keranjang Belanja

                    </h3>

                    <p style="color:#777;">

                        Lihat produk yang sudah ditambahkan

                    </p>

                </div>

                <a href="nota.php"
                   class="btn-lihat">

                    <i class="fa-solid fa-eye"></i>
                    Lihat Keranjang

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>