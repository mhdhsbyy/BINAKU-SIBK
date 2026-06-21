<?php
require_once __DIR__ . '/../models/database.php';

class Siswa
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function getAllSiswa()
    {
        return $this->db->table('siswa')->get();
    }

    function getSiswaById($id)
    {
        return $this->db->table('siswa')
            ->where(['id_siswa' => $id])
            ->first();
    }

    function getSiswaByNisn($nisn)
    {
        return $this->db->table('siswa')
            ->where(['nisn' => $nisn])
            ->first();
    }

    function addSiswa($data)
    {
        return $this->db->table('siswa')->insert($data);
    }

    function updateSiswa($id, $data)
    {
        return $this->db->table('siswa')
            ->where(['id_siswa' => $id])
            ->update($data);
    }

    function deleteSiswa($id)
    {
        return $this->db->table('siswa')
            ->where(['id_siswa' => $id])
            ->delete();
    }

    function getTotalSiswa()
    {
        $result = $this->db->table('siswa')->get();
        return count($result);
    }

    function getSiswaPagination($limit, $offset)
    {
        $limit = (int) $limit;
        $offset = (int) $offset;

        $sql = "SELECT * FROM siswa ORDER BY nama ASC LIMIT $limit OFFSET $offset";

        return $this->db->query($sql);
    }
}
