<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * MY_Model — Base Model
 * KUK 018: OOP - Inheritance, Encapsulation
 * KUK 032: Clean Code / SOLID
 *
 * Semua model child tinggal set $table dan $primaryKey,
 * lalu mewarisi method CRUD umum.
 */
class MY_Model extends CI_Model
{
    protected $table      = '';
    protected $primaryKey = 'id';

    // ── READ ─────────────────────────────────────────
    public function getAll()
    {
        return $this->db->get($this->table)->result();
    }

    public function getById($id)
    {
        return $this->db->get_where($this->table, [$this->primaryKey => $id])->row();
    }

    public function getWhere($conditions = [], $single = false)
    {
        $this->db->where($conditions);
        $query = $this->db->get($this->table);
        return $single ? $query->row() : $query->result();
    }

    // ── CREATE ────────────────────────────────────────
    public function insert($data)
    {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    // ── UPDATE ────────────────────────────────────────
    public function update($id, $data)
    {
        $this->db->where($this->primaryKey, $id);
        return $this->db->update($this->table, $data);
    }

    // ── DELETE ────────────────────────────────────────
    public function delete($id)
    {
        $this->db->where($this->primaryKey, $id);
        return $this->db->delete($this->table);
    }

    // ── COUNT ────────────────────────────────────────
    public function countAll()
    {
        return $this->db->count_all($this->table);
    }

    public function countWhere($conditions = [])
    {
        $this->db->where($conditions);
        return $this->db->count_all_results($this->table);
    }

    // ── PAGINATION (KUK 031) ─────────────────────────
    public function getPaginated($limit, $offset, $conditions = [])
    {
        if (!empty($conditions)) {
            $this->db->where($conditions);
        }
        return $this->db->get($this->table, $limit, $offset)->result();
    }

    // ── CEK RELASI SEBELUM DELETE ────────────────────
    protected function hasRelation($relTable, $fkColumn, $id)
    {
        return $this->db->get_where($relTable, [$fkColumn => $id])->row() ? true : false;
    }
}
