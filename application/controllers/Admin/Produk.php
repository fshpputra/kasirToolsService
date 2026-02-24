<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Produk Controller
 * KUK 021: CRUD
 * KUK 023: Form & Validasi
 * KUK 024: Upload File Multimedia
 * KUK 025: Debugging & Error Handling
 * KUK 028: Otorisasi via Admin_Controller
 * KUK 031: Pagination
 */
class Produk extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->library('pagination');
    }

    /**
     * List produk dengan Pagination (KUK 031)
     */
    public function index()
    {
        $this->checkAccess([1, 2, 3]);

        // KUK 031: Server-side Pagination
        $config['base_url']    = base_url('Admin/Produk/index');
        $config['total_rows']  = $this->Produk_model->countAll();
        $config['per_page']    = 10;
        $config['uri_segment'] = 4;

        // Styling pagination Bootstrap
        $config['full_tag_open']   = '<ul class="pagination">';
        $config['full_tag_close']  = '</ul>';
        $config['first_link']      = '&laquo;';
        $config['last_link']       = '&raquo;';
        $config['num_tag_open']    = '<li class="page-item">';
        $config['num_tag_close']   = '</li>';
        $config['cur_tag_open']    = '<li class="page-item active"><a class="page-link">';
        $config['cur_tag_close']   = '</a></li>';
        $config['attributes']      = ['class' => 'page-link'];
        $config['prev_tag_open']   = '<li class="page-item">';
        $config['prev_tag_close']  = '</li>';
        $config['next_tag_open']   = '<li class="page-item">';
        $config['next_tag_close']  = '</li>';
        $config['first_tag_open']  = '<li class="page-item">';
        $config['first_tag_close'] = '</li>';
        $config['last_tag_open']   = '<li class="page-item">';
        $config['last_tag_close']  = '</li>';

        $this->pagination->initialize($config);

        $offset = $this->uri->segment(4) ? $this->uri->segment(4) : 0;

        $data = $this->baseData('Produk');
        $data['list']       = $this->Produk_model->getPaginated($config['per_page'], $offset);
        $data['pagination'] = $this->pagination->create_links();
        $data['start_no']   = $offset + 1;
        $data['view_name']  = 'admin/produk/index';
        $this->load->view('admin/templates/index', $data);
    }

    /**
     * Tambah produk + Upload gambar (KUK 024)
     */
    public function add()
    {
        $this->checkAccess([1, 3]);

        $rules = $this->Produk_model->rules();
        $this->form_validation->set_rules($rules);

        if ($this->form_validation->run() == false) {
            $data = $this->baseData('Tambah Produk');
            $data['view_name'] = 'admin/produk/add';
            $this->load->view('admin/templates/index', $data);
        } else {
            // KUK 025: try/catch
            try {
                // KUK 024: Upload file multimedia
                $gambar = $this->_uploadGambar();

                $postData = $this->input->post(null, true);
                $result   = $this->Produk_model->store($postData, $gambar);

                if ($result) {
                    log_message('info', 'Produk ditambahkan ID: ' . $result . ' oleh user: ' . $this->currentUser->id_pegawai);
                    $this->session->set_flashdata('flash-success', 'Produk berhasil disimpan.');
                } else {
                    $this->session->set_flashdata('flash-error', 'Gagal menyimpan produk.');
                }
            } catch (Exception $e) {
                log_message('error', 'Tambah produk error: ' . $e->getMessage());
                $this->session->set_flashdata('flash-error', 'Terjadi kesalahan: ' . $e->getMessage());
            }
            redirect('Admin/Produk');
        }
    }

    /**
     * Edit produk + Update gambar (KUK 024)
     */
    public function edit($id)
    {
        $this->checkAccess([1, 3]);
        $id = decrypt_url($id);
        $check = $this->Produk_model->getById($id);

        if (!$check) {
            $this->session->set_flashdata('flash-error', 'Produk tidak ditemukan.');
            redirect('Admin/Produk');
        }

        $rules = $this->Produk_model->rules(true);
        $this->form_validation->set_rules($rules);

        if ($this->form_validation->run() == false) {
            $data = $this->baseData('Edit Produk');
            $data['list']      = $check;
            $data['view_name'] = 'admin/produk/edit';
            $this->load->view('admin/templates/index', $data);
        } else {
            try {
                $gambar = $this->_uploadGambar();

                // KUK 024: Hapus file gambar lama jika ada gambar baru
                if ($gambar && !empty($check->gambar)) {
                    $oldFile = './uploads/produk/' . $check->gambar;
                    if (file_exists($oldFile)) {
                        unlink($oldFile);
                        log_message('info', 'Gambar lama dihapus: ' . $check->gambar);
                    }
                }

                $postData = $this->input->post(null, true);
                $result   = $this->Produk_model->updateProduk($id, $postData, $gambar);

                if ($result) {
                    log_message('info', 'Produk diupdate ID: ' . $id . ' oleh user: ' . $this->currentUser->id_pegawai);
                    $this->session->set_flashdata('flash-success', 'Produk berhasil diupdate.');
                } else {
                    $this->session->set_flashdata('flash-error', 'Gagal update produk.');
                }
            } catch (Exception $e) {
                log_message('error', 'Edit produk error: ' . $e->getMessage());
                $this->session->set_flashdata('flash-error', 'Terjadi kesalahan.');
            }
            redirect('Admin/Produk');
        }
    }

    /**
     * Hapus produk — POST only (KUK 044: delete harus POST)
     */
    public function delete($id)
    {
        $this->checkAccess([1, 3]);

        // KUK 044: Pastikan request POST (bukan GET)
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $id    = decrypt_url($id);
        $check = $this->Produk_model->getById($id);

        if ($check) {
            try {
                // KUK 024: Hapus file gambar saat produk dihapus
                if (!empty($check->gambar)) {
                    $filePath = './uploads/produk/' . $check->gambar;
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                }

                $delete = $this->Produk_model->deleteProduk($id);
                if ($delete) {
                    log_message('info', 'Produk dihapus ID: ' . $id);
                    $this->session->set_flashdata('flash-success', 'Produk berhasil dihapus.');
                } else {
                    $this->session->set_flashdata('flash-error', 'Produk tidak bisa dihapus (ada transaksi terkait).');
                }
            } catch (Exception $e) {
                log_message('error', 'Hapus produk error: ' . $e->getMessage());
                $this->session->set_flashdata('flash-error', 'Terjadi kesalahan.');
            }
        } else {
            $this->session->set_flashdata('flash-error', 'Produk tidak ditemukan.');
        }
        redirect('Admin/Produk');
    }

    /**
     * Private: Upload gambar produk (KUK 024)
     * @return string|null filename atau null
     */
    private function _uploadGambar()
    {
        if (empty($_FILES['gambar']['name'])) {
            return null;
        }

        // KUK 024: Konfigurasi upload
        $config['upload_path']   = './uploads/produk/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size']      = 2048; // 2MB
        $config['encrypt_name']  = true;

        // Buat folder jika belum ada
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, true);
        }

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('gambar')) {
            $fileData = $this->upload->data();
            log_message('info', 'Upload gambar berhasil: ' . $fileData['file_name']);
            return $fileData['file_name'];
        } else {
            $error = $this->upload->display_errors('', '');
            log_message('error', 'Upload gambar gagal: ' . $error);
            throw new Exception('Upload gagal: ' . $error);
        }
    }
}
