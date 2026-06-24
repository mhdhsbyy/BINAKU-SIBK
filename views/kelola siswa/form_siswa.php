<?php
session_start();

if (!isset($_SESSION['user_id'])) {
  header('location: ../../index.php');
  exit();
}

require_once '../../controller/siswa.php';

$siswa = new Siswa();

$mode = "tambah";
$id = null;

$data = [
  'id_siswa' => '',
  'nisn' => '',
  'nama' => '',
  'kelas' => '',
  'jenis_kelamin' => '',
  'no_telp_ortu' => '',
  'alamat' => ''
];

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $result = $siswa->getSiswaById($id);

  if ($result) {
    $data = $result;
    $mode = "edit";
  } else {
    echo "<script>alert('Data siswa tidak ditemukan'); window.location.href='kelola_siswa.php';</script>";
    exit();
  }
}

if (isset($_POST['submit'])) {
  $id_siswa = isset($_POST['id_siswa']) ? intval($_POST['id_siswa']) : null;

  $payload = [
    'gurubk_id' => $_SESSION['user_id'],
    'nisn' => trim($_POST['nisn']),
    'nama' => trim($_POST['nama']),
    'kelas' => $_POST['kelas'],
    'jenis_kelamin' => $_POST['jenis_kelamin'],
    'no_telp_ortu' => trim($_POST['no_telp_ortu']),
    'alamat' => trim($_POST['alamat'])
  ];

  $cekNisn = $siswa->getSiswaByNisn($payload['nisn']);

  if ($mode === 'edit') {
    if ($cekNisn && $cekNisn['id_siswa'] != $id_siswa) {
      echo "<script>alert('NISN sudah digunakan oleh siswa lain!');</script>";
    } else {
      if ($siswa->updateSiswa($id_siswa, $payload)) {
        echo "<script>alert('Data berhasil diperbarui'); window.location.href='kelola_siswa.php';</script>";
        exit();
      } else {
        echo "<script>alert('Data gagal diperbarui');</script>";
      }
    }
  } else {
    if ($cekNisn) {
      echo "<script>alert('NISN sudah terdaftar. Gunakan NISN lain.');</script>";
    } else {
      if ($siswa->addSiswa($payload)) {
        echo "<script>alert('Data berhasil disimpan'); window.location.href='kelola_siswa.php';</script>";
        exit();
      } else {
        echo "<script>alert('Data gagal disimpan');</script>";
      }
    }
  }
}

function oldValue($value)
{
  return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $mode === 'edit' ? 'Edit Siswa' : 'Tambah Siswa' ?> | SI Bimbingan Konseling</title>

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
      width: 100%;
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
    select,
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
    select:focus,
    textarea:focus {
      outline: none;
      border-color: #003c8c;
      box-shadow: 0 0 0 2px rgba(0, 60, 140, 0.2);
    }

    textarea {
      resize: none;
      height: 90px;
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
      <h1><?= $mode === 'edit' ? 'Edit Siswa' : 'Tambah Siswa' ?></h1>
      <div class="sub-text">
        <?= $mode === 'edit' ? 'Perbarui data siswa di bawah ini' : 'Isi data lengkap siswa baru di bawah ini' ?>
      </div>
    </div>

    <div class="card">
      <form method="POST" action="">
        <?php if ($mode === 'edit'): ?>
          <input type="hidden" name="id_siswa" value="<?= oldValue($data['id_siswa']) ?>">
        <?php endif; ?>

        <div class="form-group">
          <label for="nisn">NISN</label>
          <input
            type="text"
            id="nisn"
            name="nisn"
            value="<?= oldValue($data['nisn']) ?>"
            placeholder="Masukkan NISN siswa"
            required>
        </div>

        <div class="form-group">
          <label for="nama">Nama Lengkap</label>
          <input
            type="text"
            id="nama"
            name="nama"
            value="<?= oldValue($data['nama']) ?>"
            placeholder="Masukkan nama lengkap siswa"
            required>
        </div>

        <div class="form-group">
          <label for="kelas">Kelas</label>
          <select id="kelas" name="kelas" required>
            <option value="">-- Pilih Kelas --</option>
            <?php
            $kelasList = [
              'X - A',
              'X - B',
              'X - C',
              'X - D',
              'XI - A',
              'XI - B',
              'XI - C',
              'XI - D',
              'XII - A',
              'XII - B',
              'XII - C'
            ];

            foreach ($kelasList as $kelas) {
              $selected = ($data['kelas'] == $kelas) ? 'selected' : '';
              echo "<option value='" . oldValue($kelas) . "' $selected>" . oldValue($kelas) . "</option>";
            }
            ?>
          </select>
        </div>

        <div class="form-group">
          <label for="jk">Jenis Kelamin</label>
          <select id="jk" name="jenis_kelamin" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki" <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>
              Laki-laki
            </option>
            <option value="Perempuan" <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>
              Perempuan
            </option>
          </select>
        </div>

        <div class="form-group">
          <label for="no_telp">No. Telp Orang Tua</label>
          <input
            type="text"
            id="no_telp"
            name="no_telp_ortu"
            value="<?= oldValue($data['no_telp_ortu']) ?>"
            placeholder="Contoh: 081234567890"
            required>
        </div>

        <div class="form-group">
          <label for="alamat">Alamat</label>
          <textarea
            id="alamat"
            name="alamat"
            placeholder="Masukkan alamat lengkap siswa"
            required><?= oldValue($data['alamat']) ?></textarea>
        </div>

        <div class="btn-group">
          <a href="../kelola siswa/kelola_siswa.php" class="btn btn-secondary">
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