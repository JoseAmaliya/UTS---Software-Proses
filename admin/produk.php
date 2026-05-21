<?php
include '../config/koneksi.php';

$sql = "SELECT * FROM m_produk ORDER BY id_produk DESC";
$stmt = $pdo->query($sql);
$produk = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Data Produk</title>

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

/* DASHBOARD */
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
    flex:1;
    padding:30px;
}

/* TOP */
.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.top h1{
    font-size:32px;
}

.top p{
    color:#777;
    margin-top:5px;
}

.btn-add{
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    padding:12px 20px;
    border-radius:14px;
    color:white;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
    box-shadow:0 8px 20px rgba(255,77,141,0.3);
}

.btn-add:hover{
    transform:translateY(-2px);
}

/* CARDS */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
    margin-bottom:30px;
}

.card{
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(10px);
    border-radius:22px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card h2{
    font-size:35px;
    margin-bottom:10px;
    color:#ff4d8d;
}

.card p{
    color:#666;
}

/* TABLE */
.table-box{
    background:rgba(255,255,255,0.7);
    backdrop-filter:blur(10px);
    border-radius:22px;
    padding:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    padding:16px;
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

/* PRODUCT */
.product{
    display:flex;
    align-items:center;
    gap:15px;
}

.icon-box{
    width:45px;
    height:45px;
    border-radius:12px;
    background:linear-gradient(135deg,#ff4d8d,#ff7eb3);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-size:18px;
}

/* BADGE */
.badge{
    padding:7px 12px;
    border-radius:999px;
    font-size:12px;
    font-weight:600;
}

.green{
    background:#d1fae5;
    color:#059669;
}

.red{
    background:#fee2e2;
    color:#dc2626;
}

/* ACTION */
.action{
    display:flex;
    gap:10px;
}

.btn-action{
    width:38px;
    height:38px;
    border-radius:10px;
    display:flex;
    align-items:center;
    justify-content:center;
    text-decoration:none;
    transition:0.3s;
}

.edit{
    background:#e0e7ff;
    color:#4338ca;
}

.delete{
    background:#fee2e2;
    color:#dc2626;
}

.btn-action:hover{
    transform:scale(1.1);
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
    }

    .top{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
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

        <div class="top">

            <div>
                <h1>Data Produk</h1>
            </div>

            <a href="tambah_produk.php" class="btn-add">
                <i class="fa-solid fa-plus"></i> Tambah Produk
            </a>

        </div>

        <!-- CARDS -->
        <div class="cards">

            <div class="card">
                <h2><?= count($produk); ?></h2>
                <p>Total Produk</p>
            </div>

            <div class="card">
                <h2><?= array_sum(array_column($produk,'stok')); ?></h2>
                <p>Total Stok</p>
            </div>

            <div class="card">
                <h2><?= count(array_filter($produk,function($p){
                    return $p['stok'] > 10;
                })); ?></h2>
                <p>Stok Aman</p>
            </div>

        </div>

        <!-- TABLE -->
        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($produk as $row): ?>

                    <tr>

                        <td>
                            #<?= $row['id_produk']; ?>
                        </td>

                        <td>

                            <div class="product">

                                <div class="icon-box">
                                    <i class="fa-solid fa-box"></i>
                                </div>

                                <div>
                                    <b><?= $row['nama_produk']; ?></b>
                                    <br>
                                    <small style="color:#888;">
                                        Elektronik
                                    </small>
                                </div>

                            </div>

                        </td>

                        <td>
                            Rp <?= number_format($row['harga_jual'],0,',','.'); ?>
                        </td>

                        <td>

                            <?php if($row['stok'] > 10): ?>

                                <span class="badge green">
                                    Stok Aman
                                </span>

                            <?php else: ?>

                                <span class="badge red">
                                    Stok Rendah
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <div class="action">

                                <a href="edit_produk.php?id=<?= $row['id_produk']; ?>"
                                   class="btn-action edit">

                                    <i class="fa-solid fa-pen"></i>

                                </a>

                                <a href="hapus_produk.php?id=<?= $row['id_produk']; ?>"
                                   class="btn-action delete"
                                   onclick="return confirm('Yakin hapus produk?')">

                                    <i class="fa-solid fa-trash"></i>

                                </a>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>