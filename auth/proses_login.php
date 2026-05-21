<?php
session_start();

include '../config/koneksi.php';

// Jika form login dikirim
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Ambil data user
    $sql = "
    SELECT * FROM m_user
    WHERE username = ?
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([$username]);

    $user = $stmt->fetch();

    // Jika user ditemukan
    if($user){

        // Cek password hash
        if(password_verify($password, $user['password'])){

            // Simpan session
            $_SESSION['id_user']  = $user['id_user'];
            $_SESSION['username'] = $user['username'];

            // Simpan role jika ada
            $_SESSION['role'] = $user['role'] ?? 'admin';

            // Redirect dashboard
            header("Location: ../admin/dashboard.php");
            exit;

        }else{

            $error = "Password salah!";

        }

    }else{

        $error = "Username tidak ditemukan!";

    }

}else{

    header("Location: login.php");
    exit;

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Status Login</title>

    <!-- CSS -->
    <link rel="stylesheet"
          href="../assets/css/style.css">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body class="bg-soft">

<div class="container">

    <div class="form-card"
         style="
         max-width:500px;
         margin:80px auto;
         text-align:center;
         ">

        <?php if(isset($error)): ?>

            <!-- LOGIN GAGAL -->
            <div class="form-icon"
                 style="
                 background:linear-gradient(135deg,#ef4444,#f87171);
                 ">

                <i class="fa-solid fa-circle-xmark"></i>

            </div>

            <h2 style="
                color:#dc2626;
                margin-top:15px;
            ">

                Login Gagal

            </h2>

            <p class="subtitle">

                <?= htmlspecialchars($error); ?>

            </p>

            <br>

            <a href="login.php"
               class="btn-back-modern">

                <i class="fa-solid fa-arrow-left"></i>
                Kembali Login

            </a>

        <?php endif; ?>

    </div>

</div>

</body>
</html>