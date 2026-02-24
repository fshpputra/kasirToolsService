<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Auth Controller
 * KUK 027: Autentikasi — Login & Register
 * KUK 023: Form & Validasi
 * KUK 026: Session & Cookie
 */
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
    }

    /**
     * Halaman Login
     */
    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if ($this->Auth_model->current_admin()) {
            redirect('Admin/Dashboard');
        }

        $rules = $this->Auth_model->loginRules();
        $this->form_validation->set_rules($rules);

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Login';
            $this->load->view('auth/login', $data);
        } else {
            $this->_login();
        }
    }

    /**
     * Proses login
     */
    private function _login()
    {
        $email    = $this->input->post('email', true);
        $password = $this->input->post('password', true);

        $result = $this->Auth_model->login($email, $password);

        if ($result['status']) {
            $this->session->set_flashdata('flash-success', $result['message']);
            redirect('Admin/Dashboard');
        } else {
            $this->session->set_flashdata('flash-error', $result['message']);
            redirect('Auth');
        }
    }

    /**
     * Halaman Register (KUK 027: Registrasi)
     */
    public function register()
    {
        if ($this->Auth_model->current_admin()) {
            redirect('Admin/Dashboard');
        }

        $rules = $this->Auth_model->registerRules();
        $this->form_validation->set_rules($rules);

        if ($this->form_validation->run() == false) {
            $data['title'] = 'Register';
            $this->load->view('auth/register', $data);
        } else {
            $nama     = $this->input->post('nama', true);
            $email    = $this->input->post('email', true);
            $password = $this->input->post('password', true);

            // KUK 025: try/catch
            try {
                $insertId = $this->Auth_model->register($nama, $email, $password);
                if ($insertId) {
                    $this->session->set_flashdata('flash-success', 'Registrasi berhasil! Silakan login.');
                    redirect('Auth');
                } else {
                    $this->session->set_flashdata('flash-error', 'Registrasi gagal.');
                    redirect('Auth/register');
                }
            } catch (Exception $e) {
                log_message('error', 'Register error: ' . $e->getMessage());
                $this->session->set_flashdata('flash-error', 'Terjadi kesalahan sistem.');
                redirect('Auth/register');
            }
        }
    }

    /**
     * Logout
     */
    public function logout()
    {
        $this->Auth_model->logout();
        $this->session->set_flashdata('flash-success', 'Berhasil logout.');
        redirect('Auth');
    }


	public function password()
	{
		echo password_hash('123456', PASSWORD_DEFAULT);
	}
}
