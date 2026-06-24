<?php
require_once __DIR__ . '/../../models/database.php';
require_once __DIR__ . '/../poin_pelanggaran.php';

header('Content-Type: application/json');

$siswaId = isset($_GET['siswa_id']) ? (int) $_GET['siswa_id'] : 0;

$poin = new PoinPelanggaran();
$violations = $poin->getPelanggaranBySiswaId($siswaId);

echo json_encode($violations);
