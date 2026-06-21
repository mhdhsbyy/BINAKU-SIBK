<?php
require_once __DIR__ . '/../models/database.php';

class PoinPelanggaran
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function getAllPoinPelanggaran()
    {
        $sql = "
            SELECT 
                poin_pelanggaran.*,
                siswa.nama,
                siswa.nisn,
                siswa.kelas,
                pelanggaran.nama_pelanggaran,
                pelanggaran.poin,
                pelanggaran.sanksi
            FROM poin_pelanggaran
            JOIN siswa 
                ON siswa.id_siswa = poin_pelanggaran.siswa_id
            JOIN pelanggaran 
                ON pelanggaran.id_pelanggaran = poin_pelanggaran.pelanggaran_id
            ORDER BY poin_pelanggaran.tanggal_pelanggaran DESC
        ";

        return $this->db->query($sql);
    }

    function getPoinPelanggaranPagination($limit, $offset)
    {
        $limit = (int) $limit;
        $offset = (int) $offset;

        $sql = "
            SELECT 
                poin_pelanggaran.*,
                siswa.nama,
                siswa.nisn,
                siswa.kelas,
                pelanggaran.nama_pelanggaran,
                pelanggaran.poin,
                pelanggaran.sanksi
            FROM poin_pelanggaran
            JOIN siswa 
                ON siswa.id_siswa = poin_pelanggaran.siswa_id
            JOIN pelanggaran 
                ON pelanggaran.id_pelanggaran = poin_pelanggaran.pelanggaran_id
            ORDER BY poin_pelanggaran.tanggal_pelanggaran DESC
            LIMIT $limit OFFSET $offset
        ";

        return $this->db->query($sql);
    }

    function getPoinPelanggaranById($id)
    {
        return $this->db->table('poin_pelanggaran')
            ->where(['id_poin' => $id])
            ->first();
    }

    function addPoinPelanggaran($data)
    {
        return $this->db->table('poin_pelanggaran')->insert($data);
    }

    function updatePoinPelanggaran($id, $data)
    {
        return $this->db->table('poin_pelanggaran')
            ->where(['id_poin' => $id])
            ->update($data);
    }

    function deletePoinPelanggaran($id)
    {
        return $this->db->table('poin_pelanggaran')
            ->where(['id_poin' => $id])
            ->delete();
    }

    function getTotalPoinPelanggaran()
    {
        $result = $this->db->table('poin_pelanggaran')->get();
        return count($result);
    }

    function getTotalPoinBySiswaId($siswaId)
    {
        $siswaId = (int) $siswaId;

        $sql = "
            SELECT 
                COALESCE(SUM(pelanggaran.poin), 0) AS total_poin
            FROM poin_pelanggaran
            JOIN pelanggaran 
                ON pelanggaran.id_pelanggaran = poin_pelanggaran.pelanggaran_id
            WHERE poin_pelanggaran.siswa_id = $siswaId
        ";

        $result = $this->db->query($sql);

        return $result[0]['total_poin'] ?? 0;
    }
}
?>