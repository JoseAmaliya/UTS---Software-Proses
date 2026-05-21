<?php
session_start();

include '../config/koneksi.php';

// Jika keranjang kosong
if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){

    die("Keranjang masih kosong");

}

$bayar = $_POST['bayar'];

$total = 0;

// Hitung total transaksi
foreach($_SESSION['cart'] as $item){

    $total += $item['subtotal'];

}

// Validasi pembayaran
if($bayar < $total){

    die("Uang pembayaran kurang");

}

try{

    // Mulai transaksi database
    $pdo->beginTransaction();

    // Generate nomor nota
    $nomor_nota = "PJN" . date("YmdHis");

    date_default_timezone_set('Asia/Jakarta');

    $tanggal = date("Y-m-d H:i:s");

    $id_user = $_SESSION['id_user'];

    // Simpan penjualan
    $sql = "
    INSERT INTO t_penjualan
    (
        nomor_nota,
        tgl_transaksi,
        total_bayar,
        id_user
    )
    VALUES (?,?,?,?)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([

        $nomor_nota,
        $tanggal,
        $total,
        $id_user

    ]);

    // Ambil ID penjualan terakhir
    $id_penjualan = $pdo->lastInsertId();

    // Simpan detail transaksi
    foreach($_SESSION['cart'] as $item){

        // Detail penjualan
        $detail = "
        INSERT INTO t_penjualan_detail
        (
            id_penjualan,
            id_produk,
            qty,
            subtotal
        )
        VALUES (?,?,?,?)
        ";

        $stmt = $pdo->prepare($detail);

        $stmt->execute([

            $id_penjualan,
            $item['id_produk'],
            $item['qty'],
            $item['subtotal']

        ]);

        // Update stok
        $update = "
        UPDATE m_produk
        SET stok = stok - ?
        WHERE id_produk = ?
        ";

        $stmt = $pdo->prepare($update);

        $stmt->execute([

            $item['qty'],
            $item['id_produk']

        ]);

        // Log stok
        $log = "
        INSERT INTO t_log_stok
        (
            id_produk,
            jumlah,
            tipe,
            keterangan
        )
        VALUES (?,?,?,?)
        ";

        $stmt = $pdo->prepare($log);

        $stmt->execute([

            $item['id_produk'],
            $item['qty'],
            'Keluar',
            'Penjualan Nota '.$nomor_nota

        ]);

    }

    // Commit database
    $pdo->commit();

    // Hitung kembalian
    $kembalian = $bayar - $total;

    // Hapus cart
    unset($_SESSION['cart']);

}catch(Exception $e){

    $pdo->rollBack();

    die("Transaksi gagal : " . $e->getMessage());

}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Transaksi Berhasil</title>

    <!-- CSS -->
    <link rel="stylesheet"
    href="../assets/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="container">

    <div class="card"
         style="
         max-width:700px;
         margin:auto;
         ">

        <!-- ICON -->
        <div style="
            text-align:center;
            margin-bottom:20px;
        ">

            <div style="
                width:100px;
                height:100px;
                background:linear-gradient(135deg,#ff5c8a,#ff7aa2);
                margin:auto;
                border-radius:50%;
                display:flex;
                align-items:center;
                justify-content:center;
                color:white;
                font-size:45px;
                box-shadow:0 10px 30px rgba(255,92,138,0.3);
            ">

                <i class="fa-solid fa-check"></i>

            </div>

        </div>

        <!-- TITLE -->
        <h1 style="
            text-align:center;
            margin-bottom:10px;
        ">

            Transaksi Berhasil

        </h1>

        <p style="
            text-align:center;
            color:gray;
            margin-bottom:30px;
        ">

            Pembayaran berhasil diproses

        </p>

        <!-- DETAIL -->
        <div class="nota-info">

            <p>

                <span>No Nota</span>

                <span>
                    <?= $nomor_nota; ?>
                </span>

            </p>

            <p>

                <span>Tanggal</span>

                <span>
                    <?= date('d-m-Y H:i:s'); ?>
                </span>

            </p>

            <p class="total">

                <span>Total Bayar</span>

                <span>

                    Rp
                    <?= number_format($total,0,',','.'); ?>

                </span>

            </p>

            <p>

                <span>Uang Bayar</span>

                <span>

                    Rp
                    <?= number_format($bayar,0,',','.'); ?>

                </span>

            </p>

            <p>

                <span>Kembalian</span>

                <span style="
                    color:#16a34a;
                    font-weight:bold;
                ">

                    Rp
                    <?= number_format($kembalian,0,',','.'); ?>

                </span>

            </p>

        </div>

        <!-- BUTTON -->
        <div class="btn-area">

            <button onclick="window.print()"
                    class="btn btn-print">

                <i class="fa-solid fa-print"></i>
                Print Nota

            </button>

            <a href="kasir.php"
               class="btn btn-back">

                <i class="fa-solid fa-rotate-right"></i>
                Transaksi Lagi

            </a>

        </div>

    </div>

</div>

</body>
</html>