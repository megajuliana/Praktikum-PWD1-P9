<?php
require_once __DIR__ . "/../model/database.php";

class Buku
{
    protected $db;

    function __construct()
    {
        $this->db = new Database();
    }

    // ambil seluruh data buku
    function getAllBuku()
    {
        return $this->db->table('buku')->get();
    }

    // ambil data 1 buku berdasarkan ID (untuk form edit)
    function getBukuById($id)
    {
        return $this->db->table('buku')->where(['id' => $id])->get();
    }

    // +buku baru
    function addBuku($data)
    {
        return $this->db->table('buku')->insert($data);
    }

    // Memperbarui data buku (stok, edisi, dll.)
    function updateBuku($id, $data)
    {
        return $this->db->table('buku')->where(['id' => $id])->update($data);
    }

    function deleteBuku($id)
    {
        return $this->db->table('buku')->where(['id' => $id])->delete();
    }
}
?>