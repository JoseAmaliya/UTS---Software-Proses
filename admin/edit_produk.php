<?php
include '../config/koneksi.php';

// Ambil ID produk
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

// Proses update
if(isset($_POST['update'])){

    $nama_produk = trim($_POST['nama_produk']);
    $harga_jual = trim($_POST['harga_jual']);
    $stok        = trim($_POST['stok']);

    $update = "
    UPDATE m_produk
    SET
        nama_produk = ?,
        harga_jual = ?,
        stok = ?
    WHERE id_produk = ?
    ";

    $stmt = $pdo->prepare($update);

    $stmt->execute([
        $nama_produk,
        $harga_jual,
        $stok,
        $id
    ]);

    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Edit Produk</title>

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
                    margin-bottom:5px;
                    font-size:30px;
                    color:#d63384;
                ">

                    <i class="fa-solid fa-pen-to-square"></i>
                    Edit Produk

                </h2>

                <p style="
                    color:#b76e79;
                    font-size:14px;
                ">

                    Perbarui data produk pada sistem kasir

                </p>

            </div>

            <a href="produk.php"
               class="btn-back-modern">

                <i class="fa-solid fa-arrow-left"></i>
                Kembali

            </a>

        </div>

    </div>

    <!-- FORM -->
    <div class="form-card">

        <div class="form-icon">

            <i class="fa-solid fa-box-open"></i>

        </div>

        <h2>

            Update Produk

        </h2>

        <p class="subtitle">

            Silakan ubah data produk sesuai kebutuhan

        </p>

        <form method="POST">

            <!-- NAMA PRODUK -->
            <div class="input-group">

                <label>

                    Nama Produk

                </label>

                <input type="text"
                       name="nama_produk"
                       value="<?= htmlspecialchars($produk['nama_produk']); ?>"
                       required>

            </div>

            <!-- HARGA -->
            <div class="input-group">

                <label>

                    Harga Jual

                </label>

                <input type="number"
                       name="harga_jual"
                       value="<?= $produk['harga_jual']; ?>"
                       required>

            </div>

            <!-- STOK -->
            <div class="input-group">

                <label>

                    Stok Produk

                </label>

                <input type="number"
                       name="stok"
                       value="<?= $produk['stok']; ?>"
                       required>

            </div>

            <!-- BUTTON -->
            <button type="submit"
                    name="update"
                    class="btn-modern">

                <i class="fa-solid fa-floppy-disk"></i>
                Update Produk

            </button>

        </form>

    </div>

</div>

</body>
</html>