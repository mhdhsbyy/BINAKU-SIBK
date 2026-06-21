<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/siswa.php';

$siswa = new Siswa();
$totalSiswa = $siswa->getTotalSiswa();

$activePage = 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SI Bimbingan Konseling</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../src/style/sidebar.css">

    <style>
        * {
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f5f6fa;
            color: #1f2937;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 270px;
            padding: 35px;
            width: calc(100% - 270px);
            min-height: 100vh;
        }

        .header-text h1 {
            font-size: 26px;
            font-weight: 700;
            margin: 0;
        }

        .date-text {
            font-size: 13px;
            opacity: .6;
            margin-top: 6px;
            margin-bottom: 20px;
        }

        .welcome-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 25px;
            font-size: 15px;
            font-weight: 500;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        /* CARD WRAPPER */
        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        /* CARD */
        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: .25s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
        }

        .card i {
            width: 58px;
            height: 58px;
            padding: 0;
            font-size: 20px;
            border-radius: 14px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .text-title {
            font-size: 14px;
            opacity: .7;
        }

        .text-value {
            font-size: 22px;
            font-weight: 700;
            margin-top: 3px;
        }

        .purple {
            background: #4d4c4cff;
        }

        .pink {
            background: #6fabffff;
        }

        .orange {
            background: #ff4343ff;
        }

        /* SECTION */
        .section {
            margin-top: 35px;
        }

        .section h2 {
            font-size: 18px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        /* CHART */
        .chart-box {
            background: #ffffff;
            padding: 25px;
            border-radius: 18px;
            height: 250px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        /* TABLE */
        table {
            width: 100%;
            border-collapse: collapse;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        table thead {
            background: #4d4c4cff;
            color: #ffffff;
        }

        table th,
        table td {
            padding: 14px;
            font-size: 14px;
        }

        table tbody tr:hover {
            background: #f0eeff;
        }

        @media (max-width: 1100px) {
            .card-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">

        <div class="header-text">
            <h1>Dashboard</h1>
            <div class="date-text">Senin, 21 Desember 2025</div>
        </div>

        <div class="welcome-box">
            Selamat datang, <b><?= htmlspecialchars($_SESSION['username']) ?></b>! Semoga harimu menyenangkan ✨
        </div>

        <div class="card-grid">

            <div class="card">
                <i class="fa-solid fa-user-group purple"></i>
                <div>
                    <div class="text-title">Total Siswa</div>
                    <div class="text-value"><?= $totalSiswa ?></div>
                </div>
            </div>

            <div class="card">
                <i class="fa-solid fa-clipboard pink"></i>
                <div>
                    <div class="text-title">Catatan Konseling</div>
                    <div class="text-value">48</div>
                </div>
            </div>

            <div class="card">
                <i class="fa-solid fa-triangle-exclamation orange"></i>
                <div>
                    <div class="text-title">Catatan Pelanggaran</div>
                    <div class="text-value">23</div>
                </div>
            </div>

        </div>

        <div class="section">
            <h2>Statistik Perkembangan Siswa</h2>
            <div class="chart-box">
                <canvas id="growthChart"></canvas>
            </div>
        </div>

        <div class="section">
            <h2>5 Catatan Konseling Terbaru</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Topik</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Dewi Anisa</td>
                        <td>XI-IPA 2</td>
                        <td>20/12/2025</td>
                        <td>Perkembangan akademik</td>
                    </tr>
                    <tr>
                        <td>Riki Hanafi</td>
                        <td>X-IPS 1</td>
                        <td>20/12/2025</td>
                        <td>Kesulitan belajar</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('growthChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Jumlah perkembangan siswa',
                    data: [4, 8, 6, 12, 9, 15],
                    borderWidth: 3,
                    borderColor: '#000000',
                    backgroundColor: 'rgba(135, 10, 10, 0.2)',
                    tension: .25
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        document.addEventListener("DOMContentLoaded", function() {

            const btn = document.getElementById("sidebarCollapseBtn");

            if (!btn) return;

            if (localStorage.getItem("sidebarMini") === "yes") {
                document.body.classList.add("sidebar-mini");
            }

            btn.addEventListener("click", function() {

                document.body.classList.toggle("sidebar-mini");

                localStorage.setItem(
                    "sidebarMini",
                    document.body.classList.contains("sidebar-mini") ?
                    "yes" :
                    "no"
                );
            });

        });
    </script>

</body>

</html>