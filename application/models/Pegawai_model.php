<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Pegawai_model
 * KUK 032: Clean Code / SOLID
 */
class Pegawai_model extends MY_Model
{
    protected $table      = 'pegawai';
    protected $primaryKey = 'id_pegawai';

    /**
     * Ambil pegawai (exclude superadmin jika perlu)
     */
    public function getAllNonAdmin()
    {
        $this->db->where('role !=', 1);
        return $this->db->get($this->table)->result();
    }

    public function store($postData)
    {
        $data = [
            'nama_pegawai'  => $postData['nama'],
            'email_pegawai' => $postData['email'],
            'password'      => password_hash($postData['password'], PASSWORD_DEFAULT), // KUK 044
            'role'          => $postData['role']
        ];
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function updatePegawai($id, $postData, $role = null)
    {
        $data = [
            'nama_pegawai'  => $postData['nama'],
            'email_pegawai' => $postData['email'],
            'password'      => password_hash($postData['password'], PASSWORD_DEFAULT)
        ];

        if ($role !== null) {
            $data['role'] = $role;
        }

        $this->db->where('id_pegawai', $id);
        return $this->db->update($this->table, $data);
    }

    public function deletePegawai($id)
    {
        if ($this->hasRelation('transaksi', 'id_pegawai', $id)) {
            return false;
        }
        $this->db->where('id_pegawai', $id);
        return $this->db->delete($this->table);
    }
}
