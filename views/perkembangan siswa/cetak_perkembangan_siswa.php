<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    die('Akses ditolak.');
}

require_once __DIR__ . '/../../vendor/fpdf.php';
require_once __DIR__ . '/../../models/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$id) {
    die('ID tidak valid.');
}

$db = new Database();
$sql = "
    SELECT 
        p.*,
        s.nama,
        s.nisn,
        s.kelas
    FROM perkembangan_siswa p
    JOIN siswa s ON s.id_siswa = p.siswa_id
    WHERE p.id_perkembangan = $id
";
$data = $db->query($sql);

if (!$data) {
    die('Data tidak ditemukan.');
}

$data = $data[0];

$guruId = (int) $_SESSION['user_id'];
$guru = $db->query("SELECT first_name, last_name, nidn FROM guru_bk WHERE id_gurubk = $guruId");
$namaGuru = 'Guru BK';
$nidnGuru = '';
if ($guru) {
    $guru = $guru[0];
    $namaGuru = trim($guru['first_name'] . ' ' . $guru['last_name']);
    $nidnGuru = $guru['nidn'];
}

$nilaiList = [
    ['Kerapihan', (int) $data['nilai_kerapihan']],
    ['Kejujuran', (int) $data['nilai_kejujuran']],
    ['Disiplin', (int) $data['nilai_disiplin']],
    ['Tanggung Jawab', (int) $data['nilai_tanggung_jawab']],
    ['Toleransi', (int) $data['nilai_toleransi']],
    ['Kerja Sama', (int) $data['nilai_kerjasama']],
    ['Sopan Santun', (int) $data['nilai_sopansantun']],
    ['Percaya Diri', (int) $data['nilai_percayadiri']],
];

$total = 0;
foreach ($nilaiList as $item) {
    $total += $item[1];
}
$rata = round($total / 8, 2);

function predikat($n)
{
    if ($n >= 90) return 'A';
    if ($n >= 75) return 'B';
    if ($n >= 60) return 'C';
    return 'D';
}

function predikatLabel($n)
{
    if ($n >= 90) return 'Amat Baik';
    if ($n >= 75) return 'Baik';
    if ($n >= 60) return 'Cukup';
    return 'Kurang';
}

// Generate deskripsi gabungan
$parts = [];
foreach ($nilaiList as $item) {
    $parts[] = predikatLabel($item[1]) . ' dalam ' . $item[0];
}
$deskripsiGabungan = 'Menunjukkan Sikap ' . implode(', ', $parts) . '.';

function label($text)
{
    return mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
}

function tanggalIndonesia($tanggal)
{
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $pecah = explode('-', $tanggal);
    return $pecah[2] . ' ' . $bulan[(int)$pecah[1]] . ' ' . $pecah[0];
}

$pdf = new FPDF('P', 'mm', 'A4');
$pdf->SetMargins(20, 8, 20);
$pdf->AddPage();

$lm = 20;
$mw = 170;

// ── KOP ──
$pdf->SetFont('Times', 'B', 12);
// $pdf->Cell(0, 5, label('RAPORT PERKEMBANGAN SISWA'), 0, 1, 'C');

$pdf->SetFont('Times', 'B', 13);
$pdf->Cell(0, 5.5, label('RAPORT PERKEMBANGAN SISWA'), 0, 1, 'C');

$pdf->SetFont('Times', '', 7.5);
// $pdf->Cell(0, 3.5, label('Jl. Raya Sukabumi No. 123, Kec. Warungkondang, Kab. Cianjur, Jawa Barat 43211'), 0, 1, 'C');
// $pdf->Cell(0, 3.5, label('NPSN: 20210788 | NSS: 301020201001'), 0, 1, 'C');

$y = $pdf->GetY();
$pdf->SetDrawColor(0, 0, 0);
$pdf->SetLineWidth(0.35);
$pdf->Line($lm, $y + 1, $lm + $mw, $y + 1);
$pdf->SetLineWidth(0.1);
$pdf->Line($lm, $y + 2.7, $lm + $mw, $y + 2.7);
$pdf->SetY($y + 10);

