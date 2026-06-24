<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/konseling.php';
require_once __DIR__ . '/../../models/database.php';

$db = new Database();
$konseling = new Konseling();
$limit = 10;

$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$tglDari = $_GET['tgl_dari'] ?? '';

$filterWhere = '';
if ($tglDari) {
    $filterWhere = "WHERE tanggal_konseling = '$tglDari'";
}

$totalData = $db->query("SELECT COUNT(*) AS total FROM konseling $filterWhere");
$totalData = $totalData[0]['total'] ?? 0;
$totalPage = ceil($totalData / $limit);

$datas = $db->query("
    SELECT * FROM konseling
    $filterWhere
    ORDER BY tanggal_konseling DESC
    LIMIT $limit OFFSET $offset
");

$filterParams = '';
if ($tglDari) $filterParams .= '&tgl_dari=' . urlencode($tglDari);

$activePage = 'konseling';

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function tanggalIndonesia($tanggal)
{
    $bulan = [
        1 => 'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    ];

    $pecah = explode('-', $tanggal);

    return $pecah[2] . ' ' .
        $bulan[(int)$pecah[1]] . ' ' .
        $pecah[0];
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konseling Siswa | SI Bimbingan Konseling</title>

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

        .btn-primary {
            padding: 0;
            background: transparent;
            border: none;
        }

        .btn-tambah {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: #ffffff;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s;
        }

        .btn-tambah:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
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
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .25s;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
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
            width: 120px;
        }

        table th:nth-child(3),
        table td:nth-child(3) {
            width: 95px;
        }

        table th:nth-child(4),
        table td:nth-child(4) {
            width: 230px;
        }

        table td:nth-child(4) {
            text-align: left;
        }

        table th:nth-child(5),
        table td:nth-child(5) {
            width: 220px;
        }

        table td:nth-child(5) {
            text-align: left;
        }

        table th:nth-child(6),
        table td:nth-child(6) {
            width: 140px;
        }

        table td:nth-child(6) {
            text-align: center;
            white-space: nowrap;
        }

        table td:nth-child(6) a,
        table td:nth-child(6) button {
            vertical-align: middle;
        }

        table td:nth-child(6) i,
        table td:nth-child(6) button {
            margin: 0 4px;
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

        .peserta-list {
            margin: 0;
            padding-left: 18px;
        }

        .peserta-list li {
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        td i {
            cursor: pointer;
            margin: 0 5px;
            font-size: 15px;
            transition: .2s;
        }

        .badge-individu {
            background: #eef2ff;
            color: #003c8c;
        }

        .badge-kelompok {
            background: #ecfdf5;
            color: #047857;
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

        .edit-btn {
            color: #2563eb;
        }

        .delete-btn {
            color: #ef4444;
        }

        .edit-btn:hover,
        .delete-btn:hover {
            transform: scale(1.15);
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

        /* MODAL — social media post style */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: flex-start;
            padding: 40px 20px;
            overflow-y: auto;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-content {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 16px 48px rgba(0,0,0,0.2);
            width: 720px;
            max-width: 100%;
            margin: auto;
            overflow: hidden;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 24px;
            border-bottom: 1px solid #eef0f5;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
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
            padding: 0;
        }

        .post-detail-card {
            padding: 24px 28px;
        }

        .post-detail-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #eef0f5;
        }

        .post-detail-head-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            flex-shrink: 0;
            text-align: right;
        }

        .post-detail-head-right .head-date {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
        }

        .post-detail-head-right .head-sub {
            font-size: 11px;
            color: #8f93a8;
            margin-top: 2px;
        }

        .post-detail-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #6b7280;
            font-size: 20px;
        }

        .post-detail-meta {
            flex: 1;
        }

        .post-detail-meta .meta-top {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .post-detail-meta .meta-peserta-count {
            font-size: 12px;
            color: #8f93a8;
            font-weight: 500;
        }

        .post-detail-section {
            margin-bottom: 20px;
        }

        .post-detail-section:last-child {
            margin-bottom: 0;
        }

        .post-detail-section .section-label {
            font-size: 10px;
            color: #8f93a8;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            font-weight: 600;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .post-detail-section .section-label i {
            font-size: 13px;
            width: 18px;
            text-align: center;
        }

        .post-detail-section .section-body {
            font-size: 14px;
            color: #1f2937;
            line-height: 1.7;
            white-space: pre-wrap;
        }

        .post-detail-section .section-body.large {
            font-size: 16px;
            line-height: 1.8;
        }

        .post-detail-photo {
            border-radius: 12px;
            overflow: hidden;
            background: #f0f2f5;
            cursor: pointer;
            margin-top: 20px;
        }

        .post-detail-section:last-child .post-detail-photo {
            margin-bottom: 0;
        }

        .post-detail-photo img {
            width: 100%;
            display: block;
            max-height: 420px;
            object-fit: cover;
        }

        .post-detail-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 4px;
        }

        .post-detail-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #f0f2f5;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            color: #374151;
        }

        .detail-field {
            padding: 12px 0;
        }

        .detail-field + .detail-field {
            border-top: 1px solid #eef0f5;
        }

        .detail-field .field-label {
            font-size: 11px;
            color: #8f93a8;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .detail-field .field-value {
            font-size: 14px;
            color: #1f2937;
            line-height: 1.7;
            white-space: pre-wrap;
        }

        .badge-kelas {
            font-size: 11px;
            font-weight: 500;
            color: #374151;
            margin-left: 4px;
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">
        <div class="header-text">
            <h1>Konseling Siswa</h1>
            <div class="sub-text">Data riwayat konseling individu dan kelompok</div>
        </div>

        <div class="card">
            <div class="toolbar">
                <div class="toolbar-left">
                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari peserta, jenis, atau kasus ...">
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

                    <a class="btn-tambah" href="pilih_siswa_konseling.php">
                        <i class="fa-solid fa-plus"></i> Tambah Konseling
                    </a>
                </div>
            </div>

            <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Peserta</th>
                                <th>Kasus</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                    <tbody>
                        <?php if (empty($datas)): ?>
                            <tr>
                                <td colspan="6" class="empty-row">Belum ada data konseling.</td>
                            </tr>
                        <?php else: ?>
                            <?php
                            $i = $offset + 1;
                            foreach ($datas as $data):
                                $peserta = $konseling->getSiswaByKonselingId($data['id_konseling']);

                                $namaPesertaHtml = '<ul class="peserta-list">';

                                foreach ($peserta as $p) {
                                    $namaPesertaHtml .= '
                                        <li>' . htmlspecialchars($p['nama']) . '</li>
                                    ';
                                }

                                $namaPesertaHtml .= '</ul>';

                                $daftarPeserta = [];
                                foreach ($peserta as $p) {
                                    $daftarPeserta[] = ['nama' => $p['nama'], 'kelas' => $p['kelas']];
                                }

                                $badgeClass = $data['jenis_konseling'] === 'kelompok' ? 'badge-kelompok' : 'badge-individu';
                            ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td>
                                        <?= tanggalIndonesia($data['tanggal_konseling']) ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $badgeClass ?>">
                                            <?= ucfirst(e($data['jenis_konseling'])) ?>
                                        </span>
                                    </td>
                                    <td class="text-left">
                                        <?= $namaPesertaHtml ?>
                                    </td>
                                    <td class="text-left td-limit"><?= e($data['kasus']) ?></td>
                                    <td>
                                        <button class="detail-btn"
                                            data-id="<?= $data['id_konseling'] ?>"
                                            data-tanggal="<?= tanggalIndonesia($data['tanggal_konseling']) ?>"
                                            data-jenis="<?= e($data['jenis_konseling']) ?>"
                                            data-peserta='<?= htmlspecialchars(json_encode($daftarPeserta), ENT_QUOTES) ?>'
                                            data-kasus="<?= e($data['kasus']) ?>"
                                            data-teknik="<?= e($data['teknik_yang_digunakan']) ?>"
                                            data-hasil="<?= e($data['hasil_kesimpulan']) ?>"
                                            data-rencana="<?= e($data['rencana_tindak_lanjut']) ?>"
                                            data-foto="<?= e($data['foto'] ?? '') ?>"
                                            title="<?= !empty($data['foto']) ? 'Lihat detail (dilengkapi foto)' : 'Lihat detail' ?>">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <a href="form_konseling.php?id=<?= $data['id_konseling'] ?>">
                                            <i class="fa-solid fa-pen edit-btn"></i>
                                        </a>

                                        <a onclick="return confirm('Apakah anda yakin ingin menghapus data konseling ini?')"
                                            href="../../controller/crud/delete_konseling.php?id=<?= $data['id_konseling'] ?>">
                                            <i class="fa-solid fa-trash delete-btn"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                                $i++;
                            endforeach;
                            ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="pagination">
                    <?php if ($page > 1): ?>
                        <a href="?page=<?= $page - 1 ?><?= $filterParams ?>" class="page-btn">
                            <i class="fa-solid fa-chevron-left"></i> Prev
                        </a>
                    <?php endif; ?>

                    <?php for ($p = 1; $p <= $totalPage; $p++): ?>
                        <a href="?page=<?= $p ?><?= $filterParams ?>"
                            class="page-btn <?= $p == $page ? 'active' : '' ?>">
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
    </div>

    <!-- MODAL DETAIL -->
    <div class="modal-overlay" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Konseling</h2>
                <div class="modal-header-right">
                    <button class="modal-close" id="modalClose">&times;</button>
                </div>
            </div>
            <div class="modal-body" id="modalBody"></div>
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

        searchInput.addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('table tbody tr');

            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const modal = document.getElementById('detailModal');
            const modalBody = document.getElementById('modalBody');
            const modalClose = document.getElementById('modalClose');

            document.querySelectorAll('.detail-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const peserta = JSON.parse(this.dataset.peserta);
                    const jenis = this.dataset.jenis;
                    const badgeClass = jenis === 'kelompok' ? 'badge-kelompok' : 'badge-individu';

                    function kelasBadge(kelas) {
                        var g = kelas.toUpperCase().trim();
                        var cls = 'badge-kelas-x';
                        if (g.indexOf('XII') === 0) cls = 'badge-kelas-xii';
                        else if (g.indexOf('XI') === 0) cls = 'badge-kelas-xi';
                        return '<span class="badge-kelas ' + cls + '">' + kelas + '</span>';
                    }

                    let pesertaHtml = '';
                    peserta.forEach(p => {
                        pesertaHtml += '<span class="post-detail-tag">' + p.nama + ' ' + kelasBadge(p.kelas) + '</span>';
                    });

                    const foto = this.dataset.foto;
                    const fotoHtml = foto
                        ? `<div class="post-detail-section">
                               <div class="section-label"><i class="fa-solid fa-camera"></i> Foto Dokumentasi</div>
                               <div class="post-detail-photo" onclick="window.open('../../src/uploads/konseling/${foto}','_blank')">
                                   <img src="../../src/uploads/konseling/${foto}" alt="Foto kegiatan">
                               </div>
                           </div>`
                        : '';

                    modalBody.innerHTML = `
                        <div class="post-detail-card">
                            <div class="post-detail-head">
                                <div class="post-detail-avatar">
                                    <i class="fa-solid fa-file-lines"></i>
                                </div>
                                <div class="post-detail-meta">
                                    <div class="meta-top">
                                        <span class="badge ${badgeClass}">${jenis.charAt(0).toUpperCase() + jenis.slice(1)}</span>
                                        <span class="meta-peserta-count">${peserta.length} peserta</span>
                                    </div>
                                </div>
                                <div class="post-detail-head-right">
                                    <span class="head-date">${this.dataset.tanggal}</span>
                                    <span class="head-sub">#${this.dataset.id}</span>
                                </div>
                            </div>

                            <div class="post-detail-section">
                                <div class="section-label"><i class="fa-solid fa-message"></i> Kasus</div>
                                <div class="section-body large">${this.dataset.kasus || '-'}</div>
                            </div>

                            <div class="post-detail-section">
                                <div class="section-label"><i class="fa-solid fa-users"></i> Peserta</div>
                                <div class="post-detail-tags">${pesertaHtml}</div>
                            </div>

                            <div class="post-detail-section">
                                <div class="section-label"><i class="fa-solid fa-list"></i> Detail Lainnya</div>
                                <div style="background:#f9fafb;border-radius:12px;padding:4px 16px;margin-top:4px;">
                                    <div class="detail-field">
                                        <div class="field-label">Teknik yang Digunakan</div>
                                        <div class="field-value">${this.dataset.teknik || '-'}</div>
                                    </div>
                                    <div class="detail-field">
                                        <div class="field-label">Hasil / Kesimpulan</div>
                                        <div class="field-value">${this.dataset.hasil || '-'}</div>
                                    </div>
                                    <div class="detail-field">
                                        <div class="field-label">Rencana Tindak Lanjut</div>
                                        <div class="field-value">${this.dataset.rencana || '-'}</div>
                                    </div>
                                </div>
                            </div>

                            ${fotoHtml}
                        </div>
                    `;

                    modal.classList.add('active');
                });
            });

            modalClose.addEventListener('click', function() {
                modal.classList.remove('active');
            });

            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.remove('active');
                }
            });
        });
    </script>

    <script>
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