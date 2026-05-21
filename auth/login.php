<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login TokoKu</title>

    <!-- GOOGLE FONT -->
    <link rel="preconnect"
    href="https://fonts.googleapis.com">

    <link rel="preconnect"
    href="https://fonts.gstatic.com"
    crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet"
    href="../assets/css/style.css">

    <style>

        body.login-page{

            margin:0;
            padding:0;

            min-height:100vh;

            display:flex;
            justify-content:center;
            align-items:center;

            font-family:'Poppins',sans-serif;

            background:
            linear-gradient(
            135deg,
            #ffd6e7,
            #ffc2d1,
            #ffeef5
            );

            overflow:hidden;
        }

        .login-box{

            width:400px;

            background:
            rgba(255,255,255,0.25);

            backdrop-filter:blur(18px);

            border:
            1px solid rgba(255,255,255,0.3);

            border-radius:30px;

            padding:40px;

            box-shadow:
            0 10px 40px rgba(255,105,135,0.2);

            position:relative;
        }

        .login-logo{

            width:90px;
            height:90px;

            margin:auto;

            border-radius:50%;

            background:
            linear-gradient(
            135deg,
            #ff5c8a,
            #ff8fab
            );

            display:flex;
            justify-content:center;
            align-items:center;

            font-size:35px;
            color:white;

            margin-bottom:20px;

            box-shadow:
            0 8px 20px rgba(255,92,138,0.3);
        }

        .login-box h2{

            text-align:center;
            color:#7a284b;

            margin-bottom:10px;

            font-size:30px;
        }

        .subtitle{

            text-align:center;
            color:#8b5d6b;

            margin-bottom:30px;

            font-size:14px;
        }

        .input-group{

            position:relative;
            margin-bottom:20px;
        }

        .input-group i{

            position:absolute;

            top:17px;
            left:15px;

            color:#ff5c8a;
        }

        .input-group input{

            width:100%;

            padding:14px 14px 14px 45px;

            border:none;

            border-radius:16px;

            background:white;

            outline:none;

            font-size:14px;

            box-sizing:border-box;
        }

        .input-group input:focus{

            box-shadow:
            0 0 0 4px rgba(255,92,138,0.15);
        }

        .btn-login{

            width:100%;

            padding:14px;

            border:none;

            border-radius:16px;

            background:
            linear-gradient(
            135deg,
            #ff5c8a,
            #ff7aa2
            );

            color:white;

            font-size:15px;
            font-weight:600;

            cursor:pointer;

            transition:0.3s;
        }

        .btn-login:hover{

            transform:translateY(-3px);

            box-shadow:
            0 10px 20px rgba(255,92,138,0.25);
        }

        .footer{

            text-align:center;

            margin-top:20px;

            color:#8b5d6b;

            font-size:13px;
        }

    </style>

</head>

<body class="login-page">

<div class="login-box">

    <!-- LOGO -->
    <div class="login-logo">

        <i class="fa-solid fa-cash-register"></i>

    </div>

    <h2>TokoKu</h2>

    <p class="subtitle">

        Sistem Informasi Kasir TokoKu

    </p>

    <!-- FORM -->
    <form action="proses_login.php"
          method="POST">

        <div class="input-group">

            <i class="fa-solid fa-user"></i>

            <input type="text"
                   name="username"
                   placeholder="Masukkan Username"
                   required>

        </div>

        <div class="input-group">

            <i class="fa-solid fa-lock"></i>

            <input type="password"
                   name="password"
                   placeholder="Masukkan Password"
                   required>

        </div>

        <button type="submit"
                class="btn-login">

            <i class="fa-solid fa-right-to-bracket"></i>
            LOGIN

        </button>

    </form>

    <div class="footer">

        © 2026 SI-KASIR

    </div>

</div>

</body>
</html>