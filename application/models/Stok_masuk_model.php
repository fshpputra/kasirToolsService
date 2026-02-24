<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Stok_masuk_model extends CI_Model
{
	protected $table = 'stok_masuk';


	/**
	 * Tambah batch stok masuk baru
	 */
	public function addBatch($id_produk, $qty, $hrg_modal, $tanggal, $keterangan = '')
	{
		$this->db->insert($this->table, [
			'id_produk'     => $id_produk,
			'tanggal_masuk' => $tanggal,
			'qty_masuk'     => $qty,
			'qty_sisa'      => $qty,
			'hrg_modal'     => $hrg_modal,
			'keterangan'    => $keterangan,
		]);
		return $this->db->insert_id();
	}

	/**
	 * Ambil batch FIFO (paling lama dulu) yang masih ada sisa
	 */
	public function getFIFO($id_produk)
	{
		return $this->db
			->where('id_produk', $id_produk)
			->where('qty_sisa >', 0)
			->order_by('tanggal_masuk', 'ASC')
			->order_by('id_stok_masuk', 'ASC')
			->get($this->table)
			->result();
	}

	/**
	 * Kurangi qty_sisa batch (FIFO saat penjualan)
	 * Return: array log pengurangan per batch
	 */
	public function deductFIFO($id_produk, $qty_jual)
	{
		$batches = $this->getFIFO($id_produk);
		$remaining = $qty_jual;
		$log = [];

		foreach ($batches as $batch) {
			if ($remaining <= 0) break;

			$ambil = min($batch->qty_sisa, $remaining);
			$new_sisa = $batch->qty_sisa - $ambil;

			$this->db->where('id_stok_masuk', $batch->id_stok_masuk)
				->update($this->table, ['qty_sisa' => $new_sisa]);

			$log[] = [
				'id_stok_masuk' => $batch->id_stok_masuk,
				'tanggal_masuk' => $batch->tanggal_masuk,
				'diambil'       => $ambil,
				'sisa'          => $new_sisa,
				'hrg_modal'     => $batch->hrg_modal,
			];

			$remaining -= $ambil;
		}

		return $log;
	}

	/**
	 * Kembalikan stok saat transaksi dihapus/diupdate (rollback FIFO)
	 * Kembalikan ke batch paling baru dulu (LIFO rollback)
	 */
	public function rollbackFIFO($id_produk, $qty_kembali)
	{
		$batches = $this->db
			->where('id_produk', $id_produk)
			->order_by('tanggal_masuk', 'DESC')
			->order_by('id_stok_masuk', 'DESC')
			->get($this->table)
			->result();

		$remaining = $qty_kembali;

		foreach ($batches as $batch) {
			if ($remaining <= 0) break;

			$bisa_kembali = $batch->qty_masuk - $batch->qty_sisa;
			$kembali = min($bisa_kembali, $remaining);
			$new_sisa = $batch->qty_sisa + $kembali;

			$this->db->where('id_stok_masuk', $batch->id_stok_masuk)
				->update($this->table, ['qty_sisa' => $new_sisa]);

			$remaining -= $kembali;
		}
	}

	/**
	 * Total stok tersedia (sum qty_sisa)
	 */
	public function getTotalStok($id_produk)
	{
		$row = $this->db->select_sum('qty_sisa')
			->where('id_produk', $id_produk)
			->get($this->table)
			->row();
		return $row ? (int)$row->qty_sisa : 0;
	}

	/**
	 * List semua batch per produk (untuk tampilan)
	 */
	public function getBatchByProduk($id_produk)
	{
		return $this->db
			->where('id_produk', $id_produk)
			->order_by('tanggal_masuk', 'ASC')
			->get($this->table)
			->result();
	}

	/**
	 * List semua stok masuk dengan JOIN produk (untuk halaman list)
	 */
	public function getAllWithJoin($limit = 20, $offset = 0)
	{
		return $this->db
			->select('sm.*, p.nama_produk, p.kode_produk')
			->from('stok_masuk sm')
			->join('produk p', 'p.id_produk = sm.id_produk')
			->order_by('sm.tanggal_masuk', 'DESC')
			->order_by('sm.id_stok_masuk', 'DESC')
			->limit($limit, $offset)
			->get()
			->result();
	}

	public function countAll()
	{
		return $this->db->count_all($this->table);
	}
}
