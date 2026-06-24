<?php
require_once __DIR__ . '/../models/database.php';

class Konseling
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function getAllKonseling()
    {
        return $this->db->table('konseling')
            ->orderBy(['tanggal_konseling' => 'DESC'])
            ->get();
    }

    function getKonselingPagination($limit, $offset)
    {
        $limit = (int) $limit;
        $offset = (int) $offset;

        $sql = "
        SELECT *
        FROM konseling
        ORDER BY tanggal_konseling DESC
        LIMIT $limit OFFSET $offset
    ";

        return $this->db->query($sql);
    }

    function getKonselingById($id)
    {
        return $this->db->table('konseling')
            ->where(['id_konseling' => $id])
            ->first();
    }

    function addKonseling($data)
    {
        if ($this->db->table('konseling')->insert($data)) {
            return $this->db->lastInsertId();
        }

        return false;
    }

    function updateKonseling($id, $data)
    {
        return $this->db->table('konseling')
            ->where(['id_konseling' => $id])
            ->update($data);
    }

    function deleteKonseling($id)
    {
        return $this->db->table('konseling')
            ->where(['id_konseling' => $id])
            ->delete();
    }

    function deleteFotoKonseling($id)
    {
        $data = $this->getKonselingById($id);
        if ($data && !empty($data['foto'])) {
            $path = __DIR__ . '/../src/uploads/konseling/' . $data['foto'];
            if (file_exists($path)) {
                unlink($path);
            }
        }
    }

    function addKonselingSiswa($data)
    {
        return $this->db->table('konseling_siswa')->insert($data);
    }

    function deleteKonselingSiswaByKonselingId($konselingId)
    {
        return $this->db->table('konseling_siswa')
            ->where(['konseling_id' => $konselingId])
            ->delete();
    }

    function getSiswaByKonselingId($konselingId)
    {
        $sql = "
            SELECT 
                siswa.id_siswa,
                siswa.nisn,
                siswa.nama,
                siswa.kelas,
                siswa.jenis_kelamin
            FROM konseling_siswa
            JOIN siswa ON siswa.id_siswa = konseling_siswa.siswa_id
            WHERE konseling_siswa.konseling_id = $konselingId
        ";

        return $this->db->query($sql);
    }

    function getTotalKonseling()
    {
        $result = $this->db->table('konseling')->get();
        return count($result);
    }

    function getNamaPeserta($konselingId)
    {
        $sql = "
        SELECT siswa.nama
        FROM konseling_siswa
        JOIN siswa
        ON siswa.id_siswa = konseling_siswa.siswa_id
        WHERE konseling_siswa.konseling_id = $konselingId
    ";

        return $this->db->query($sql);
    }
}
