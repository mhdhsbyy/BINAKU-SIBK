<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: ../../index.php');
    exit();
}

require_once '../../controller/pelanggaran.php';

$pelanggaran = new Pelanggaran();

$mode = 'tambah';
$id = null;

$data = [
    'id_pelanggaran' => '',
    'nama_pelanggaran' => '',
    'poin' => ''
];

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = $pelanggaran->getPelanggaranById($id);

    if ($result) {
        $data = $result;
        $mode = 'edit';
    } else {
        echo "<script>alert('Data pelanggaran tidak ditemukan'); window.location.href='master_pelanggaran.php';</script>";
        exit();
    }
}

if (isset($_POST['submit'])) {
    $payload = [
        'nama_pelanggaran' => trim($_POST['nama_pelanggaran']),
        'poin' => intval($_POST['poin'])
    ];

    if ($mode === 'edit') {
        if ($pelanggaran->updatePelanggaran($id, $payload)) {
            echo "<script>alert('Data berhasil diperbarui'); window.location.href='master_pelanggaran.php';</script>";
            exit();
        } else {
            echo "<script>alert('Data gagal diperbarui');</script>";
        }
    } else {
        if ($pelanggaran->addPelanggaran($payload)) {
            echo "<script>alert('Data berhasil disimpan'); window.location.href='master_pelanggaran.php';</script>";
            exit();
        } else {
            echo "<script>alert('Data gagal disimpan');</script>";
        }
    }
}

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
    <title><?= $mode === 'edit' ? 'Edit Jenis Pelanggaran' : 'Tambah Jenis Pelanggaran' ?> | SI Bimbingan Konseling</title>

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
            background: white;
            padding: 35px;
            border-radius: 18px;
            margin-top: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: .25s;
            background: white;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #003c8c;
            box-shadow: 0 0 0 3px rgba(0, 60, 140, 0.12);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .btn-group {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 30px;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #003c8c, #007a7a);
            color: white;
            transition: .25s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #002856, #005a4a);
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #333;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
        }
    </style>
</head>

<body>

    <?php include '../layouts/sidebar.php'; ?>

    <div class="main">
        <div class="header-text">
            <h1><?= $mode === 'edit' ? 'Edit Jenis Pelanggaran' : 'Tambah Jenis Pelanggaran' ?></h1>
            <div class="sub-text">
                <?= $mode === 'edit' ? 'Perbarui data jenis pelanggaran di bawah ini' : 'Isi data jenis pelanggaran baru di bawah ini' ?>
            </div>
        </div>

        <div class="card">
            <form method="POST" action="">

                <div class="form-group">
                    <label for="nama_pelanggaran">Nama Pelanggaran</label>
                    <input
                        type="text"
                        id="nama_pelanggaran"
                        name="nama_pelanggaran"
                        value="<?= e($data['nama_pelanggaran']) ?>"
                        placeholder="Contoh: Terlambat masuk sekolah"
                        required>
                </div>

                <div class="form-group">
                    <label for="poin">Poin</label>
                    <input
                        type="number"
                        id="poin"
                        name="poin"
                        value="<?= e($data['poin']) ?>"
                        placeholder="Contoh: 10"
                        min="1"
                        required>
                </div>

                <div class="btn-group">
                    <a href="master_pelanggaran.php" class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" name="submit" class="btn btn-primary">
                        <?= $mode === 'edit' ? 'Perbarui' : 'Simpan' ?>
                    </button>
                </div>

            </form>
        </div>
    </div>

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