// ── HEADER 2 KOLOM ──
$hcol1 = [
    ['Nama Madrasah', 'MA Al - Hidayah'],
    ['Alamat', 'Jl. Raya Sukabumi No. 123'],
    ['NISN', $data['nisn']],
    ['Nama Siswa', $data['nama']],
];
$hcol2 = [
    ['Kelas', $data['kelas_akhir']],
    ['Semester', '2 (Genap)'],
    ['Tahun Pelajaran', '2025-2026'],
];

$pdf->SetFont('Times', '', 9);
$x1 = $lm;
$x2 = $lm + 95;
$w1 = 90;
$w2 = 75;
$lh = 5.5;

foreach ($hcol1 as $i => $r) {
    $pdf->SetXY($x1, $pdf->GetY());
    $pdf->Cell(32, $lh, label($r[0]));
    $pdf->Cell(4, $lh, ':');
    $pdf->SetFont('Times', 'B', 9);
    $pdf->Cell($w1 - 36, $lh, label($r[1]));
    $pdf->SetFont('Times', '', 9);

    if (isset($hcol2[$i])) {
        $pdf->SetXY($x2, $pdf->GetY());
        $pdf->Cell(25, $lh, label($hcol2[$i][0]));
        $pdf->Cell(3, $lh, ':');
        $pdf->SetFont('Times', 'B', 9);
        $pdf->Cell($w2 - 28, $lh, label($hcol2[$i][1]));
        $pdf->SetFont('Times', '', 9);
    }

    $pdf->SetY($pdf->GetY() + $lh);
}

$pdf->Ln(8);

// ── TABLE ──
$wNo = 7;
$wJns = 30;
$wNil = 14;
$wPre = 10;
$wKet = 20;
$wDes = $mw - $wNo - $wJns - $wNil - $wPre - $wKet;

$pdf->SetDrawColor(180, 180, 180);
$pdf->SetLineWidth(0.2);

$pdf->SetFont('Times', 'B', 8);
$pdf->SetFillColor(60, 60, 60);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell($wNo, 6, 'No', 1, 0, 'C', true);
$pdf->Cell($wJns, 6, label('Jenis'), 1, 0, 'C', true);
$pdf->Cell($wNil, 6, label('Nilai'), 1, 0, 'C', true);
$pdf->Cell($wPre, 6, label('Pred'), 1, 0, 'C', true);
$pdf->Cell($wKet, 6, label('Keterangan'), 1, 0, 'C', true);
$pdf->Cell($wDes, 6, label('Deskripsi'), 1, 1, 'C', true);

$pdf->SetTextColor(30, 30, 30);
$pdf->SetFont('Times', '', 8.5);
$rowH = 5.5;

$fill = false;
$no = 1;
$row1Y = $pdf->GetY();
foreach ($nilaiList as $item) {
    $v = $item[1];
    $c = $fill ? 245 : 255;
    $pdf->SetFillColor($c, $c, $c);

    $pdf->Cell($wNo, $rowH, $no, 1, 0, 'C', $fill);
    $pdf->Cell($wJns, $rowH, label($item[0]), 1, 0, '', $fill);
    $pdf->Cell($wNil, $rowH, $v, 1, 0, 'C', $fill);
    $pdf->Cell($wPre, $rowH, predikat($v), 1, 0, 'C', $fill);
    $pdf->Cell($wKet, $rowH, label(predikatLabel($v)), 1, 0, 'C', $fill);
    $pdf->Cell($wDes, $rowH, '', 0, 1, '', false);

    $fill = !$fill;
    $no++;
}
$wNilGabung = $wNil + $wPre + $wKet;
$akhirDataY = $pdf->GetY();

$pdf->SetFont('Times', 'B', 8.5);
$pdf->SetFillColor(235, 237, 240);
$sw = $wNo + $wJns;
$pdf->Cell($sw, 5.5, 'JUMLAH', 1, 0, 'C', true);
$pdf->Cell($wNilGabung, 5.5, $total, 1, 0, 'C', true);
$pdf->Cell($wDes, 5.5, '', 0, 1, '', false);

$pdf->Cell($sw, 5.5, 'RATA-RATA', 1, 0, 'C', true);
$pdf->Cell($wNilGabung, 5.5, number_format($rata, 2, ',', '.'), 1, 0, 'C', true);
$pdf->Cell($wDes, 5.5, '', 0, 1, '', false);

