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
                pelanggaran.poin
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
                pelanggaran.poin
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

    function getRekapPoinPagination($limit, $offset)
    {
        $limit = (int) $limit;
        $offset = (int) $offset;

        $sql = "
            SELECT 
                siswa.id_siswa,
                siswa.nisn,
                siswa.nama,
                siswa.kelas,
                siswa.no_telp_ortu,
                MAX(poin_pelanggaran.tanggal_pelanggaran) AS tanggal_terakhir,
                COALESCE(SUM(pelanggaran.poin), 0) AS total_poin
            FROM poin_pelanggaran
            JOIN siswa 
                ON siswa.id_siswa = poin_pelanggaran.siswa_id
            JOIN pelanggaran 
                ON pelanggaran.id_pelanggaran = poin_pelanggaran.pelanggaran_id
            GROUP BY siswa.id_siswa
            ORDER BY total_poin DESC
            LIMIT $limit OFFSET $offset
        ";

        return $this->db->query($sql);
    }

    function getTotalRekapPoin()
    {
        $sql = "
            SELECT COUNT(DISTINCT siswa_id) AS total
            FROM poin_pelanggaran
        ";

        $result = $this->db->query($sql);

        return $result[0]['total'] ?? 0;
    }

    function getPelanggaranBySiswaId($siswaId)
    {
        $siswaId = (int) $siswaId;

        $sql = "
            SELECT 
                poin_pelanggaran.id_poin,
                poin_pelanggaran.tanggal_pelanggaran,
                poin_pelanggaran.keterangan,
                pelanggaran.nama_pelanggaran,
                pelanggaran.poin
            FROM poin_pelanggaran
            JOIN pelanggaran 
                ON pelanggaran.id_pelanggaran = poin_pelanggaran.pelanggaran_id
            WHERE poin_pelanggaran.siswa_id = $siswaId
            ORDER BY poin_pelanggaran.tanggal_pelanggaran DESC
        ";

        return $this->db->query($sql);
    }
}
?>