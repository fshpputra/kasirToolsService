<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Setting Controller — Manajemen Pegawai
 * KUK 028: Otorisasi — hanya role 1 (owner)
 */
class Setting extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pegawai_model');
    }

    public function pegawai()
    {
        $this->checkAccess([1]);
        $data = $this->baseData('Pegawai');
        $data['pegawai']   = $this->Pegawai_model->getAllNonAdmin();
        $data['view_name'] = 'admin/pegawai/index';
        $this->load->view('admin/templates/index', $data);
    }

    public function pegawai_add()
    {
        $this->checkAccess([1]);

        $this->form_validation->set_rules('nama',     'Nama',     'trim|required|max_length[30]');
        $this->form_validation->set_rules('email',    'Email',    'trim|required|valid_email|max_length[50]|is_unique[pegawai.email_pegawai]');
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]|max_length[50]');
        $this->form_validation->set_rules('role',     'Role',     'trim|required|in_list[2,3,4]');

        if ($this->form_validation->run() == false) {
            $data = $this->baseData('Tambah Pegawai');
            $data['view_name'] = 'admin/pegawai/add';
            $this->load->view('admin/templates/index', $data);
        } else {
            try {
                $postData = $this->input->post(null, true);
                $result   = $this->Pegawai_model->store($postData);
                if ($result) {
                    log_message('info', 'Pegawai ditambahkan ID: ' . $result);
                    $this->session->set_flashdata('flash-success', 'Pegawai berhasil ditambahkan.');
                } else {
                    $this->session->set_flashdata('flash-error', 'Gagal menambahkan pegawai.');
                }
            } catch (Exception $e) {
                log_message('error', 'Pegawai add error: ' . $e->getMessage());
                $this->session->set_flashdata('flash-error', 'Terjadi kesalahan.');
            }
            redirect('Admin/Setting/pegawai');
        }
    }

    public function pegawai_edit($id)
    {
        $this->checkAccess([1]);
        $id    = decrypt_url($id);
        $check = $this->Pegawai_model->getById($id);

        if (!$check || $check->role == 1) {
            redirect('Admin/Setting/pegawai');
        }

        $this->form_validation->set_rules('nama', 'Nama', 'trim|required|max_length[30]');
        if ($check->email_pegawai != $this->input->post('email', true)) {
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[50]|is_unique[pegawai.email_pegawai]');
        } else {
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[50]');
        }
        $this->form_validation->set_rules('password', 'Password', 'trim|required|min_length[6]|max_length[50]');

        if ($this->form_validation->run() == false) {
            $data = $this->baseData('Edit Pegawai');
            $data['pegawai']   = $check;
            $data['view_name'] = 'admin/pegawai/edit';
            $this->load->view('admin/templates/index', $data);
        } else {
            try {
                $postData = $this->input->post(null, true);
                $role     = isset($postData['role']) ? $postData['role'] : null;
                $result   = $this->Pegawai_model->updatePegawai($id, $postData, $role);
                if ($result) {
                    log_message('info', 'Pegawai diupdate ID: ' . $id);
                    $this->session->set_flashdata('flash-success', 'Pegawai berhasil diupdate.');
                } else {
                    $this->session->set_flashdata('flash-error', 'Gagal update pegawai.');
                }
            } catch (Exception $e) {
                log_message('error', 'Pegawai edit error: ' . $e->getMessage());
                $this->session->set_flashdata('flash-error', 'Terjadi kesalahan.');
            }
            redirect('Admin/Setting/pegawai');
        }
    }

    public function pegawai_delete($id)
    {
        $this->checkAccess([1]);
        if ($this->input->method() !== 'post') show_404();

        $id    = decrypt_url($id);
        $check = $this->Pegawai_model->getById($id);

        if ($check && $check->role != 1) {
            $delete = $this->Pegawai_model->deletePegawai($id);
            if ($delete) {
                log_message('info', 'Pegawai dihapus ID: ' . $id);
                $this->session->set_flashdata('flash-success', 'Pegawai berhasil dihapus.');
            } else {
                $this->session->set_flashdata('flash-error', 'Tidak bisa dihapus (ada transaksi terkait).');
            }
        } else {
            $this->session->set_flashdata('flash-error', 'Data tidak ditemukan.');
        }
        redirect('Admin/Setting/pegawai');
    }
}
