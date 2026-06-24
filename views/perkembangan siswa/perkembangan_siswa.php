<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/perkembangan_siswa.php';

$perkembangan = new PerkembanganSiswa();

$limit = 10;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$totalData = $perkembangan->getTotalPerkembangan();
$totalPage = ceil($totalData / $limit);

$datas = $perkembangan->getPerkembanganPagination($limit, $offset);

$activePage = 'perkembangan';

function e($value)
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perkembangan Siswa | SI Bimbingan Konseling</title>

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

        .btn-tambah {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s;
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: #ffffff;
        }

        .btn-tambah:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 18px;
        }

        table {
            width: 100%;
            min-width: 700px;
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

        .text-center {
            text-align: center;
        }

        .badge-kelas {
            font-size: 12px;
            font-weight: 500;
            color: #374151;
        }

        .badge-nilai {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }
        .badge-nilai.bg-nilai-tinggi { background: #dcfce7; color: #15803d; }
        .badge-nilai.bg-nilai-sedang { background: #fef9c3; color: #a16207; }
        .badge-nilai.bg-nilai-rendah { background: #fee2e2; color: #b91c1c; }

        td i {
            cursor: pointer;
            margin: 0 6px;
            font-size: 16px;
            transition: .2s;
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

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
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
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
            width: 580px;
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

        .info-item-full {
            grid-column: 1 / -1;
            border-right: none !important;
        }

        .info-item:last-child {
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
            line-height: 1.6;
        }

        .nilai-badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
        }

        .nilai-badge-tinggi {
            background: #dcfce7;
            color: #15803d;
        }

        .nilai-badge-sedang {
            background: #fef9c3;
            color: #a16207;
        }

        .nilai-badge-rendah {
            background: #fee2e2;
            color: #b91c1c;
        }

        @media (max-width: 1100px) {
            .toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-tambah {
                justify-content: center;
            }
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">

        <div class="header-text">
            <h1>Perkembangan Siswa</h1>
            <div class="sub-text">Data perkembangan karakter dan nilai siswa</div>
        </div>

        <div class="card">

            <div class="toolbar">
                <div class="toolbar-left">
                    <div class="search-box">
                        <i class="fa-solid fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari siswa atau kelas ...">
                    </div>
                </div>

                <div class="toolbar-right">
                    <a class="btn-tambah" href="form_perkembangan_siswa.php">
                        <i class="fa-solid fa-plus"></i> Tambah Perkembangan
                    </a>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas Akhir</th>
                            <th>Total Nilai</th>
                            <th>Rata-rata</th>
                            <th>Keterangan</th>
                            <th>Raport</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($datas)): ?>
                            <tr>
                                <td colspan="7" class="empty-row">Belum ada data perkembangan siswa.</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = $offset + 1; ?>
                            <?php foreach ($datas as $data): ?>
                                <?php
                                $rata = (float) $data['rata_rata'];
                                if ($rata >= 80) {
                                    $nilaiClass = 'nilai-tinggi';
                                    $nilaiLabel = 'Tinggi';
                                } elseif ($rata >= 60) {
                                    $nilaiClass = 'nilai-sedang';
                                    $nilaiLabel = 'Sedang';
                                } else {
                                    $nilaiClass = 'nilai-rendah';
                                    $nilaiLabel = 'Rendah';
                                }
                                ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td class="text-left"><?= e($data['nama']) ?></td>
                                    <td><?= e($data['kelas_akhir']) ?></td>
                                    <td><strong><?= $data['total_nilai'] ?></strong></td>
                                    <td>
                                        <span class="badge-nilai bg-<?= $nilaiClass ?>"><?= number_format($rata, 2) ?></span>
                                    </td>
                                    <td class="text-left"><?= e($data['keterangan'] ?? '-') ?></td>
                                    <td>
                                        <button class="detail-btn"
                                            data-id="<?= $data['id_perkembangan'] ?>"
                                            data-nama="<?= e($data['nama']) ?>"
                                            data-nisn="<?= e($data['nisn']) ?>"
                                            data-kelas="<?= e($data['kelas']) ?>"
                                            data-kelas-akhir="<?= e($data['kelas_akhir']) ?>"
                                            data-kerapihan="<?= $data['nilai_kerapihan'] ?>"
                                            data-kejujuran="<?= $data['nilai_kejujuran'] ?>"
                                            data-disiplin="<?= $data['nilai_disiplin'] ?>"
                                            data-tanggungjawab="<?= $data['nilai_tanggung_jawab'] ?>"
                                            data-toleransi="<?= $data['nilai_toleransi'] ?>"
                                            data-kerjasama="<?= $data['nilai_kerjasama'] ?>"
                                            data-sopansantun="<?= $data['nilai_sopansantun'] ?>"
                                            data-percayadiri="<?= $data['nilai_percayadiri'] ?>"
                                            data-keterangan="<?= e($data['keterangan'] ?? '-') ?>">
                                            <i class="fa-solid fa-eye"></i>
                                        </button>

                                        <a href="cetak_perkembangan_siswa.php?id=<?= $data['id_perkembangan'] ?>" target="_blank" title="Cetak Raport" style="color:#059669;">
                                            <i class="fa-solid fa-print"></i>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="form_perkembangan_siswa.php?id=<?= $data['id_perkembangan'] ?>">
                                            <i class="fa-solid fa-pen edit-btn"></i>
                                        </a>

                                        <a onclick="return confirm('Apakah anda yakin ingin menghapus data perkembangan ini?')"
                                            href="../../controller/crud/delete_perkembangan_siswa.php?id=<?= $data['id_perkembangan'] ?>">
                                            <i class="fa-solid fa-trash delete-btn"></i>
                                        </a>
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
                    <a href="?page=<?= $page - 1 ?>" class="page-btn">
                        <i class="fa-solid fa-chevron-left"></i> Prev
                    </a>
                <?php endif; ?>

                <?php for ($p = 1; $p <= $totalPage; $p++): ?>
                    <a href="?page=<?= $p ?>" class="page-btn <?= $p == $page ? 'active' : '' ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPage): ?>
                    <a href="?page=<?= $page + 1 ?>" class="page-btn">
                        Next <i class="fa-solid fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>

        </div>

    </div>

    <!-- MODAL DETAIL -->
    <div class="modal-overlay" id="detailModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Perkembangan Siswa</h2>
                <div class="modal-header-right">
                    <button class="modal-close" id="modalClose">&times;</button>
                </div>
            </div>
            <div class="modal-body" id="modalBody"></div>
        </div>
    </div>

    <script>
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

            function nilaiBadge(val) {
                var v = parseInt(val);
                var cls = 'nilai-badge-rendah';
                if (v >= 80) cls = 'nilai-badge-tinggi';
                else if (v >= 60) cls = 'nilai-badge-sedang';
                return '<span class="nilai-badge ' + cls + '">' + v + '</span>';
            }

            function kelasBadge(kelas) {
                var g = kelas.toUpperCase().trim();
                var cls = 'badge-kelas-x';
                if (g.indexOf('XII') === 0) cls = 'badge-kelas-xii';
                else if (g.indexOf('XI') === 0) cls = 'badge-kelas-xi';
                return '<span class="badge-kelas ' + cls + '">' + kelas + '</span>';
            }

            document.querySelectorAll('.detail-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    modalBody.innerHTML = `
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="info-label">Nama Siswa</span>
                                <span class="info-value">${this.dataset.nama}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">NISN</span>
                                <span class="info-value">${this.dataset.nisn}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Kelas</span>
                                <span class="info-value">${kelasBadge(this.dataset.kelas)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Kelas Akhir</span>
                                <span class="info-value">${kelasBadge(this.dataset.kelasAkhir)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Kerapihan</span>
                                <span class="info-value">${nilaiBadge(this.dataset.kerapihan)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Kejujuran</span>
                                <span class="info-value">${nilaiBadge(this.dataset.kejujuran)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Disiplin</span>
                                <span class="info-value">${nilaiBadge(this.dataset.disiplin)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Tanggung Jawab</span>
                                <span class="info-value">${nilaiBadge(this.dataset.tanggungjawab)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Toleransi</span>
                                <span class="info-value">${nilaiBadge(this.dataset.toleransi)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Kerjasama</span>
                                <span class="info-value">${nilaiBadge(this.dataset.kerjasama)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Sopan Santun</span>
                                <span class="info-value">${nilaiBadge(this.dataset.sopansantun)}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Percaya Diri</span>
                                <span class="info-value">${nilaiBadge(this.dataset.percayadiri)}</span>
                            </div>
                            <div class="info-item info-item-full">
                                <span class="info-label">Keterangan</span>
                                <span class="info-value">${this.dataset.keterangan}</span>
                            </div>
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
                    document.body.classList.contains("sidebar-mini") ? "yes" : "no"
                );
            });
        });
    </script>

</body>

</html>
