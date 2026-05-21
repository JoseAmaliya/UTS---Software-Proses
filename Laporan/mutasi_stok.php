<?php
include '../config/koneksi.php';

// Query mutasi stok
$sql = "
SELECT
    t_log_stok.*,
    m_produk.nama_produk

FROM t_log_stok

INNER JOIN m_produk
ON t_log_stok.id_produk = m_produk.id_produk

ORDER BY t_log_stok.id_log DESC
";

$stmt = $pdo->query($sql);

$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>

    <title>Mutasi Stok</title>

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

                    <i class="fa-solid fa-warehouse"></i>
                    Mutasi Stok

                </h2>

                <p style="color:#b76e79;">

                    Riwayat stok masuk dan keluar produk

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

                <th>Produk</th>
                <th>Jumlah</th>
                <th>Tipe</th>
                <th>Keterangan</th>
                <th>Waktu</th>

            </tr>

            <?php if(count($data) > 0): ?>

                <?php foreach($data as $row): ?>

                <tr>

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

                            <?= $row['jumlah']; ?>

                        </span>

                    </td>

                    <td>

                        <?php if($row['tipe'] == 'Masuk'): ?>

                            <span style="
                                background:#dcfce7;
                                color:#166534;
                                padding:8px 14px;
                                border-radius:12px;
                                font-size:13px;
                                font-weight:600;
                            ">

                                📥 Stok Masuk

                            </span>

                        <?php else: ?>

                            <span style="
                                background:#fee2e2;
                                color:#991b1b;
                                padding:8px 14px;
                                border-radius:12px;
                                font-size:13px;
                                font-weight:600;
                            ">

                                📤 Stok Keluar

                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <span style="color:#666;">

                            <?= $row['keterangan']; ?>

                        </span>

                    </td>

                    <td>

                        <span style="
                            background:#ffe4ec;
                            padding:8px 12px;
                            border-radius:10px;
                            color:#b76e79;
                            font-size:13px;
                            font-weight:600;
                        ">

                            <i class="fa-regular fa-clock"></i>

                            <?= $row['waktu_log']; ?>

                        </span>

                    </td>

                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="5"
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

                            Belum Ada Mutasi Stok

                        </h3>

                        <p style="color:#999;">

                            Data mutasi stok masih kosong

                        </p>

                    </td>

                </tr>

            <?php endif; ?>

        </table>

    </div>

</div>

</body>
</html>