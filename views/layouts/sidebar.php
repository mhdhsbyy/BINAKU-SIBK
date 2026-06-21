<?php
if (!isset($activePage)) {
    $activePage = '';
}
?>

<div class="sidebar">
    <button id="sidebarCollapseBtn" class="collapse-btn">
        <i class="fa-solid fa-angle-left"></i>
    </button>
    
    <div class="logo">
        <img src="../../src/assets/images/logo_ma.png" alt="logo">
        <span>SI Bimbingan Konseling</span>
    </div>

    <div class="menu-title">Menu Utama</div>

    <div class="menu">
        <a href="../dashboard/dashboard.php" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
            <i class="fa-solid fa-dashboard"></i><span>Dashboard</span>
        </a>

        <a href="../kelola siswa/kelola_siswa.php" class="<?= $activePage === 'siswa' ? 'active' : '' ?>">
            <i class="fa-solid fa-users"></i><span>Kelola Siswa</span>
        </a>

        <a href="../konseling siswa/konseling_siswa.php" class="<?= $activePage === 'konseling' ? 'active' : '' ?>">
            <i class="fa-solid fa-file-lines"></i><span>Konseling Siswa</span>
        </a>

        <a href="../poin pelanggaran/poin_pelanggaran.php" class="<?= $activePage === 'pelanggaran' ? 'active' : '' ?>">
            <i class="fa-solid fa-circle-exclamation"></i><span>Poin Pelanggaran</span>
        </a>

        <a href="#" class="<?= $activePage === 'perkembangan' ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-line"></i><span>Perkembangan Siswa</span>
        </a>
    </div>

    <a href="../../auth/logout.php" class="logout-btn" onclick="return confirm('Apakah anda yakin?')">
        <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
    </a>
</div>