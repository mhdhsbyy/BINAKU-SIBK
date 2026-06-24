<?php
require_once __DIR__ . '/../models/database.php';

class PerkembanganSiswa
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    function getPerkembanganPagination($limit, $offset)
    {
        $limit = (int) $limit;
        $offset = (int) $offset;

        $sql = "
            SELECT 
                p.*,
                s.nama,
                s.nisn,
                s.kelas,
                (p.nilai_kerapihan + p.nilai_kejujuran + p.nilai_disiplin + p.nilai_tanggung_jawab + p.nilai_toleransi + p.nilai_kerjasama + p.nilai_sopansantun + p.nilai_percayadiri) AS total_nilai,
                ROUND((p.nilai_kerapihan + p.nilai_kejujuran + p.nilai_disiplin + p.nilai_tanggung_jawab + p.nilai_toleransi + p.nilai_kerjasama + p.nilai_sopansantun + p.nilai_percayadiri) / 8, 2) AS rata_rata
            FROM perkembangan_siswa p
            JOIN siswa s ON s.id_siswa = p.siswa_id
            ORDER BY p.created_at DESC
            LIMIT $limit OFFSET $offset
        ";

        return $this->db->query($sql);
    }

    function getTotalPerkembangan()
    {
        $result = $this->db->table('perkembangan_siswa')->get();
        return count($result);
    }

    function getPerkembanganById($id)
    {
        $id = (int) $id;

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

        return $this->db->query($sql)[0] ?? null;
    }

    function addPerkembangan($data)
    {
        return $this->db->table('perkembangan_siswa')->insert($data);
    }

    function updatePerkembangan($id, $data)
    {
        return $this->db->table('perkembangan_siswa')
            ->where(['id_perkembangan' => $id])
            ->update($data);
    }

    function deletePerkembangan($id)
    {
        return $this->db->table('perkembangan_siswa')
            ->where(['id_perkembangan' => $id])
            ->delete();
    }

    function getSiswa()
    {
        return $this->db->query("SELECT * FROM siswa ORDER BY nama ASC");
    }
}
