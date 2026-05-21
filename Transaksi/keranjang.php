<?php
session_start();

include '../config/koneksi.php';

// TAMBAH PRODUK KE KERANJANG
if(isset($_POST['tambah'])){

    $id_produk = $_POST['id_produk'];
    $qty       = $_POST['qty'];

    // AMBIL PRODUK
    $sql = "SELECT * FROM m_produk WHERE id_produk=?";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$id_produk]);

    $produk = $stmt->fetch();

    // VALIDASI PRODUK
    if(!$produk){

        $_SESSION['error'] = "Produk tidak ditemukan";

        header("Location: kasir.php");
        exit;
    }

    // VALIDASI STOK
    if($qty > $produk['stok']){

        $_SESSION['error'] = "Stok produk tidak mencukupi";

        header("Location: kasir.php");
        exit;
    }

    // VALIDASI QTY
    if($qty <= 0){

        $_SESSION['error'] = "Jumlah barang tidak valid";

        header("Location: kasir.php");
        exit;
    }

    // BUAT SESSION CART
    if(!isset($_SESSION['cart'])){

        $_SESSION['cart'] = [];
    }

    // SIMPAN KE CART
    $_SESSION['cart'][] = [

        'id_produk'   => $produk['id_produk'],
        'nama_produk' => $produk['nama_produk'],
        'harga'       => $produk['harga_jual'],
        'qty'         => $qty,
        'subtotal'    => $produk['harga_jual'] * $qty

    ];

    // SUCCESS
    $_SESSION['success'] = "Produk berhasil ditambahkan";

    // REDIRECT
    header("Location: nota.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Keranjang</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

/* CARD */
.success-card{
    width:100%;
    max-width:650px;
    background:rgba(255,255,255,0.75);
    backdrop-filter:blur(10px);
    border-radius:30px;
    padding:50px;
    text-align:center;
    box-shadow:0 15px 35px rgba(0,0,0,0.05);
    position:relative;
    overflow:hidden;
}

/* CIRCLE EFFECT */
.success-card::before{
    content:'';
    position:absolute;
    width:180px;
    height:180px;
    border-radius:50%;
    background:rgba(255,77,141,0.08);
    top:-60px;
    right:-60px;
}

.success-card::after{
    content:'';
    position:absolute;
    width:120px;
    height:120px;
    border-radius:50%;
    background:rgba(99,102,241,0.08);
    bottom:-40px;
    left:-40px;
}

/* ICON */
.icon-success{
    width:120px;
    height:120px;
    margin:auto;
    border-radius:30px;
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:50px;
    color:white;
    margin-bottom:30px;
    box-shadow:0 15px 30px rgba(255,77,141,0.25);
    position:relative;
    z-index:2;
}

/* TEXT */
.success-card h2{
    font-size:34px;
    margin-bottom:15px;
    color:#333;
    position:relative;
    z-index:2;
}

.success-card p{
    color:#777;
    line-height:1.7;
    margin-bottom:35px;
    position:relative;
    z-index:2;
}

/* BUTTON */
.button-group{
    display:flex;
    justify-content:center;
    gap:15px;
    flex-wrap:wrap;
    position:relative;
    z-index:2;
}

.btn{
    padding:16px 24px;
    border-radius:16px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
    display:flex;
    align-items:center;
    gap:10px;
}

/* BUTTON PRIMARY */
.btn-primary{
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    color:white;
    box-shadow:0 10px 20px rgba(255,77,141,0.2);
}

/* BUTTON SECONDARY */
.btn-secondary{
    background:#eef2ff;
    color:#4338ca;
}

.btn:hover{
    transform:translateY(-3px);
}

/* RESPONSIVE */
@media(max-width:600px){

    .success-card{
        padding:35px 25px;
    }

    .success-card h2{
        font-size:26px;
    }

    .button-group{
        flex-direction:column;
    }

    .btn{
        justify-content:center;
    }
}

</style>

</head>

<body>

<div class="success-card">

    <!-- ICON -->
    <div class="icon-success">

        <i class="fa-solid fa-cart-shopping"></i>

    </div>

    <!-- TITLE -->
    <h2>

        Produk Berhasil Ditambahkan

    </h2>

    <!-- DESC -->
    <p>

        Produk sudah masuk ke dalam keranjang transaksi
        dan siap untuk diproses ke pembayaran ✨

    </p>

    <!-- BUTTON -->
    <div class="button-group">

        <!-- KEMBALI -->
        <a href="kasir.php"
           class="btn btn-secondary">

            <i class="fa-solid fa-arrow-left"></i>
            Kembali Kasir

        </a>

        <!-- LIHAT -->
        <a href="nota.php"
           class="btn btn-primary">

            <i class="fa-solid fa-receipt"></i>
            Lihat Keranjang

        </a>

    </div>

</div>

</body>
</html>