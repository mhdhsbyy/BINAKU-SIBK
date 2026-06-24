<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once __DIR__ . '/../../models/database.php';
require_once '../../controller/siswa.php';
require_once '../../controller/konseling.php';
require_once '../../controller/poin_pelanggaran.php';
require_once '../../controller/perkembangan_siswa.php';

$siswa = new Siswa();
$konseling = new Konseling();
$poinPelanggaran = new PoinPelanggaran();
$perkembangan = new PerkembanganSiswa();
$db = new Database();

$totalSiswa = $siswa->getTotalSiswa();
$totalKonseling = $konseling->getTotalKonseling();
$totalPelanggaran = $db->query("SELECT COUNT(DISTINCT siswa_id) AS jml FROM poin_pelanggaran")[0]['jml'] ?? 0;

// Statistik rata-rata nilai perkembangan
$avgSql = "
    SELECT 
        ROUND(AVG(nilai_kerapihan), 1) AS kerapihan,
        ROUND(AVG(nilai_kejujuran), 1) AS kejujuran,
        ROUND(AVG(nilai_disiplin), 1) AS disiplin,
        ROUND(AVG(nilai_tanggung_jawab), 1) AS tanggung_jawab,
        ROUND(AVG(nilai_toleransi), 1) AS toleransi,
        ROUND(AVG(nilai_kerjasama), 1) AS kerjasama,
        ROUND(AVG(nilai_sopansantun), 1) AS sopan_santun,
        ROUND(AVG(nilai_percayadiri), 1) AS percaya_diri
    FROM perkembangan_siswa
";
$avgData = $db->query($avgSql);

if ($avgData) {
    $avgData = $avgData[0];
} else {
    $avgData = [
        'kerapihan' => 0, 'kejujuran' => 0, 'disiplin' => 0,
        'tanggung_jawab' => 0, 'toleransi' => 0, 'kerjasama' => 0,
        'sopan_santun' => 0, 'percaya_diri' => 0
    ];
}

// Data 5 pelanggaran paling sering
$sqlTop = "
    SELECT p.nama_pelanggaran, COUNT(pp.id_poin) AS jumlah
    FROM poin_pelanggaran pp
    JOIN pelanggaran p ON p.id_pelanggaran = pp.pelanggaran_id
    GROUP BY pp.pelanggaran_id
    ORDER BY jumlah DESC
    LIMIT 5
";
$topData = $db->query($sqlTop) ?: [];
$topLabels = [];
$topValues = [];
foreach ($topData as $r) {
    $topLabels[] = $r['nama_pelanggaran'];
    $topValues[] = (int)$r['jumlah'];
}
$topLabelsJson = json_encode($topLabels);
$topValuesJson = json_encode($topValues);

// 5 konseling terbaru
$sqlLatest = "
    SELECT *
    FROM konseling
    ORDER BY tanggal_konseling DESC
    LIMIT 5
";
$latestKonseling = $db->query($sqlLatest) ?: [];

// Helper kelas badge
function kelasBadge($kelas) {
    $g = strtoupper(trim($kelas));
    $cls = 'badge-kelas-x';
    if (strpos($g, 'XII') === 0) $cls = 'badge-kelas-xii';
    elseif (strpos($g, 'XI') === 0) $cls = 'badge-kelas-xi';
    return '<span class="badge-kelas ' . $cls . '">' . htmlspecialchars($kelas) . '</span>';
}

