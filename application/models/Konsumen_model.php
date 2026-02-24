<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Konsumen_model
 * KUK 032: Clean Code / SOLID — hanya urusan konsumen
 */
class Konsumen_model extends MY_Model
{
    protected $table      = 'konsumen';
    protected $primaryKey = 'id_konsumen';

    public function getByTelepon($tlp)
    {
        $clean = preg_replace('/^0*/', '', $tlp);
        return $this->db->get_where($this->table, ['no_telepon' => $clean])->row();
    }

	public function getById($id)
	{
		return $this->db->get_where($this->table, ['id_konsumen' => $id])->row();
	}

    public function store($data)
    {
        $clean_tlp = preg_replace('/^0*/', '', $data['wacust']);
        $insertData = [
            'nama_konsumen' => htmlspecialchars(trim($data['namaCust']), ENT_QUOTES, 'UTF-8'),
            'alamat'        => htmlspecialchars(trim($data['alamatCust']), ENT_QUOTES, 'UTF-8'),
            'no_telepon'    => $clean_tlp
        ];
        $this->db->insert($this->table, $insertData);
        return $this->db->insert_id();
    }

    public function updateKonsumen($id, $postData)
    {
        $clean_tlp = preg_replace('/^0*/', '', $postData['whatsapp']);
        $data = [
            'nama_konsumen' => $postData['nama'],
            'alamat'        => $postData['alamat'],
            'no_telepon'    => $clean_tlp
        ];
        $this->db->where('id_konsumen', $id);
        return $this->db->update($this->table, $data);
    }

    public function deleteKonsumen($id)
    {
        if ($this->hasRelation('transaksi', 'id_konsumen', $id)) {
            return false;
        }
        $this->db->where('id_konsumen', $id);
        return $this->db->delete($this->table);
    }

    /**
     * KUK 031: Pagination
     */
    public function getPaginated($limit, $offset, $conditions = [])
    {
        if (!empty($conditions)) {
            $this->db->where($conditions);
        }
        $this->db->order_by('nama_konsumen', 'ASC');
        return $this->db->get($this->table, $limit, $offset)->result();
    }

	public function countFiltered($search = '')
	{
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('nama_konsumen', $search);
			$this->db->or_like('no_telepon', $search);
			$this->db->group_end();
		}
		return $this->db->count_all_results($this->table);
	}

	public function getFiltered($search = '', $sort = 'id_konsumen', $order = 'ASC', $limit = 10, $offset = 0)
	{
		if (!empty($search)) {
			$this->db->group_start();
			$this->db->like('nama_konsumen', $search);
			$this->db->or_like('no_telepon', $search);
			$this->db->group_end();
		}
		$this->db->order_by($sort, $order);
		$this->db->limit($limit, $offset);
		return $this->db->get($this->table)->result();
	}
}
