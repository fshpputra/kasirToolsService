<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Garansi_model
 * KUK 032: Clean Code / SOLID
 */
class Garansi_model extends MY_Model
{
    protected $table      = 'garansi';
    protected $primaryKey = 'id_garansi';

    /**
     * Ambil semua garansi dengan join (KUK 020)
     */
    public function getAllWithJoin()
    {
        $this->db->select('g.*, t.id_transaksi, t.tanggal_masuk, k.nama_konsumen, k.no_telepon');
        $this->db->from('garansi g');
        $this->db->join('transaksi t', 't.id_transaksi = g.id_transaksi');
        $this->db->join('konsumen k', 't.id_konsumen = k.id_konsumen', 'LEFT');
        $this->db->order_by('g.tanggal_awal', 'DESC');
        return $this->db->get()->result();
    }
}