function e($v) {
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

function tanggalIndonesia($tanggal) {
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

$activePage = 'dashboard';

$hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$tanggalSekarang = $hariIndo[date('w')] . ', ' . tanggalIndonesia(date('Y-m-d'));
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
            background: #f0f4f8;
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
            color: #000000;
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
            background: linear-gradient(135deg, #4b5563, #9ca3af);
        }

        .pink {
            background: linear-gradient(135deg, #003c8c, #3b82f6);
        }

        .orange {
            background: linear-gradient(135deg, #b91c1c, #ef4444);
        }

        /* SECTION */
        .section {
            margin-top: 35px;
        }

        .section h2 {
            font-size: 18px;
            margin-bottom: 15px;
            font-weight: 600;
            color: #000000;
        }

        /* CHART */
        .chart-box {
            background: #ffffff;
            padding: 20px 20px 15px;
            border-radius: 18px;
            height: 300px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .chart-title {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 10px;
            color: #1f2937;
            flex-shrink: 0;
        }

        .chart-wrap {
            flex: 1;
            position: relative;
            min-height: 0;
        }

        .chart-wrap canvas {
            width: 100% !important;
            height: 100% !important;
        }

        /* TABLE */
        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border-radius: 18px;
            position: relative;
        }

        table {
            width: 100%;
            min-width: 735px;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border-radius: 18px;
            overflow: hidden;
            table-layout: fixed;
        }

        table thead {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: #ffffff;
        }

        table th {
            padding: 14px 12px;
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
            white-space: nowrap;
        }

        table th:not(:last-child),
        table td:not(:last-child) {
            border-right: 1px solid rgba(0, 0, 0, 0.08);
        }

        table td {
            padding: 14px 12px;
            font-size: 13px;
            vertical-align: middle;
            text-align: center;
            color: #374151;
        }

        table th:nth-child(1),
        table td:nth-child(1) {
            width: 55px;
        }

        table th:nth-child(2),
        table td:nth-child(2) {
            width: 280px;
        }

        table td:nth-child(2) {
            text-align: left;
        }

        table th:nth-child(3),
        table td:nth-child(3) {
            width: 100px;
        }

        table th:nth-child(4),
        table td:nth-child(4) {
            width: 120px;
        }

        table th:nth-child(5),
        table td:nth-child(5) {
            width: auto;
            max-width: 180px;
        }

        table td:nth-child(5) {
            text-align: left;
        }

        table tbody tr:not(:last-child) td {
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        table tbody tr:hover {
            background: #f8fafc;
        }

        .td-limit {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @media (max-width: 1100px) {
            .card-grid {
                grid-template-columns: 1fr;
            }
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }

        .peserta-list {
            margin: 0;
            padding-left: 18px;
        }

        .peserta-list li {
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .badge-kelas {
            font-size: 12px;
            font-weight: 500;
            color: #374151;
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">

        <div class="header-text">
            <h1>Dashboard</h1>
            <div class="date-text" id="clockDisplay"><?= $tanggalSekarang ?></div>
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
                    <div class="text-value"><?= $totalKonseling ?></div>
                </div>
            </div>

            <div class="card">
                <i class="fa-solid fa-triangle-exclamation orange"></i>
                <div>
                    <div class="text-title">Catatan Pelanggaran</div>
                    <div class="text-value"><?= $totalPelanggaran ?></div>
                </div>
            </div>

        </div>

        <div class="section">
            <h2>Statistik Konseling</h2>
            <div class="chart-grid">
                <div class="chart-box">
                    <div class="chart-title">5 Pelanggaran Paling Sering Dilakukan</div>
                    <div class="chart-wrap">
                        <canvas id="topPelaChart"></canvas>
                    </div>
                </div>
                <div class="chart-box">
                    <div class="chart-title">Rata-rata Nilai Perkembangan Siswa</div>
                    <div class="chart-wrap">
                        <canvas id="perkembanganChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="section">
            <h2>5 Catatan Konseling Terbaru</h2>
            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Tanggal</th>
                        <th>Kasus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($latestKonseling): $no = 1; ?>
                        <?php foreach ($latestKonseling as $k):
                            $peserta = $konseling->getSiswaByKonselingId($k['id_konseling']);
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <ul class="peserta-list">
                                        <?php foreach ($peserta as $p): ?>
                                            <li><?= e($p['nama']) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                                <td>
                                    <?php foreach ($peserta as $p): ?>
                                        <div style="margin-bottom:5px;"><?= kelasBadge($p['kelas']) ?></div>
                                    <?php endforeach; ?>
                                </td>
                                <td><?= tanggalIndonesia($k['tanggal_konseling']) ?></td>
                                <td class="td-limit"><?= e($k['kasus']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="padding:20px;color:#999;">Belum ada data konseling</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // 5 Pelanggaran Paling Sering
        new Chart(document.getElementById('topPelaChart'), {
            type: 'bar',
            data: {
                labels: <?= $topLabelsJson ?>,
                datasets: [{
                    label: 'Jumlah',
                    data: <?= $topValuesJson ?>,
                    backgroundColor: [
                        'rgba(0, 60, 140, 0.85)',
                        'rgba(0, 80, 110, 0.75)',
                        'rgba(0, 100, 85, 0.6)',
                        'rgba(0, 100, 65, 0.45)',
                        'rgba(0, 90, 50, 0.25)'
                    ],
                    borderRadius: 6,
                    barPercentage: 0.55
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { size: 11 } },
                        grid: { color: '#f0f0f0' }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { font: { size: 11 } }
                    }
                }
            }
        });

        // Rata-rata Nilai Perkembangan Siswa
        new Chart(document.getElementById('perkembanganChart'), {
            type: 'radar',
            data: {
                labels: ['Kerapihan', 'Kejujuran', 'Disiplin', 'Tanggung Jawab', 'Toleransi', 'Kerjasama', 'Sopan Santun', 'Percaya Diri'],
                datasets: [{
                    label: 'Rata-rata',
                    data: [
                        <?= ($avgData['kerapihan'] ?? 0) ?>,
                        <?= ($avgData['kejujuran'] ?? 0) ?>,
                        <?= ($avgData['disiplin'] ?? 0) ?>,
                        <?= ($avgData['tanggung_jawab'] ?? 0) ?>,
                        <?= ($avgData['toleransi'] ?? 0) ?>,
                        <?= ($avgData['kerjasama'] ?? 0) ?>,
                        <?= ($avgData['sopan_santun'] ?? 0) ?>,
                        <?= ($avgData['percaya_diri'] ?? 0) ?>
                    ],
                    backgroundColor: 'rgba(0, 60, 140, 0.1)',
                    borderColor: '#003c8c',
                    borderWidth: 2,
                    pointBackgroundColor: '#003c8c',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    r: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            stepSize: 20,
                            font: { size: 10 },
                            backdropColor: 'transparent'
                        },
                        grid: { color: '#e5e7eb' },
                        pointLabels: {
                            font: { size: 11, weight: '500' }
                        }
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

            // Jam realtime
            function updateClock() {
                const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                const now = new Date();
                const jam = String(now.getHours()).padStart(2, '0');
                const menit = String(now.getMinutes()).padStart(2, '0');
                const detik = String(now.getSeconds()).padStart(2, '0');
                document.getElementById('clockDisplay').textContent =
                    hari[now.getDay()] + ', ' + now.getDate() + ' ' + bulan[now.getMonth()] + ' ' + now.getFullYear() +
                    ' ' + jam + ':' + menit + ':' + detik;
            }
            updateClock();
            setInterval(updateClock, 1000);

        });
    </script>

</body>

</html>