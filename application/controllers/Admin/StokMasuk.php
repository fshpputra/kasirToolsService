<?php
defined('BASEPATH') or exit('No direct script access allowed');

class StokMasuk extends Admin_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Stok_masuk_model');
		$this->load->model('Produk_model');
	}

	public function index()
	{
		$this->checkAccess([1, 2]);

		$data = $this->baseData('Stok Masuk');
		$data['list']      = $this->Stok_masuk_model->getAllWithJoin(50, 0);
		$data['produk']    = $this->Produk_model->getAll();
		$data['view_name'] = 'admin/stok_masuk/index';
		$this->load->view('admin/templates/index', $data);
	}

	/**
	 * AJAX: Tambah stok masuk baru
	 */
	public function store()
	{
		$this->checkAccess([1, 2]);
		if (!$this->input->is_ajax_request()) exit('No direct script access allowed');

		try {
			$id_produk   = $this->input->post('id_produk', true);
			$qty         = (int)$this->input->post('qty', true);
			$hrg_modal   = (int)$this->input->post('hrg_modal', true);
			$tanggal     = $this->input->post('tanggal', true);
			$keterangan  = $this->input->post('keterangan', true);

			if (!$id_produk || $qty <= 0 || $hrg_modal <= 0 || !$tanggal) {
				echo json_encode(['status' => false, 'message' => 'Semua field wajib diisi dengan benar.']);
				return;
			}

			$produk = $this->Produk_model->getById($id_produk);
			if (!$produk) {
				echo json_encode(['status' => false, 'message' => 'Produk tidak ditemukan.']);
				return;
			}

			// 1. Tambah batch baru
			$this->Stok_masuk_model->addBatch($id_produk, $qty, $hrg_modal, $tanggal, $keterangan);

			// 2. Update stok di tabel produk
			$stok_baru = $produk->stok + $qty;
			$this->Produk_model->updateStok($id_produk, $stok_baru);

			log_message('info', "Stok masuk: produk #{$id_produk} +{$qty} unit");
			echo json_encode(['status' => true, 'message' => "Stok berhasil ditambahkan! +{$qty} unit {$produk->nama_produk}"]);

		} catch (Exception $e) {
			log_message('error', 'StokMasuk store error: ' . $e->getMessage());
			echo json_encode(['status' => false, 'message' => 'Terjadi kesalahan sistem.']);
		}
	}

	/**
	 * AJAX: Get batch per produk
	 */
	public function getBatch()
	{
		if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
		$this->checkAccess([1, 2]);

		$id_produk = $this->input->post('id_produk', true);
		$batches   = $this->Stok_masuk_model->getBatchByProduk($id_produk);
		$total     = $this->Stok_masuk_model->getTotalStok($id_produk);

		echo json_encode(['status' => true, 'batches' => $batches, 'total_stok' => $total]);
	}
}
