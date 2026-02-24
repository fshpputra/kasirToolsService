<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Produk_model
 * KUK 032: Clean Code / SOLID — Single Responsibility (hanya urusan produk)
 * KUK 021: CRUD produk
 * KUK 024: Upload file multimedia (gambar produk)
 */
class Produk_model extends MY_Model
{
    protected $table      = 'produk';
    protected $primaryKey = 'id_produk';

    /**
     * Rules validasi produk (KUK 023)
     */
    public function rules($isEdit = false)
    {
        return [
			['field' => 'kode', 'label' => 'Kode Produk', 'rules' => 'trim|required|max_length[50]'],
            ['field' => 'name', 'label' => 'Nama Produk', 'rules' => 'trim|required|max_length[50]'],
            ['field' => 'stok', 'label' => 'Stok',        'rules' => 'trim|required|integer|greater_than_equal_to[0]'],
            ['field' => 'beli', 'label' => 'Harga Modal',  'rules' => 'trim|required|max_length[20]'],
            ['field' => 'jual', 'label' => 'Harga Jual',   'rules' => 'trim|required|max_length[20]']
        ];
    }

    /**
     * Ambil semua produk / by id
     */
    public function getAll()
    {
        return $this->db->order_by('nama_produk', 'ASC')->get($this->table)->result();
    }

    /**
     * Ambil produk yang stoknya > 0
     */
    public function getAvailable()
    {
        $this->db->where('stok >', 0);
        return $this->db->get($this->table)->result();
    }

    /**
     * Pagination produk (KUK 031)
     */
    public function getPaginated($limit, $offset, $conditions = [])
    {
        if (!empty($conditions)) {
            $this->db->where($conditions);
        }
        $this->db->order_by('nama_produk', 'ASC');
        return $this->db->get($this->table, $limit, $offset)->result();
    }

    /**
     * Simpan produk baru (KUK 021: Create)
     */
    public function store($postData, $gambar = null)
    {
        $data = [
			'kode_produk' => $postData['kode'],
            'nama_produk' => $postData['name'],
            'stok'        => $postData['stok'],
            'hrg_modal'   => str_replace(',', '', $postData['beli']),
            'hrg_jual'    => str_replace(',', '', $postData['jual']),
            'gambar'      => $gambar
        ];

        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    /**
     * Update produk (KUK 021: Update)
     */
    public function updateProduk($id, $postData, $gambar = null)
    {
        $data = [
			'kode_produk' => $postData['kode'],
            'nama_produk' => $postData['name'],
            'stok'        => $postData['stok'],
            'hrg_modal'   => str_replace(',', '', $postData['beli']),
            'hrg_jual'    => str_replace(',', '', $postData['jual'])
        ];

        if ($gambar !== null) {
            $data['gambar'] = $gambar;
        }

        $this->db->where('id_produk', $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Hapus produk — cek relasi dulu (KUK 021: Delete)
     */
    public function deleteProduk($id)
    {
        if ($this->hasRelation('detail_transaksi', 'id_produk', $id)) {
            return false;
        }
        $this->db->where('id_produk', $id);
        return $this->db->delete($this->table);
    }

    /**
     * Update stok setelah transaksi
     */
    public function kurangiStok($id, $qty)
    {
        $this->db->set('stok', 'stok - ' . (int) $qty, false);
        $this->db->where('id_produk', $id);
        return $this->db->update($this->table);
    }

    /**
     * Best seller — KUK 020: Agregasi GROUP BY + SUM
     */
    public function getBestSeller($limit = 5)
    {
        $this->db->select('p.nama_produk, SUM(d.qty) as total_terjual');
        $this->db->from('detail_transaksi d');
        $this->db->join('produk p', 'd.id_produk = p.id_produk');
        $this->db->group_by('d.id_produk');
        $this->db->order_by('total_terjual', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

	public function updateStok($id_produk, $stok_baru)
	{
		return $this->db->where('id_produk', $id_produk)
			->update($this->table, ['stok' => $stok_baru]);
	}
}
