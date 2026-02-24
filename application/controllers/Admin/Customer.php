<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Customer Controller
 * KUK 028: Otorisasi via Admin_Controller
 * KUK 025: Error Handling
 */
class Customer extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Konsumen_model');
        $this->load->library('pagination');
    }

    /**
     * List konsumen dengan Pagination (KUK 031)
     */
	public function index()
	{
		$this->checkAccess([1, 2]);

		$search = $this->input->get('search', true) ?? '';
		$sort   = $this->input->get('sort', true) ?? 'id_konsumen';
		$order  = $this->input->get('order', true) ?? 'ASC';
		$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
		if ($page < 1) $page = 1;

		$allowed_sort = ['id_konsumen', 'nama_konsumen', 'alamat', 'no_telepon'];
		if (!in_array($sort, $allowed_sort)) $sort = 'id_konsumen';
		if (!in_array($order, ['ASC', 'DESC'])) $order = 'ASC';

		$per_page   = 5;
		$offset     = ($page - 1) * $per_page;
		$total_rows = $this->Konsumen_model->countFiltered($search);

		// Pagination pakai query string
		$config['base_url']        = base_url('Admin/Customer/index')
			. '?search=' . urlencode($search)
			. '&sort=' . $sort
			. '&order=' . $order
			. '&page=';
		$config['total_rows']      = $total_rows;
		$config['per_page']        = $per_page;
		$config['use_page_numbers'] = TRUE;  // pakai nomor halaman bukan offset
		$config['page_query_string'] = TRUE;  // ← ini kuncinya, CI akan append &per_page=X otomatis
		$config['query_string_segment'] = 'page';
		$config['reuse_query_string'] = FALSE;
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
		$config['prev_link']       = '&laquo;';
		$config['next_link']       = '&raquo;';
		$this->pagination->initialize($config);

		$customers = $this->Konsumen_model->getFiltered($search, $sort, $order, $per_page, $offset);

		$from = $total_rows > 0 ? $offset + 1 : 0;
		$to   = min($offset + $per_page, $total_rows);

		$data = $this->baseData('Customers');
		$data['customers']       = $customers;
		$data['pagination']      = $this->pagination->create_links();
		$data['pagination_info'] = "{$from}–{$to} dari {$total_rows} customer";
		$data['search']          = $search;
		$data['sort']            = $sort;
		$data['order']           = $order;
		$data['view_name']       = 'admin/customer/index';
		$this->load->view('admin/templates/index', $data);
	}

    /**
     * AJAX: Tambah customer
     */
    public function customerAJAX_post()
    {
        $this->checkAccess([1, 2]);
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');

        try {
			$searcharray = [
				'namaCust'   => $this->input->post('namaCust', true),
				'alamatCust' => $this->input->post('alamatCust', true),
				'wacust'     => $this->input->post('wacust', true),
			];

			foreach ($searcharray as $input) {
				if (empty(trim($input))) {
					echo json_encode(['status' => false, 'message' => 'Semua field harus diisi!']);
					return;
				}
			}

            foreach ($searcharray as $input) {
                if (empty(trim($input))) {
                    echo json_encode(['status' => false, 'message' => 'Semua field harus diisi!']);
                    return;
                }
            }

            $tlp = preg_replace('/^0*/', '', $searcharray['wacust']);
            if ($this->Konsumen_model->getByTelepon($tlp)) {
                echo json_encode(['status' => false, 'message' => 'Nomor sudah terdaftar!']);
                return;
            }

            $result = $this->Konsumen_model->store($searcharray);
            if ($result) {
                log_message('info', 'Customer ditambahkan ID: ' . $result);
                echo json_encode(['status' => true, 'message' => 'Berhasil ditambahkan!']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Gagal menyimpan data.']);
            }
        } catch (Exception $e) {
            log_message('error', 'Customer add error: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Terjadi kesalahan sistem.']);
        }
    }

    /**
     * AJAX: Get customer by ID
     */
    public function customerAJAX_get()
    {
        $this->checkAccess([1, 2]);
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');

        $id    = $this->input->post('id', true);
        $check = $this->Konsumen_model->getById($id);

        if ($check) {
            echo json_encode(['status' => true, 'data' => $check]);
        } else {
            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan.']);
        }
    }

    /**
     * Edit customer (KUK 023: Validasi)
     */
    public function edit($id)
    {
        $this->checkAccess([1, 2]);
        $id    = decrypt_url($id);
        $check = $this->Konsumen_model->getById($id);

        if (!$check) {
            $this->session->set_flashdata('flash-error', 'Data tidak ditemukan.');
            redirect('Admin/Customer');
        }

        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[30]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|required|max_length[50]');
        $this->form_validation->set_rules('whatsapp', 'WhatsApp', 'trim|required|max_length[15]');

        $wa       = preg_replace('/^0*/', '', $this->input->post('whatsapp', true));
        $isDupWA  = false;
        if ($wa != $check->no_telepon) {
            $checkWA = $this->Konsumen_model->getByTelepon($wa);
            if ($checkWA) $isDupWA = true;
        }

        if ($this->form_validation->run() == false || $isDupWA) {
            $data = $this->baseData('Edit Customer');
            $data['log']       = $check;
            $data['view_name'] = 'admin/customer/edit';
            if ($isDupWA) $data['wa_error'] = 'Nomor WhatsApp sudah terdaftar.';
            $this->load->view('admin/templates/index', $data);
        } else {
            try {
                $postData = $this->input->post(null, true);
                $update   = $this->Konsumen_model->updateKonsumen($id, $postData);
                if ($update) {
                    log_message('info', 'Customer diupdate ID: ' . $id);
                    $this->session->set_flashdata('flash-success', 'Data berhasil diupdate.');
                } else {
                    $this->session->set_flashdata('flash-error', 'Gagal update data.');
                }
            } catch (Exception $e) {
                log_message('error', 'Customer edit error: ' . $e->getMessage());
                $this->session->set_flashdata('flash-error', 'Terjadi kesalahan.');
            }
            redirect('Admin/Customer');
        }
    }

    /**
     * Hapus customer — POST only (KUK 044)
     */
    public function delete($id)
    {
        $this->checkAccess([1, 2]);
        if ($this->input->method() !== 'post') show_404();

        $id    = decrypt_url($id);
        $check = $this->Konsumen_model->getById($id);

        if ($check) {
            $delete = $this->Konsumen_model->deleteKonsumen($id);
            if ($delete) {
                log_message('info', 'Customer dihapus ID: ' . $id);
                $this->session->set_flashdata('flash-success', 'Data berhasil dihapus.');
            } else {
                $this->session->set_flashdata('flash-error', 'Tidak bisa dihapus (ada transaksi terkait).');
            }
        } else {
            $this->session->set_flashdata('flash-error', 'Data tidak ditemukan.');
        }
        redirect('Admin/Customer');
    }
}
