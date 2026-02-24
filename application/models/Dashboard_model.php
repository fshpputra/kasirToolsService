<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Dashboard_model
 * KUK 020: Query SQL — SUM, COUNT, GROUP BY, Agregasi
 * KUK 032: Clean Code / SOLID
 */
class Dashboard_model extends CI_Model
{
    /**
     * Total revenue — SUM(total_biaya)
     */
    public function getTotalRevenue($dateFrom = null, $dateTo = null)
    {
        $this->db->select_sum('total_biaya', 'total_revenue');
        $this->db->from('transaksi');
        $this->_applyDateFilter($dateFrom, $dateTo);
        $row = $this->db->get()->row();
        return $row ? (float) $row->total_revenue : 0;
    }

    /**
     * Total profit — SUM(harga_jual - harga_modal) * qty
     */
    public function getTotalProfit($dateFrom = null, $dateTo = null)
    {
        $this->db->select('SUM((d.harga_jual - d.harga_modal) * d.qty) as total_profit');
        $this->db->from('detail_transaksi d');
        $this->db->join('transaksi t', 'd.id_transaksi = t.id_transaksi');
        $this->_applyDateFilter($dateFrom, $dateTo, 't');
        $row = $this->db->get()->row();
        return $row ? (float) $row->total_profit : 0;
    }

    /**
     * Jumlah transaksi — COUNT(*)
     */
    public function getTransaksiCount($dateFrom = null, $dateTo = null)
    {
        $this->db->from('transaksi');
        $this->_applyDateFilter($dateFrom, $dateTo);
        return $this->db->count_all_results();
    }

    /**
     * Jumlah produk terjual — SUM(qty)
     */
    public function getTotalItemTerjual($dateFrom = null, $dateTo = null)
    {
        $this->db->select_sum('d.qty', 'total_item');
        $this->db->from('detail_transaksi d');
        $this->db->join('transaksi t', 'd.id_transaksi = t.id_transaksi');
        $this->_applyDateFilter($dateFrom, $dateTo, 't');
        $row = $this->db->get()->row();
        return $row ? (int) $row->total_item : 0;
    }

    /**
     * Revenue per bulan — GROUP BY MONTH (KUK 020)
     */
    public function getRevenuePerBulan($year = null)
    {
        if ($year === null) $year = date('Y');
        $this->db->select('MONTH(tanggal_masuk) as bulan, COUNT(*) as jumlah_trx, SUM(total_biaya) as total');
        $this->db->from('transaksi');
        $this->db->where('YEAR(tanggal_masuk)', $year);
        $this->db->group_by('MONTH(tanggal_masuk)');
        $this->db->order_by('bulan', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Revenue per jenis pembayaran — GROUP BY jenis_pembayaran
     */
    public function getRevenuePerPayment($dateFrom = null, $dateTo = null)
    {
        $this->db->select('jenis_pembayaran, COUNT(*) as jumlah, SUM(total_biaya) as total');
        $this->db->from('transaksi');
        $this->_applyDateFilter($dateFrom, $dateTo);
        $this->db->group_by('jenis_pembayaran');
        return $this->db->get()->result();
    }

    /**
     * Best seller produk — GROUP BY + SUM + ORDER (KUK 020)
     */
    public function getBestSeller($limit = 5)
    {
        $this->db->select('p.nama_produk, SUM(d.qty) as total_terjual, SUM(d.total_harga) as total_pendapatan');
        $this->db->from('detail_transaksi d');
        $this->db->join('produk p', 'd.id_produk = p.id_produk');
        $this->db->group_by('d.id_produk');
        $this->db->order_by('total_terjual', 'DESC');
        $this->db->limit($limit);
        return $this->db->get()->result();
    }

    /**
     * Jumlah konsumen
     */
    public function getKonsumenCount()
    {
        return $this->db->count_all('konsumen');
    }

    /**
     * Jumlah produk
     */
    public function getProdukCount()
    {
        return $this->db->count_all('produk');
    }

    /**
     * Helper: apply date filter
     */
    private function _applyDateFilter($dateFrom, $dateTo, $alias = '')
    {
        $col = $alias ? $alias . '.tanggal_masuk' : 'tanggal_masuk';
        if ($dateFrom) {
            $this->db->where($col . ' >=', $dateFrom . ' 00:00:00');
        }
        if ($dateTo) {
            $this->db->where($col . ' <=', $dateTo . ' 23:59:59');
        }
    }
}
