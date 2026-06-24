<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/poin_pelanggaran.php';
require_once __DIR__ . '/../../models/database.php';

$db = new Database();
$poinPelanggaran = new PoinPelanggaran();

$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$tglDari = $_GET['tgl_dari'] ?? '';

$filterWhere = '';
if ($tglDari) {
    $filterWhere = "AND pp.tanggal_pelanggaran = '$tglDari'";
}

$totalData = $db->query("
    SELECT COUNT(*) AS total FROM (
        SELECT siswa_id FROM poin_pelanggaran pp
        WHERE 1=1 $filterWhere
        GROUP BY siswa_id
    ) sub
");
$totalData = $totalData[0]['total'] ?? 0;
$totalPage = ceil($totalData / $limit);

$datas = $db->query("
    SELECT 
        siswa.id_siswa,
        siswa.nisn,
        siswa.nama,
        siswa.kelas,
        siswa.no_telp_ortu,
        MAX(pp.tanggal_pelanggaran) AS tanggal_terakhir,
        COALESCE(SUM(pelanggaran.poin), 0) AS total_poin
    FROM poin_pelanggaran pp
    JOIN siswa ON siswa.id_siswa = pp.siswa_id
    JOIN pelanggaran ON pelanggaran.id_pelanggaran = pp.pelanggaran_id
    WHERE 1=1 $filterWhere
    GROUP BY siswa.id_siswa
    ORDER BY total_poin DESC
    LIMIT $limit OFFSET $offset
");

$filterParams = '';
if ($tglDari) $filterParams .= '&tgl_dari=' . urlencode($tglDari);

$activePage = 'pelanggaran';

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function waUrl($noTelp, $pesan)
{
    $no = trim($noTelp);
    $no = preg_replace('/[^0-9]/', '', $no);
    if (substr($no, 0, 1) === '0') {
        $no = '62' . substr($no, 1);
    } elseif (substr($no, 0, 2) !== '62') {
        $no = '62' . $no;
    }
    return 'https://wa.me/' . $no . '?text=' . rawurlencode($pesan);
}

function getStatusPoin($total)
{
    if ($total >= 100) {
        return ['status' => 'Kritis', 'tindak_lanjut' => 'Rekomendasi Pengembalian kepada Orang Tua / Dikeluarkan Sesuai Keputusan Sekolah', 'class' => 'status-kritis'];
    } elseif ($total >= 76) {
        return ['status' => 'Berat', 'tindak_lanjut' => 'Surat Peringatan II dan Pembinaan Intensif', 'class' => 'status-berat'];
    } elseif ($total >= 51) {
        return ['status' => 'Waspada', 'tindak_lanjut' => 'Pemanggilan Orang Tua', 'class' => 'status-waspada'];
    } elseif ($total >= 26) {
        return ['status' => 'Perhatian', 'tindak_lanjut' => 'Surat Peringatan I', 'class' => 'status-perhatian'];
    } else {
        return ['status' => 'Aman', 'tindak_lanjut' => 'Teguran Lisan', 'class' => 'status-aman'];
    }
}

function tanggalIndonesia($tanggal)
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $pecah = explode('-', $tanggal);

    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

function kelasBadge($kelas)
{
    $grade = strtoupper(trim($kelas));
    if (strpos($grade, 'XII') === 0) {
        $cls = 'badge-kelas-xii';
    } elseif (strpos($grade, 'XI') === 0) {
        $cls = 'badge-kelas-xi';
    } else {
        $cls = 'badge-kelas-x';
    }
    return '<span class="badge-kelas ' . $cls . '">' . htmlspecialchars($kelas) . '</span>';
}

function kelasBadgeClass($kelas)
{
    $grade = strtoupper(trim($kelas));
    if (strpos($grade, 'XII') === 0) return 'badge-kelas-xii';
    if (strpos($grade, 'XI') === 0) return 'badge-kelas-xi';
    return 'badge-kelas-x';
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Poin Pelanggaran | SI Bimbingan Konseling</title>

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

        .sub-text {
            font-size: 13px;
            opacity: .6;
            margin-top: 6px;
            margin-bottom: 20px;
        }

        .card {
            background: #ffffff;
            padding: 25px;
            border-radius: 18px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .toolbar-left {
            flex: 1;
        }

        .toolbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f3f4f6;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid transparent;
            transition: .25s;
        }

        .search-box:focus-within {
            background: #ffffff;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, .12);
        }

        .search-box i {
            color: #6b7280;
        }

        .search-box input {
            flex: 1;
            border: none;
            background: transparent;
            font-size: 14px;
        }

        .search-box input:focus {
            outline: none;
        }

        .btn-tambah,
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s;
            white-space: nowrap;
        }

        .btn-tambah {
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: #ffffff;
        }

        .btn-tambah:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
        }

        .btn-secondary {
            background: #f3f4f6;
            color: #374151;
        }

        .btn-secondary:hover {
            background: #e5e7eb;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-group input[type="date"] {
            padding: 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
            outline: none;
            transition: .25s;
        }

        .filter-group input[type="date"]:focus {
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, .12);
        }

        .date-text-input {
            padding: 8px 36px 8px 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 13px;
            font-family: 'Poppins', sans-serif;
            background: #f9fafb;
            outline: none;
            cursor: pointer;
            transition: .25s;
            width: 150px;
        }

        .date-text-input:focus {
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, .12);
        }

        .date-icon {
            position: absolute;
            right: 10px;
            color: #6b7280;
            pointer-events: none;
            font-size: 14px;
        }

        .hidden-date {
            position: absolute;
            width: 1px;
            height: 1px;
            opacity: 0;
            pointer-events: none;
        }

        .btn-filter {
            padding: 8px 14px;
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .25s;
            font-family: 'Poppins', sans-serif;
        }

        .btn-filter:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
        }

        .btn-reset {
            padding: 8px 14px;
            background: #f3f4f6;
            color: #374151;
            font-family: 'Poppins', sans-serif;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .25s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-reset:hover {
            background: #e5e7eb;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            min-width: 900px;
            border-collapse: separate;
            border-spacing: 0;
            background: #ffffff;
            text-align: center;
        }

        table thead {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: #ffffff;
        }

        table th,
        table td {
            padding: 14px;
            font-size: 14px;
            vertical-align: middle;
        }

        table th:not(:last-child),
        table td:not(:last-child) {
            border-right: 1px solid rgba(0, 0, 0, 0.08);
        }

        table tbody tr:not(:last-child) td {
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
        }

        table tbody tr:hover {
            background: #f8fafc;
        }

        .text-left {
            text-align: left;
        }

        .badge-poin {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 700;
        }

        .badge-kelas {
            font-size: 12px;
            font-weight: 500;
            color: #374151;
        }

        .badge-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-aman {
            background: #ecfdf5;
            color: #065f46;
        }

        .status-perhatian {
            background: #eef2ff;
            color: #003c8c;
        }

        .status-waspada {
            background: #fffbeb;
            color: #b45309;
        }

        .status-berat {
            background: #fef2f2;
            color: #b91c1c;
        }

        .status-kritis {
            background: #fff1f2;
            color: #9f1239;
        }

        .detail-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #6b7280;
            font-size: 16px;
            padding: 0;
            transition: .2s;
        }

        .detail-btn:hover {
            color: #111827;
            transform: scale(1.15);
        }

        .wa-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #25d366;
            font-size: 18px;
            margin-left: 8px;
            transition: .2s;
        }

        .wa-btn:hover {
            color: #128c7e;
            transform: scale(1.2);
        }

        td i {
            cursor: pointer;
            margin: 0 6px;
            font-size: 16px;
            transition: .2s;
        }

        .empty-row {
            padding: 30px;
            color: #6b7280;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .page-btn {
            padding: 9px 13px;
            border-radius: 10px;
            background: #f3f4f6;
            color: #374151;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: .25s;
        }

        .page-btn:hover {
            background: #e5e7eb;
        }

        .page-btn.active {
            background: #003c8c;
            color: #ffffff;
        }

        @media (max-width: 1100px) {
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .toolbar-right {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-tambah,
            .btn-secondary {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

<?php include '../layouts/sidebar.php'; ?>

<div class="main">

    <div class="header-text">
        <h1>Poin Pelanggaran</h1>
        <div class="sub-text">Data riwayat pelanggaran dan poin siswa</div>
    </div>

    <div class="card">

        <div class="toolbar">
            <div class="toolbar-left">
                <div class="search-box">
                    <i class="fa-solid fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari siswa, kelas, pelanggaran, atau sanksi ...">
                </div>
            </div>

            <div class="toolbar-right" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                    <div class="filter-group">
                        <div style="position:relative;display:flex;align-items:center;">
                            <input type="text" id="tglText" class="date-text-input" readonly placeholder="Pilih tanggal" value="<?= $tglDari ? tanggalIndonesia($tglDari) : '' ?>">
                            <i class="fa-regular fa-calendar date-icon" id="tglIcon"></i>
                            <input type="date" id="tglFilter" class="hidden-date" value="<?= htmlspecialchars($tglDari) ?>">
                        </div>
                        <?php if ($tglDari): ?>
                            <a href="?" class="btn-reset"><i class="fa-solid fa-times"></i></a>
                        <?php endif; ?>
                    </div>

                <a class="btn-secondary" href="master_pelanggaran.php">
                    <i class="fa-solid fa-list-check"></i> Tambah Jenis
                </a>

                <a class="btn-tambah" href="form_poin_pelanggaran.php">
                    <i class="fa-solid fa-plus"></i> Catat Pelanggaran
                </a>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>NISN</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Total Poin</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                </thead>

                <tbody>
                        <?php if (empty($datas)): ?>
                            <tr>
                                <td colspan="8" class="empty-row">Belum ada data poin pelanggaran.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = $offset + 1; ?>
                            <?php foreach ($datas as $data): ?>
                                <?php
                                $statusData = getStatusPoin((int) $data['total_poin']);
                                ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= tanggalIndonesia($data['tanggal_terakhir']) ?></td>
                                    <td><?= e($data['nisn']) ?></td>
                                    <td class="text-left"><?= e($data['nama']) ?></td>
                                    <td>
                                        <span class="badge-kelas <?= kelasBadgeClass($data['kelas']) ?>"><?= e($data['kelas']) ?></span>
                                    </td>
                                    <td>
                                        <strong><?= $data['total_poin'] ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge-status <?= $statusData['class'] ?>">
                                            <?= $statusData['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="detail-btn"
                                            data-id="<?= $data['id_siswa'] ?>"
                                            data-nama="<?= e($data['nama']) ?>"
                                            data-nisn="<?= e($data['nisn']) ?>"
                                            data-kelas="<?= e($data['kelas']) ?>"
                                            data-total="<?= $data['total_poin'] ?>"
                                            data-status="<?= $statusData['status'] ?>"
                                            data-tindak="<?= e($statusData['tindak_lanjut']) ?>"
                                            data-notelepon="<?= e($data['no_telp_ortu'] ?? '') ?>">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <?php if ((int) $data['total_poin'] >= 51 && !empty($data['no_telp_ortu'])): ?>
                                            <?php
                                            $detailViolations = $poinPelanggaran->getPelanggaranBySiswaId($data['id_siswa']);
                                            $daftarPel = '';
                                            $noPel = 1;
                                            foreach ($detailViolations as $dv) {
                                                $tglFmt = tanggalIndonesia($dv['tanggal_pelanggaran']);
                                                $daftarPel .= "{$noPel}. {$tglFmt} - {$dv['nama_pelanggaran']} ({$dv['poin']} Poin)\n";
                                                $noPel++;
                                            }
                                            $waPesan = "Assalamu'alaikum Wr. Wb.\n\n"
                                                . "Yth. Orang Tua/Wali dari *" . $data['nama'] . "* (Kelas " . $data['kelas'] . ")\n\n"
                                                . "Kami sampaikan bahwa saat ini ananda *" . $data['nama'] . "* telah mengumpulkan poin pelanggaran sebesar *" . $data['total_poin'] . " Poin* "
                                                . "dengan status *" . $statusData['status'] . "*.\n\n"
                                                . "*Rincian Pelanggaran:*\n"
                                                . $daftarPel . "\n"
                                                . "*Sanksi yang diberikan:* " . $statusData['tindak_lanjut'] . "\n\n"
                                                . "Mohon kerjasamanya untuk membimbing putra/putri Bapak/Ibu agar lebih disiplin.\n\n"
                                                . "Terima kasih.\n"
                                                . "* BK Sekolah";
                                            $waUrl = waUrl($data['no_telp_ortu'], $waPesan);
                                            ?>
                                            <a class="wa-btn" href="<?= $waUrl ?>" target="_blank" title="Kirim laporan ke WhatsApp">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php $i++; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?><?= $filterParams ?>" class="page-btn">
                    <i class="fa-solid fa-chevron-left"></i> Prev
                </a>
            <?php endif; ?>

            <?php for ($p = 1; $p <= $totalPage; $p++): ?>
                <a href="?page=<?= $p ?><?= $filterParams ?>" class="page-btn <?= $p == $page ? 'active' : '' ?>">
                    <?= $p ?>
                </a>
            <?php endfor; ?>

            <?php if ($page < $totalPage): ?>
                <a href="?page=<?= $page + 1 ?><?= $filterParams ?>" class="page-btn">
                    Next <i class="fa-solid fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>

    </div>

</div>

<script>
    const tglFilter = document.getElementById('tglFilter');
    const tglText = document.getElementById('tglText');
    const tglIcon = document.getElementById('tglIcon');
    if (tglFilter && tglText) {
        tglText.addEventListener('click', function() { tglFilter.showPicker(); });
        tglFilter.addEventListener('change', function() {
            if (this.value) {
                window.location.href = '?tgl_dari=' + this.value;
            } else {
                window.location.href = '?';
            }
        });
    }

    const searchInput = document.getElementById('searchInput');

    searchInput.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        const rows = document.querySelectorAll('table tbody tr');

        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(keyword) ? '' : 'none';
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const btn = document.getElementById("sidebarCollapseBtn");

        if (!btn) return;

        if (localStorage.getItem("sidebarMini") === "yes") {
            document.body.classList.add("sidebar-mini");
        }

        btn.addEventListener("click", function () {
            document.body.classList.toggle("sidebar-mini");

            localStorage.setItem(
                "sidebarMini",
                document.body.classList.contains("sidebar-mini") ? "yes" : "no"
            );
        });
    });
</script>

<!-- Modal Detail Pelanggaran -->
<div id="modalDetail" class="modal-overlay" onclick="closeDetailModal(event)">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Detail Pelanggaran Siswa</h2>
            <div class="modal-header-right">
                <a class="wa-btn-modal" id="modalWaBtn" href="#" target="_blank" title="Kirim laporan ke WhatsApp">
                    <i class="fa-brands fa-whatsapp"></i> Laporkan ke Orang Tua
                </a>
                <button class="modal-close" onclick="closeDetailModal()">&times;</button>
            </div>
        </div>
        <div class="modal-body">
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">NISN</span>
                    <span class="info-value" id="detail-nisn"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Nama</span>
                    <span class="info-value" id="detail-nama"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kelas</span>
                    <span class="info-value" id="detail-kelas"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Total Poin</span>
                    <span class="info-value" id="detail-total"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value" id="detail-status"></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Sanksi</span>
                    <span class="info-value" id="detail-tindak"></span>
                </div>
            </div>
            <h3 class="modal-section-title">Daftar Pelanggaran</h3>
            <div class="modal-table-wrap">
                <table id="violation-table" class="modal-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pelanggaran</th>
                            <th>Poin</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="violation-body">
                        <tr><td colspan="6">Memuat data...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.4);
    z-index: 1000;
    justify-content: center;
    align-items: center;
    padding: 20px;
}

