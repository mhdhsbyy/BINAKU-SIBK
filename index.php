<?php 
require_once 'auth/login.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $log = new Login();
    $log->login();
}

?>
<!DOCTYPE html>
<html lang="id">    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SI Bimbingan Konseling</title>

    <!-- FONTS & ICON -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #000000ff;
            --bg: #f3f5ff;
            --text: #333;
            --box: white;
        }

        body {
            margin: 0;
            padding: 0;
            background: var(--bg);
            font-family: "Poppins", sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: radial-gradient(circle, #ff3401ff, #000000ff);
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            background: var(--box);
            padding: 40px 35px;
            border-radius: 18px;
            box-shadow: 0 6px 22px rgba(0,0,0,.08);
            animation: fade .3s ease;
        }

        @keyframes fade {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            text-align: center;
        }

        h1 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 28px;
            text-align: center;
            color: var(--text);
        }

        label {
            font-size: 14px;
            display: block;
            font-weight: 500;
            color: #444;
        }

        input {
            width: 100%;
            padding: 13px 15px;
            border-radius: 12px;
            border: 2px solid transparent;
            background: #f2f2f2ff;
            margin-top: 6px;
            margin-bottom: 18px;
            font-size: 14px;
            transition: .25s;
        }

        input:focus {
            border-color: var(--primary);
            background: white;
            outline: none;
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 5px;
            transition: .25s;
        }

        button:hover {
            transform: translateY(-2px);
            opacity: .9;
        }

        .subtitle {
            margin-top: -10px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 13px;
            opacity: .7;
        }

        .input-icon {
            position: relative;
            max-width: 385px;
        }

        .input-icon i {
            position: absolute;
            right: 0px;
            top: 52%;
            transform: translateY(-50%);
            color: #888;
        }

        img {
            width: 50px;
            height: 50px;
        }

    </style>
</head>

<body>

    <form method="POST" class="login-wrapper">

        <div class="header">
            <img src="src/assets/images/logo_ma.png" alt="logo">
             <h1>&nbsp;SI Bimbingan Konseling</h1>
        </div>
       

        <div class="subtitle">Silakan login untuk melanjutkan</div>

        <div class="input-icon">
            <label for="username">Username</label>
            <input type="text" name="username" placeholder="ahmadmustopa" required>
            <i class="fa-solid fa-envelope"></i>
        </div>

        <div class="input-icon">
            <label for="password">Password</label>
            <input type="password" name="password" placeholder="••••••••" required>
            <i class="fa-solid fa-lock"></i>
        </div>

        <button type="submit">
            <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>

    </form>
</body>
</html>
