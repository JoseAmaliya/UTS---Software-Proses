<?php
include '../config/koneksi.php';

// Cek ID produk
if(!isset($_GET['id'])){

    header("Location: produk.php");
    exit;

}

$id = $_GET['id'];

// Ambil data produk
$sql = "SELECT * FROM m_produk WHERE id_produk = ?";

$stmt = $pdo->prepare($sql);

$stmt->execute([$id]);

$produk = $stmt->fetch();

// Jika produk tidak ditemukan
if(!$produk){

    header("Location: produk.php");
    exit;

}

// Proses hapus
if(isset($_POST['hapus'])){

    $delete = "DELETE FROM m_produk WHERE id_produk = ?";

    $stmt = $pdo->prepare($delete);

    $stmt->execute([$id]);

    header("Location: produk.php");
    exit;

}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Hapus Produk</title>

    <!-- CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body class="bg-soft">

<div class="container">

    <!-- HEADER -->
    <div class="card">

        <div style="
            display:flex;
            justify-content:space-between;
            align-items:center;
            flex-wrap:wrap;
            gap:15px;
        ">

            <div>

                <h2 style="
                    color:#dc2626;
                    margin-bottom:5px;
                    font-size:30px;
                ">

                    <i class="fa-solid fa-trash"></i>
                    Hapus Produk

                </h2>

                <p style="
                    color:#b76e79;
                    font-size:14px;
                ">

                    Konfirmasi penghapusan produk dari sistem

                </p>

            </div>

            <a href="produk.php"
               class="btn-back-modern">

                <i class="fa-solid fa-arrow-left"></i>
                Kembali

            </a>

        </div>

    </div>

    <!-- KONFIRMASI -->
    <div class="form-card"
         style="
         text-align:center;
         max-width:650px;
         margin:auto;
         ">

        <!-- ICON -->
        <div class="form-icon"
             style="
             background:linear-gradient(135deg,#ef4444,#f87171);
             ">

            <i class="fa-solid fa-triangle-exclamation"></i>

        </div>

        <!-- TITLE -->
        <h2 style="
            color:#dc2626;
            margin-top:15px;
        ">

            Yakin ingin menghapus produk?

        </h2>

        <p class="subtitle">

            Data produk akan dihapus permanen dari sistem kasir

        </p>

        <!-- PRODUK -->
        <div style="
            margin-top:25px;
            background:#fff0f6;
            border:2px dashed #ffc2d1;
            padding:25px;
            border-radius:24px;
        ">

            <h3 style="
                color:#d63384;
                margin-bottom:10px;
                font-size:28px;
            ">

                <?= htmlspecialchars($produk['nama_produk']); ?>

            </h3>

            <p style="
                color:#666;
                margin-bottom:10px;
            ">

                Harga :
                <b>

                    Rp
                    <?= number_format($produk['harga_jual'],0,',','.'); ?>

                </b>

            </p>

            <p style="color:#666;">

                Stok :
                <b>

                    <?= $produk['stok']; ?>

                </b>

            </p>

        </div>

        <!-- BUTTON -->
        <form method="POST"
              style="margin-top:30px;">

            <div style="
                display:flex;
                justify-content:center;
                gap:15px;
                flex-wrap:wrap;
            ">

                <!-- HAPUS -->
                <button type="submit"
                        name="hapus"
                        style="
                        width:auto;
                        padding:14px 28px;
                        border:none;
                        border-radius:16px;
                        background:linear-gradient(135deg,#dc2626,#ef4444);
                        color:white;
                        font-weight:600;
                        cursor:pointer;
                        box-shadow:0 8px 20px rgba(239,68,68,0.25);
                        ">

                    <i class="fa-solid fa-trash"></i>
                    Ya, Hapus

                </button>

                <!-- BATAL -->
                <a href="produk.php"
                   class="btn-back-modern">

                    <i class="fa-solid fa-xmark"></i>
                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>