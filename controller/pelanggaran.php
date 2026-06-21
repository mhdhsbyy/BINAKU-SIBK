<?php
require_once __DIR__ . '/../models/database.php';

class Pelanggaran
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function getAllPelanggaran()
    {
        return $this->db->table('pelanggaran')
            ->orderBy(['poin' => 'ASC'])
            ->get();
    }

    function getPelanggaranById($id)
    {
        return $this->db->table('pelanggaran')
            ->where(['id_pelanggaran' => $id])
            ->first();
    }

    function addPelanggaran($data)
    {
        return $this->db->table('pelanggaran')->insert($data);
    }

    function updatePelanggaran($id, $data)
    {
        return $this->db->table('pelanggaran')
            ->where(['id_pelanggaran' => $id])
            ->update($data);
    }

    function deletePelanggaran($id)
    {
        return $this->db->table('pelanggaran')
            ->where(['id_pelanggaran' => $id])
            ->delete();
    }

    function getTotalPelanggaran()
    {
        $result = $this->db->table('pelanggaran')->get();
        return count($result);
    }

    function getPelanggaranPagination($limit, $offset)
    {
        $limit = (int) $limit;
        $offset = (int) $offset;

        $sql = "
            SELECT *
            FROM pelanggaran
            ORDER BY poin ASC
            LIMIT $limit OFFSET $offset
        ";

        return $this->db->query($sql);
    }
}
?>