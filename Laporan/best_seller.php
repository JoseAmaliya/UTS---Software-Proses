<?php
include '../config/koneksi.php';

// Query best seller
$sql = "
SELECT
    m_produk.nama_produk,
    SUM(t_penjualan_detail.qty) AS total_terjual

FROM t_penjualan_detail

INNER JOIN m_produk
ON t_penjualan_detail.id_produk = m_produk.id_produk

GROUP BY m_produk.nama_produk

ORDER BY total_terjual DESC
";

$stmt = $pdo->query($sql);

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

    <title>Best Seller</title>

    <!-- CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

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

                <h2 style="margin-bottom:5px;">

                    <i class="fa-solid fa-fire"></i>
                    Produk Best Seller

                </h2>

                <p style="color:#b76e79;">

                    Produk yang paling banyak terjual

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

                <th>Ranking</th>
                <th>Nama Produk</th>
                <th>Total Terjual</th>

            </tr>

            <?php if(count($data) > 0): ?>

                <?php $no = 1; ?>

                <?php foreach($data as $row): ?>

                <tr>

                    <td>

                        <?php if($no == 1): ?>

                            <span style="
                                background:#ffe082;
                                color:#8d6e63;
                                padding:8px 14px;
                                border-radius:12px;
                                font-weight:bold;
                            ">
                                🥇 #<?= $no; ?>
                            </span>

                        <?php elseif($no == 2): ?>

                            <span style="
                                background:#e0e0e0;
                                color:#616161;
                                padding:8px 14px;
                                border-radius:12px;
                                font-weight:bold;
                            ">
                                🥈 #<?= $no; ?>
                            </span>

                        <?php elseif($no == 3): ?>

                            <span style="
                                background:#ffccbc;
                                color:#6d4c41;
                                padding:8px 14px;
                                border-radius:12px;
                                font-weight:bold;
                            ">
                                🥉 #<?= $no; ?>
                            </span>

                        <?php else: ?>

                            <span style="
                                background:#ffe4ec;
                                color:#d63384;
                                padding:8px 14px;
                                border-radius:12px;
                                font-weight:bold;
                            ">
                                #<?= $no; ?>
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <b style="color:#d63384;">

                            <?= $row['nama_produk']; ?>

                        </b>

                    </td>

                    <td>

                        <span style="
                            background:#fff0f6;
                            padding:8px 14px;
                            border-radius:12px;
                            color:#ff5c8a;
                            font-weight:bold;
                        ">

                            🔥
                            <?= $row['total_terjual']; ?>
                            Terjual

                        </span>

                    </td>

                </tr>

                <?php $no++; ?>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="3"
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

                            <i class="fa-solid fa-box-open"></i>

                        </div>

                        <h3 style="margin-bottom:10px;">

                            Belum Ada Penjualan

                        </h3>

                        <p style="color:#999;">

                            Data best seller masih kosong

                        </p>

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>