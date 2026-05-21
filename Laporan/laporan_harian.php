<?php
include '../config/koneksi.php';

// Query laporan harian
$sql = "
SELECT
    t_penjualan.nomor_nota,
    t_penjualan.tgl_transaksi,
    t_penjualan.total_bayar,
    m_user.username

FROM t_penjualan

INNER JOIN m_user
ON t_penjualan.id_user = m_user.id_user

ORDER BY t_penjualan.id_penjualan DESC
";

$stmt = $pdo->query($sql);

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

    <title>Laporan Harian</title>

    <!-- CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<div class="container">

    <body style="
    background:
    radial-gradient(circle at top left,#ffd6e7,#fff0f6),
    radial-gradient(circle at bottom right,#ffc2d1,#ffe4ec);
    min-height:100vh;
    font-family:'Poppins',sans-serif;
">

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

                <h2 style="margin-bottom:5px;">

                    <i class="fa-solid fa-chart-column"></i>
                    Laporan Harian

                </h2>

                <p style="color:#b76e79;">

                    Riwayat seluruh transaksi penjualan harian

                </p>

            </div>

            <a href="../admin/dashboard.php">

                <button type="button"
                        class="btn">

                    <i class="fa-solid fa-arrow-left"></i>
                    Dashboard

                </button>

            </a>

        </div>

    </div>

    <!-- TABLE -->
    <div class="card">

        <table>

            <tr>

                <th>No Nota</th>
                <th>Tanggal</th>
                <th>Total Bayar</th>
                <th>Kasir</th>

            </tr>

            <?php if(count($data) > 0): ?>

                <?php foreach($data as $row): ?>

                <tr>

                    <td>

                        <b style="color:#d63384;">

                            <?= $row['nomor_nota']; ?>

                        </b>

                    </td>

                    <td>

                        <i class="fa-regular fa-calendar"></i>

                        <?= $row['tgl_transaksi']; ?>

                    </td>

                    <td>

                        <span style="
                            color:#16a34a;
                            font-weight:bold;
                        ">

                            Rp
                            <?= number_format($row['total_bayar'],0,',','.'); ?>

                        </span>

                    </td>

                    <td>

                        <span style="
                            background:#ffe4ec;
                            padding:6px 12px;
                            border-radius:12px;
                            font-size:13px;
                            color:#d63384;
                            font-weight:600;
                        ">

                            <i class="fa-solid fa-user"></i>

                            <?= $row['username']; ?>

                        </span>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="4"
                        style="
                        text-align:center;
                        color:gray;
                        padding:40px;
                        ">

                        <div style="
                            font-size:70px;
                            color:#ffc2d1;
                            margin-bottom:15px;
                        ">

                            <i class="fa-solid fa-file-circle-xmark"></i>

                        </div>

                        <h3 style="margin-bottom:10px;">

                            Belum Ada Transaksi

                        </h3>

                        <p style="color:#999;">

                            Data laporan penjualan masih kosong

                        </p>

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>
