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
    <title>Login | BINAKU</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #003c8c 0%, #007a7a 50%, #005a3c 100%);
            padding: 20px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 80% 20%, rgba(255,255,255,0.08) 0%, transparent 50%),
                        radial-gradient(circle at 20% 80%, rgba(0,180,120,0.07) 0%, transparent 50%);
            pointer-events: none;
        }

        .card {
            background: #fff;
            border-radius: 24px;
            padding: 0;
            width: 100%;
            max-width: 780px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.35);
            display: flex;
            overflow: hidden;
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, #003c8c, #007a7a, #005a3c);
            z-index: 1;
        }

        .card .left {
            flex: 1;
            padding: 44px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: linear-gradient(135deg, #f8f9fb 0%, #edf6f4 100%);
            position: relative;
        }

        .card .left::after {
            content: '';
            position: absolute;
            right: 0; top: 10%; bottom: 10%;
            width: 1px;
            background: linear-gradient(to bottom, transparent, rgba(0,122,122,0.12), transparent);
        }

        .card .left .logo-row {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 24px;
        }

        .card .left .logo-row img {
            width: 110px;
            height: 110px;
            object-fit: contain;
            flex-shrink: 0;
        }

        .card .left .logo-row .brand {
            font-size: 12px;
            font-weight: 500;
            color: #6b7280;
            letter-spacing: 1.5px;
        }

        .card .left .logo-row .brand strong {
            display: block;
            font-size: 34px;
            font-weight: 700;
            letter-spacing: 0.5px;
            background: linear-gradient(135deg, #003c8c, #007a7a);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1.3;
        }

        .card .left .desc {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .card .left .feature-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .card .left .feature-list .item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            color: #4b5563;
        }

        .card .left .feature-list .item i {
            width: 20px;
            color: #007a7a;
            font-size: 13px;
            text-align: center;
        }

        .card .right {
            width: 340px;
            flex-shrink: 0;
            padding: 44px 34px 38px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .card .right .greeting {
            font-size: 15px;
            font-weight: 600;
            color: #007a7a;
            margin-bottom: 4px;
        }

        .card .right .sub {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 20px;
        }

        .card .right label {
            font-size: 13px;
            font-weight: 500;
            display: block;
            color: #374151;
            margin-bottom: 5px;
        }

        .card .right .input-group {
            margin-bottom: 14px;
        }

        .card .right .input-group .input-wrap {
            position: relative;
        }

        .card .right .input-group .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 15px;
        }

        .card .right .input-group input {
            width: 100%;
            padding: 11px 16px 11px 42px;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
            outline: none;
            transition: .25s;
        }

        .card .right .input-group input:focus {
            border-color: #007a7a;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0,122,122,0.12);
        }

        .card .right .btn-login {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            margin-top: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: #fff;
            transition: .3s;
        }

        .card .right .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,122,122,0.3);
        }

        .card .right .footer {
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            margin-top: 18px;
        }

        @media (max-width: 700px) {
            .card { flex-direction: column; max-width: 400px; }
            .card .left { padding: 32px 28px 16px; }
            .card .right {
                width: 100%;
                padding: 24px 28px 32px;
            }
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="left">
            <div class="logo-row">
                <img src="src/assets/images/lg_bk.png" alt="logo">
                <div class="brand">
                    <strong>BINAKU</strong>
                    Bimbingan Konselingku
                </div>
            </div>

            <div class="desc">
                Sistem informasi bimbingan konseling berbasis digital untuk memantau perkembangan siswa secara efektif dan terintegrasi.
            </div>

            <div class="feature-list">
                <div class="item"><i class="fa-solid fa-chart-line"></i> Pantau perkembangan karakter siswa</div>
                <div class="item"><i class="fa-solid fa-file-lines"></i> Catat setiap sesi bimbingan konseling</div>
                <div class="item"><i class="fa-solid fa-circle-exclamation"></i> Kelola poin dan catatan pelanggaran</div>
                <div class="item"><i class="fa-solid fa-users"></i> Kelola data siswa dengan mudah</div>
            </div>
        </div>

        <div class="right">
            <div class="greeting">Selamat Datang</div>
            <div class="sub">Silakan masuk ke akun Anda</div>

            <form method="POST">
                <div class="input-group">
                    <label>Username</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="username" placeholder="Masukkan username" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" placeholder="Masukkan password" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fa-solid fa-right-to-bracket"></i> Masuk
                </button>
            </form>

            <div class="footer">&copy; 2026 BINAKU &mdash; Bimbingan Konselingku</div>
        </div>
    </div>
</body>
</html>
