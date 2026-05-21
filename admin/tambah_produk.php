<?php
include '../config/koneksi.php';

// PROSES SIMPAN
if(isset($_POST['simpan'])){

    $nama_produk = $_POST['nama_produk'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    $sql = "
        INSERT INTO m_produk
        (nama_produk,harga_jual,stok)
        VALUES (?,?,?)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $nama_produk,
        $harga_jual,
        $stok
    ]);

    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tambah Produk</title>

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

.hero p{
    opacity:0.95;
}

/* FORM CARD */
.form-card{
    max-width:750px;
    margin:auto;
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(10px);
    border-radius:28px;
    padding:40px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
}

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

.form-card h2{
    margin-bottom:10px;
}

.subtitle{
    color:#777;
    margin-bottom:30px;
}

/* INPUT */
.label-modern{
    display:block;
    margin-bottom:10px;
    font-weight:600;
    color:#444;
}

.label-modern i{
    color:#ff4d8d;
    margin-right:5px;
}

input{
    width:100%;
    padding:16px;
    border:none;
    border-radius:16px;
    background:#f8fafc;
    font-size:15px;
    transition:0.3s;
    outline:none;
}

input:focus{
    border:2px solid #ff4d8d;
    background:white;
}

/* BUTTON */
.btn-group{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-top:10px;
}

.btn{
    flex:1;
    padding:16px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    color:white;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    box-shadow:0 10px 20px rgba(255,77,141,0.2);
}

.btn:hover{
    transform:translateY(-2px);
}

.btn-back{
    background:#eef2ff;
    color:#4338ca;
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

    .btn-group{
        flex-direction:column;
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

        <a href="produk.php" class="menu active">
            <i class="fa-solid fa-box"></i>
            <span>Produk</span>
        </a>

        <a href="dashboard.php" class="menu">
            <i class="fa-solid fa-chart-line"></i>
            <span>Dashboard</span>
        </a>

    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- HERO -->
        <div class="hero">

            <div class="hero-content">

                <h1>
                    <i class="fa-solid fa-box-open"></i>
                    Tambah Produk
                </h1>

                <p>
                    Tambahkan produk baru ke sistem kasir
                </p>

            </div>

        </div>

        <!-- FORM -->
        <div class="form-card">

            <div class="form-icon">
                <i class="fa-solid fa-plus"></i>
            </div>

            <h2>Form Tambah Produk</h2>

            <p class="subtitle">
                Isi data produk dengan lengkap
            </p>

            <form method="POST">

                <!-- NAMA -->
                <div style="margin-bottom:25px;">

                    <label class="label-modern">
                        <i class="fa-solid fa-tag"></i>
                        Nama Produk
                    </label>

                    <input type="text"
                           name="nama_produk"
                           placeholder="Contoh : Indomie Goreng"
                           required>

                </div>

                <!-- HARGA -->
                <div style="margin-bottom:25px;">

                    <label class="label-modern">
                        <i class="fa-solid fa-money-bill-wave"></i>
                        Harga Jual
                    </label>

                    <input type="number"
                           name="harga_jual"
                           placeholder="Contoh : 3500"
                           required>

                </div>

                <!-- STOK -->
                <div style="margin-bottom:30px;">

                    <label class="label-modern">
                        <i class="fa-solid fa-cubes"></i>
                        Stok Produk
                    </label>

                    <input type="number"
                           name="stok"
                           placeholder="Contoh : 100"
                           required>

                </div>

                <!-- BUTTON -->
                <div class="btn-group">

                    <button type="submit"
                            name="simpan"
                            class="btn">

                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan Produk

                    </button>

                    <a href="produk.php"
                       class="btn btn-back">

                        <i class="fa-solid fa-arrow-left"></i>
                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>