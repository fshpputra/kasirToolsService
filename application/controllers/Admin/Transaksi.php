<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Transaksi Controller
 * KUK 021: CRUD Transaksi (Create, Read, Update, Delete)
 * KUK 022: Algoritma & Logika — validasi, kalkulasi, rollback stok
 * KUK 025: Error Handling — try/catch
 * KUK 028: Otorisasi via Admin_Controller
 * KUK 031: Pagination
 */
class Transaksi extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Transaksi_model');
        $this->load->model('Produk_model');
        $this->load->model('Konsumen_model');
        $this->load->model('Garansi_model');
    }

    // ══════════════════════════════════════════════════
    // CREATE — Form & Proses Transaksi Baru
    // ══════════════════════════════════════════════════

    /**
     * Form transaksi baru
     */
    public function index()
    {
        $this->checkAccess([1, 2]);
        $data = $this->baseData('Transaksi Baru');
        $data['konsumen']  = $this->Konsumen_model->getAll();
        $data['produk']    = $this->Produk_model->getAvailable();
        $data['date']      = date('YmdHis');
        $data['view_name'] = 'admin/transaksi/index';
        $this->load->view('admin/templates/index', $data);
    }

    /**
     * AJAX: Get produk yang stoknya ada
     */
    public function getProdukByStok()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $this->checkAccess([1, 2]);
        echo json_encode($this->Produk_model->getAvailable());
    }

    /**
     * AJAX: Get produk by ID
     */
    public function produkById()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $this->checkAccess([1, 2]);
        $id = $this->input->post('idprod', true);
        echo json_encode($this->Produk_model->getById($id));
    }

    /**
     * AJAX: Get customer by ID (untuk isi alamat & whatsapp)
     * Mengembalikan format ARRAY agar kompatibel dengan JS: response.data[0]
     */
    public function customerAJAX_get()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $this->checkAccess([1, 2]);

        $id    = $this->input->post('id', true);
        // Pakai getWhere yang return result() = array of objects
        $check = $this->Konsumen_model->getWhere(['id_konsumen' => $id]);

        if ($check) {
            echo json_encode(['status' => true, 'data' => $check]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan.']);
        }
    }

    /**
     * AJAX: Simpan transaksi baru
     * KUK 022: Validasi logika bisnis (duplikat produk, stok, qty)
     * KUK 025: try/catch
     */
    public function penjualan_post()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $this->checkAccess([1, 2]);

        try {
            // Data langsung dari POST (form.serialize() kirim langsung)
            $postData = $this->input->post(null, true);

            // Validasi field wajib
            $required = ['customers', 'product', 'qty', 'totalAll', 'payment'];
            foreach ($required as $field) {
                if (!isset($postData[$field]) || empty($postData[$field])) {
                    echo json_encode(['status' => false, 'message' => "Field {$field} wajib diisi."]);
                    return;
                }
            }

            $inv = 'TRX-' . $postData['invoice'];

            // Cek invoice duplikat
            if ($this->Transaksi_model->getByInvoice($inv)) {
                echo json_encode(['status' => false, 'message' => 'Invoice duplikat. Refresh halaman.']);
                return;
            }

            // Cek customer exists
            if (!$this->Konsumen_model->getById($postData['customers'])) {
                echo json_encode(['status' => false, 'message' => 'Customer tidak ditemukan.']);
                return;
            }

            // Validasi produk & stok
            $validationResult = $this->_validateProducts($postData['product'], $postData['qty']);
            if ($validationResult !== true) {
                echo json_encode(['status' => false, 'message' => $validationResult]);
                return;
            }

            // Validasi payment
            if (!in_array($postData['payment'], ['1', '2', 1, 2])) {
                echo json_encode(['status' => false, 'message' => 'Jenis pembayaran tidak valid.']);
                return;
            }

            // Simpan transaksi
            $idUser = $this->currentUser->id_pegawai;
            $result = $this->Transaksi_model->createTransaksi($idUser, $inv, $postData);

            if ($result) {
                echo json_encode(['status' => true, 'message' => 'Transaksi berhasil disimpan!']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal menyimpan transaksi.']);
            }

        } catch (Exception $e) {
            log_message('error', 'Transaksi post error: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Terjadi kesalahan sistem.']);
        }
    }

    // ══════════════════════════════════════════════════
    // READ — List & Detail
    // ══════════════════════════════════════════════════

    /**
     * List transaksi dengan pagination (KUK 031)
     */
    public function list()
    {
        $this->checkAccess([1, 2]);

        $this->load->library('pagination');
        $config['base_url']    = base_url('Admin/Transaksi/list');
        $config['total_rows']  = $this->Transaksi_model->countTransaksi();
        $config['per_page']    = 10;
        $config['uri_segment'] = 4;
        $config['full_tag_open']   = '<ul class="pagination">';
        $config['full_tag_close']  = '</ul>';
        $config['num_tag_open']    = '<li class="page-item">';
        $config['num_tag_close']   = '</li>';
        $config['cur_tag_open']    = '<li class="page-item active"><a class="page-link">';
        $config['cur_tag_close']   = '</a></li>';
        $config['attributes']      = ['class' => 'page-link'];
        $config['prev_tag_open']   = '<li class="page-item">';
        $config['prev_tag_close']  = '</li>';
        $config['next_tag_open']   = '<li class="page-item">';
        $config['next_tag_close']  = '</li>';
        $this->pagination->initialize($config);
        $offset = $this->uri->segment(4) ? $this->uri->segment(4) : 0;

        $data = $this->baseData('Daftar Transaksi');
        $data['log']           = $this->Transaksi_model->getListPaginated($config['per_page'], $offset);
        $data['pagination']    = $this->pagination->create_links();
        $data['daily_total']   = $this->Transaksi_model->getRevenueToday();
        $data['monthly_total'] = $this->Transaksi_model->getRevenueThisMonth();
        $data['view_name']     = 'admin/transaksi/list';
        $this->load->view('admin/templates/index', $data);
    }

    /**
     * Detail semua transaksi
     */

	public function getDetail_AJAX()
	{
		if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
		$this->checkAccess([1, 2]);

		$invoice = $this->input->post('invoice', true);
		if (!$invoice) {
			echo json_encode(['status' => false, 'message' => 'Invoice tidak valid.']);
			return;
		}

		$header = $this->Transaksi_model->getListWithJoin($invoice);
		$items  = $this->Transaksi_model->getDetailWithJoin($invoice);
		$garansi = $this->Transaksi_model->getGaransiByInvoice($invoice);

		if (!$header) {
			echo json_encode(['status' => false, 'message' => 'Transaksi tidak ditemukan.']);
			return;
		}

		// Tambah info garansi ke header
		if ($garansi) $header->masa_berlaku = $garansi->masa_berlaku;

		echo json_encode([
			'status' => true,
			'header' => $header,
			'items'  => $items
		]);
	}

    public function detail()
    {
        $this->checkAccess([1, 2]);
        $data = $this->baseData('Detail Transaksi');
        $data['log']       = $this->Transaksi_model->getDetailWithJoin();
        $data['view_name'] = 'admin/transaksi/detail';
        $this->load->view('admin/templates/index', $data);
    }

    /**
     * Garansi list
     */
    public function garansi()
    {
        $this->checkAccess([1, 2]);
        $data = $this->baseData('Garansi');
        $data['log']       = $this->Garansi_model->getAllWithJoin();
        $data['view_name'] = 'admin/garansi/index';
        $this->load->view('admin/templates/index', $data);
    }

    // ══════════════════════════════════════════════════
    // EDIT / UPDATE TRANSAKSI
    // ══════════════════════════════════════════════════

    /**
     * Form edit transaksi — load data existing
     */
    public function edit($inv)
    {
        $this->checkAccess([1, 2]);

        // Decode invoice dari URL
        $inv = urldecode($inv);

        // Ambil data header transaksi
        $transaksi = $this->Transaksi_model->getListWithJoin($inv);
        if (!$transaksi) {
            $this->session->set_flashdata('flash-error', 'Transaksi tidak ditemukan.');
            redirect('Admin/Transaksi/list');
        }

        // Ambil detail transaksi (item produk)
        $details = $this->Transaksi_model->getDetailWithJoin($inv);

        // Ambil garansi
        $garansiData = $this->Transaksi_model->getGaransiByInvoice($inv);

        // Parse garansi value
        $garansiLongtime = 0;
        $garansiUnit     = 'Hari';
        if ($garansiData && $garansiData->masa_berlaku !== 'Tanpa Garansi') {
            $parts = explode(' ', $garansiData->masa_berlaku);
            if (count($parts) >= 2) {
                $garansiLongtime = (int) $parts[0];
                $garansiUnit     = $parts[1];
            }
        }

        $data = $this->baseData('Edit Transaksi');
        $data['transaksi']        = $transaksi;
        $data['details']          = $details;
        $data['garansi_data']     = $garansiData;
        $data['garansi_longtime'] = $garansiLongtime;
        $data['garansi_unit']     = $garansiUnit;
        $data['konsumen']         = $this->Konsumen_model->getAll();
        $data['produk']           = $this->Produk_model->getAll(); // Semua produk (bukan hanya stok>0)
        $data['view_name']        = 'admin/transaksi/edit';
        $this->load->view('admin/templates/index', $data);
    }

    /**
     * AJAX: Proses update transaksi
     * KUK 022: Validasi + rollback stok lama + apply stok baru
     */
    public function update_post()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $this->checkAccess([1, 2]);

        try {
            $postData = $this->input->post(null, true);

            // Validasi field wajib
            if (!isset($postData['invoice']) || empty($postData['invoice'])) {
                echo json_encode(['status' => false, 'message' => 'Invoice tidak valid.']);
                return;
            }

            $inv = $postData['invoice']; // Sudah lengkap termasuk prefix TRX-

            // Cek transaksi exists
            $existing = $this->Transaksi_model->getByInvoice($inv);
            if (!$existing) {
                echo json_encode(['status' => false, 'message' => 'Transaksi tidak ditemukan.']);
                return;
            }

            $required = ['customers', 'product', 'qty', 'payment'];
            foreach ($required as $field) {
                if (!isset($postData[$field]) || empty($postData[$field])) {
                    echo json_encode(['status' => false, 'message' => "Field {$field} wajib diisi."]);
                    return;
                }
            }

            // Cek customer
            if (!$this->Konsumen_model->getById($postData['customers'])) {
                echo json_encode(['status' => false, 'message' => 'Customer tidak ditemukan.']);
                return;
            }

            // Validasi produk & stok (dengan memperhitungkan stok yang akan di-rollback)
            $validationResult = $this->_validateProductsForUpdate(
                $postData['product'],
                $postData['qty'],
                $inv
            );
            if ($validationResult !== true) {
                echo json_encode(['status' => false, 'message' => $validationResult]);
                return;
            }

            // Validasi payment
            if (!in_array($postData['payment'], ['1', '2', 1, 2])) {
                echo json_encode(['status' => false, 'message' => 'Jenis pembayaran tidak valid.']);
                return;
            }

            // Update transaksi
            $result = $this->Transaksi_model->updateTransaksi($inv, $postData);

            if ($result) {
                echo json_encode(['status' => true, 'message' => 'Transaksi berhasil diupdate!']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal update transaksi.']);
            }

        } catch (Exception $e) {
            log_message('error', 'Update transaksi error: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Terjadi kesalahan sistem.']);
        }
    }

    // ══════════════════════════════════════════════════
    // DELETE TRANSAKSI
    // ══════════════════════════════════════════════════

    /**
     * AJAX: Hapus transaksi (rollback stok + hapus semua data terkait)
     * KUK 044: Harus POST method
     */
    public function delete_post()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');
        $this->checkAccess([1]);

        try {
            $inv = $this->input->post('invoice', true);

            if (empty($inv)) {
                echo json_encode(['status' => false, 'message' => 'Invoice tidak valid.']);
                return;
            }

            $existing = $this->Transaksi_model->getByInvoice($inv);
            if (!$existing) {
                echo json_encode(['status' => false, 'message' => 'Transaksi tidak ditemukan.']);
                return;
            }

            $result = $this->Transaksi_model->deleteTransaksi($inv);

            if ($result) {
                echo json_encode(['status' => true, 'message' => 'Transaksi berhasil dihapus!']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal menghapus transaksi.']);
            }

        } catch (Exception $e) {
            log_message('error', 'Delete transaksi error: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Terjadi kesalahan sistem.']);
        }
    }

    // ══════════════════════════════════════════════════
    // PRIVATE VALIDATION HELPERS
    // ══════════════════════════════════════════════════

    /**
     * Validasi produk untuk CREATE
     * Cek: duplikat, exists, qty > 0, stok cukup
     */
    private function _validateProducts($produkArr, $qtyArr)
    {
        // Cek duplikat produk
        if (count($produkArr) != count(array_unique($produkArr))) {
            return 'Terdapat produk duplikat.';
        }

        foreach ($produkArr as $i => $prd) {
            $check = $this->Produk_model->getById($prd);
            if (!$check) {
                return 'Produk tidak ditemukan.';
            }
            if ((int) $qtyArr[$i] <= 0) {
                return 'Qty harus lebih dari 0.';
            }
            if ((int) $qtyArr[$i] > $check->stok) {
                return "Stok {$check->nama_produk} tidak cukup (tersedia: {$check->stok}).";
            }
        }
        return true;
    }

    /**
     * Validasi produk untuk UPDATE
     * Memperhitungkan stok yang akan di-rollback dari transaksi lama
     */
    private function _validateProductsForUpdate($produkArr, $qtyArr, $inv)
    {
        // Cek duplikat produk
        if (count($produkArr) != count(array_unique($produkArr))) {
            return 'Terdapat produk duplikat.';
        }

        // Ambil detail lama untuk hitung available stok setelah rollback
        $oldDetails = $this->Transaksi_model->getDetailByInvoice($inv);
        $rollbackMap = [];
        foreach ($oldDetails as $old) {
            $rollbackMap[$old->id_produk] = (int) $old->qty;
        }

        foreach ($produkArr as $i => $prd) {
            $check = $this->Produk_model->getById($prd);
            if (!$check) {
                return 'Produk tidak ditemukan.';
            }
            if ((int) $qtyArr[$i] <= 0) {
                return 'Qty harus lebih dari 0.';
            }

            // Stok available = stok sekarang + rollback dari transaksi lama
            $rollback      = isset($rollbackMap[$prd]) ? $rollbackMap[$prd] : 0;
            $availableStok = $check->stok + $rollback;

            if ((int) $qtyArr[$i] > $availableStok) {
                return "Stok {$check->nama_produk} tidak cukup (tersedia: {$availableStok}).";
            }
        }
        return true;
    }

	public function printThermal($inv = NULL)
	{
		$this->checkAccess([1, 2]);

		if ($inv == NULL) {
			$this->session->set_flashdata('flash-error', 'Invoice tidak valid.');
			redirect('Admin/Transaksi/list');
		}

		$inv = urldecode($inv);

		$transaksi = $this->Transaksi_model->getListWithJoin($inv);
		if (!$transaksi) {
			$this->session->set_flashdata('flash-error', 'Transaksi tidak ditemukan.');
			redirect('Admin/Transaksi/list');
		}

		$data['transaksi'] = $transaksi;
		$data['details']   = $this->Transaksi_model->getDetailWithJoin($inv);
		$data['garansi']   = $this->Transaksi_model->getGaransiByInvoice($inv);
		$data['users']     = $this->currentUser;

		$this->load->view('admin/transaksi/print/thermal', $data);
	}
}