.modal-overlay.active {
    display: flex;
}

.modal-content {
    background: #fff;
    border-radius: 12px;
    max-height: 85vh;
    overflow-y: auto;
    box-shadow: 0 8px 32px rgba(0,0,0,0.18);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 18px 24px;
    border-bottom: 1px solid #eef0f5;
    background: #fafbfd;
}

.modal-header h2 {
    margin: 0;
    font-size: 16px;
    color: #1a1a2e;
    font-weight: 700;
    letter-spacing: 0.3px;
}

.modal-header-right {
    display: flex;
    align-items: center;
    gap: 12px;
}

.modal-close {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    border: none;
    background: #f0f2f5;
    color: #6b7280;
    font-size: 20px;
    cursor: pointer;
    transition: .2s;
}

.modal-close:hover {
    background: #fee2e2;
    color: #b91c1c;
}

.modal-body {
    padding: 24px;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #eef0f5;
    background: #fafbfd;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 3px;
    padding: 14px 20px;
    align-items: flex-start;
    border-bottom: 1px solid #eef0f5;
}

.info-item:nth-child(odd) {
    border-right: 1px solid #eef0f5;
}

.info-item:nth-child(5),
.info-item:nth-child(6) {
    border-bottom: none;
}

.info-label {
    font-size: 10px;
    color: #8f93a8;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-weight: 600;
}