$nilaiKonversi = predikat($rata);
$pdf->Cell($sw, 5.5, 'NILAI KONVERSI', 1, 0, 'C', true);
$pdf->Cell($wNilGabung, 5.5, $nilaiKonversi, 1, 0, 'C', true);
$pdf->Cell($wDes, 5.5, '', 0, 1, '', false);

$akhirTabelY = $pdf->GetY();
$totalTinggi = $akhirTabelY - $row1Y;

// Border & teks deskripsi (merge vertikal semua baris termasuk ringkasan)
$desX = $lm + $wNo + $wJns + $wNil + $wPre + $wKet;
$pdf->SetDrawColor(180, 180, 180);
$pdf->Rect($desX, $row1Y, $wDes, $totalTinggi);
$pdf->SetFont('Times', '', 7.5);

// Hitung tinggi teks deskripsi untuk center vertikal
$teksDesk = label($deskripsiGabungan);
$lebarTeksDesk = $pdf->GetStringWidth($teksDesk);
$perkiraanBarisDesk = max(1, ceil($lebarTeksDesk / ($wDes - 4)));
$tinggiTeksDesk = $perkiraanBarisDesk * 4.5;
$offsetY = max(0, ($totalTinggi - $tinggiTeksDesk) / 2);
$pdf->SetXY($desX + 2, $row1Y + $offsetY + 0.5);
$pdf->MultiCell($wDes - 4, 4.5, $teksDesk, 0, '');

$pdf->SetY($akhirTabelY);

$pdf->Ln(8);

// ── CATATAN KASUS ──
$pdf->SetFont('Times', 'B', 9);
$pdf->Cell(0, 5, label('CATATAN KASUS'), 0, 1);
$pdf->SetFont('Times', '', 8.5);
$keterangan = $data['keterangan'] ?? '-';
$pdf->MultiCell($mw, 4.5, label($keterangan));
$pdf->Ln(8);

// ── TANDA TANGAN ──
// Baris 1: Mengetahui (kiri) + Cianjur, ... (kanan)
$pdf->SetFont('Times', '', 9);
$pdf->Cell(80, 5, label('Mengetahui'), 0, 0, 'C');
$pdf->Cell(10, 5, '', 0, 0);
$pdf->Cell(80, 5, label('Cianjur, ' . tanggalIndonesia(date('Y-m-d'))), 0, 1, 'C');

// Baris 2: Orang Tua/Wali (kiri) + Guru BK (kanan)
$pdf->SetFont('Times', '', 9);
$pdf->Cell(80, 5, label('Orang Tua/Wali,'), 0, 0, 'C');
$pdf->Cell(10, 5, '', 0, 0);
$pdf->Cell(80, 5, label('Guru BK,'), 0, 1, 'C');

// Spasi tanda tangan
$pdf->Ln(14);

// Baris 3: Nama
$pdf->SetFont('Times', 'BU', 9);
$pdf->Cell(80, 5, '........................................', 0, 0, 'C');
$pdf->Cell(10, 5, '', 0, 0);
$pdf->SetFont('Times', 'BU', 9);
$pdf->Cell(80, 5, label($namaGuru), 0, 1, 'C');

// NIP/NIDN Guru BK
$pdf->SetFont('Times', '', 8);
$pdf->Cell(80, 4, '', 0, 0, 'C');
$pdf->Cell(10, 4, '', 0, 0);
$pdf->Cell(80, 4, label('NIDN. ' . $nidnGuru), 0, 1, 'C');

$pdf->Ln(8);

// Mengetahui, Kepala Madrasah
$pdf->SetFont('Times', '', 9);
$pdf->Cell(0, 5, label('Mengetahui'), 0, 1, 'C');
$pdf->Cell(0, 5, label('Kepala Madrasah,'), 0, 1, 'C');

$pdf->Ln(12);

$pdf->SetFont('Times', 'BU', 9);
$pdf->Cell(0, 5, label('Drs. H. Ujang Muksin'), 0, 1, 'C');

$pdf->SetFont('Times', '', 8);
$pdf->Cell(0, 4, label('NIP. 196706192000031002'), 0, 1, 'C');

$pdf->Output('I', 'Raport BK ' . $data['nama'] . '.pdf');