.info-value {
    font-size: 14px;
    color: #1a1a2e;
    font-weight: 600;
}

.info-value#detail-status {
    font-size: 13px;
    padding: 3px 12px;
    border-radius: 999px;
    display: inline-block;
}

.info-value#detail-total {
    color: #003c8c;
    font-weight: 700;
}

.info-value#detail-tindak {
    font-size: 13px;
    font-weight: 500;
    color: #4b5563;
}

.wa-btn-modal {
    display: none;
    align-items: center;
    gap: 7px;
    padding: 7px 16px;
    background: linear-gradient(135deg, #075e54, #25d366);
    color: #fff;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: .2s;
    white-space: nowrap;
    letter-spacing: 0.3px;
}

.wa-btn-modal:hover {
    background: linear-gradient(135deg, #054640, #128c7e);
}

.modal-section-title {
    margin: 20px 0 12px;
    font-size: 15px;
    color: #333;
}

.modal-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
}

.modal-table th {
    background: #f5f5f5;
    padding: 7px 8px;
    text-align: left;
    font-weight: 600;
    color: #555;
    border-bottom: 1px solid #ddd;
    font-size: 11px;
    text-transform: uppercase;
}

.modal-table td {
    padding: 7px 8px;
    border-bottom: 1px solid #f0f0f0;
    color: #444;
    word-break: break-word;
}

.modal-table-wrap {
    width: 100%;
    overflow-x: auto;
}

.modal-badge {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 600;
}

.modal-table .aksi-cell {
    white-space: nowrap;
    text-align: center;
}

.modal-table .aksi-cell a {
    text-decoration: none;
    margin: 0 4px;
    font-size: 14px;
    transition: .2s;
}

.modal-table .edit-link {
    color: #2563eb;
}

.modal-table .edit-link:hover {
    color: #1d4ed8;
    transform: scale(1.15);
}

.modal-table .delete-link {
    color: #ef4444;
}

.modal-table .delete-link:hover {
    color: #dc2626;
    transform: scale(1.15);
}
</style>

<script>
function openDetailModal(btn) {
    document.getElementById('detail-nisn').textContent = btn.dataset.nisn;
    document.getElementById('detail-nama').textContent = btn.dataset.nama;

    function kelasBadge(kelas) {
        var g = kelas.toUpperCase().trim();
        var cls = 'badge-kelas-x';
        if (g.indexOf('XII') === 0) cls = 'badge-kelas-xii';
        else if (g.indexOf('XI') === 0) cls = 'badge-kelas-xi';
        return '<span class="badge-kelas ' + cls + '">' + kelas + '</span>';
    }
    document.getElementById('detail-kelas').innerHTML = kelasBadge(btn.dataset.kelas);
    document.getElementById('detail-total').textContent = btn.dataset.total + ' Poin';

    const statusEl = document.getElementById('detail-status');
    const tindakEl = document.getElementById('detail-tindak');
    statusEl.textContent = btn.dataset.status;
    statusEl.className = 'badge-status ' + (btn.dataset.status === 'Aman' ? 'status-aman' :
        btn.dataset.status === 'Perhatian' ? 'status-perhatian' :
        btn.dataset.status === 'Waspada' ? 'status-waspada' :
        btn.dataset.status === 'Berat' ? 'status-berat' : 'status-kritis');
    tindakEl.textContent = btn.dataset.tindak;

    // WA button — only show for Waspada+
    const waBtn = document.getElementById('modalWaBtn');
    if (parseInt(btn.dataset.total) >= 51 && btn.dataset.notelepon) {
        waBtn.style.display = 'inline-flex';
        var bulanWa = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
        function fmtWa(d) { var p = d.split('-'); return p[2] + ' ' + bulanWa[parseInt(p[1])] + ' ' + p[0]; }
        waBtn.dataset.nama = btn.dataset.nama;
        waBtn.dataset.kelas = btn.dataset.kelas;
        waBtn.dataset.total = btn.dataset.total;
        waBtn.dataset.status = btn.dataset.status;
        waBtn.dataset.tindak = btn.dataset.tindak;
        waBtn.dataset.notelepon = btn.dataset.notelepon || '';
    } else {
        waBtn.style.display = 'none';
    }

    const tbody = document.getElementById('violation-body');
    tbody.innerHTML = '<tr><td colspan="6">Memuat data...</td></tr>';

    document.getElementById('modalDetail').classList.add('active');

    fetch('../../controller/crud/get_detail_poin_pelanggaran.php?siswa_id=' + btn.dataset.id)
        .then(r => r.json())
        .then(data => {
            if (!data.length) {
                tbody.innerHTML = '<tr><td colspan="5">Tidak ada data pelanggaran.</td></tr>';
                return;
            }
            function fmtDate(d) {
                var bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                var p = d.split('-');
                return p[2] + ' ' + bulan[parseInt(p[1]) - 1] + ' ' + p[0];
            }
            tbody.innerHTML = data.map((v, i) =>
                '<tr>' +
                '<td>' + (i + 1) + '</td>' +
                '<td>' + fmtDate(v.tanggal_pelanggaran) + '</td>' +
                '<td>' + v.nama_pelanggaran + '</td>' +
                '<td>' + v.poin + '</td>' +
                '<td>' + (v.keterangan || '-') + '</td>' +
                '<td class="aksi-cell">' +
                '<a class="edit-link" href="form_poin_pelanggaran.php?id=' + v.id_poin + '" title="Edit"><i class="fa-solid fa-pen"></i></a>' +
                '<a class="delete-link" href="../../controller/crud/delete_poin_pelanggaran.php?id=' + v.id_poin + '" title="Hapus" onclick="return confirm(\'Hapus catatan pelanggaran ini?\')"><i class="fa-solid fa-trash"></i></a>' +
                '</td>' +
                '</tr>'
            ).join('');

            // Update WA link if visible
            if (waBtn.style.display !== 'none') {
                var pelList = '';
                for (var vi = 0; vi < data.length; vi++) {
                    pelList += (vi + 1) + '. ' + fmtDate(data[vi].tanggal_pelanggaran) + ' - ' + data[vi].nama_pelanggaran + ' (' + data[vi].poin + ' Poin)\n';
                }
                var waNama = waBtn.dataset.nama;
                var waKelas = waBtn.dataset.kelas;
                var waTotal = waBtn.dataset.total;
                var waStatus = waBtn.dataset.status;
                var waTindak = waBtn.dataset.tindak;
                var waNo = waBtn.dataset.notelepon;
                waNo = waNo.replace(/[^0-9]/g, '');
                if (waNo.charAt(0) === '0') waNo = '62' + waNo.substring(1);
                else if (waNo.substring(0, 2) !== '62') waNo = '62' + waNo;
                var waPesan = "Assalamu'alaikum Wr. Wb.\n\n"
                    + 'Yth. Orang Tua/Wali dari *' + waNama + '* (Kelas ' + waKelas + ')\n\n'
                    + 'Kami sampaikan bahwa saat ini ananda *' + waNama + '* telah mengumpulkan poin pelanggaran sebesar *' + waTotal + ' Poin* dengan status *' + waStatus + '*.\n\n'
                    + '*Rincian Pelanggaran:*\n'
                    + pelList + '\n'
                    + '*Sanksi yang diberikan:* ' + waTindak + '\n\n'
                    + 'Mohon kerjasamanya untuk membimbing putra/putri Bapak/Ibu agar lebih disiplin.\n\n'
                    + 'Terima kasih.\n'
                    + '* BK Sekolah';
                waBtn.href = 'https://wa.me/' + waNo + '?text=' + encodeURIComponent(waPesan);
            }
        })
        .catch(() => {
            tbody.innerHTML = '<tr><td colspan="6">Gagal memuat data.</td></tr>';
        });
}

function closeDetailModal(e) {
    if (e && e.target !== document.getElementById('modalDetail')) return;
    document.getElementById('modalDetail').classList.remove('active');
}

document.querySelectorAll('.detail-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        openDetailModal(this);
    });
});
</script>

</body>
</html>