<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * MY_Controller — Base Controller
 * KUK 028: Otorisasi / Middleware pattern
 * KUK 032: Clean Code / SOLID (Single Responsibility)
 */
class MY_Controller extends CI_Controller
{
    protected $currentUser = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
    }
}

/**
 * Admin_Controller — Base untuk semua halaman admin (butuh login)
 * Menghilangkan duplikasi cek auth di setiap controller
 */
class Admin_Controller extends MY_Controller
{
    protected $currentUser;

    public function __construct()
    {
        parent::__construct();
        $this->currentUser = $this->Auth_model->current_admin();

        if (!$this->currentUser) {
            redirect('Auth');
        }
    }

    /**
     * Cek apakah role user termasuk dalam daftar yang diizinkan
     * @param array $allowedRoles
     */
    protected function checkAccess($allowedRoles)
    {
        if (!in_array($this->currentUser->role, $allowedRoles)) {
            $this->session->set_flashdata('flash-error', 'Anda tidak memiliki akses.');
            redirect('Admin/Dashboard');
        }
    }

    /**
     * Data dasar yang dikirim ke semua view
     */
    protected function baseData($title = '')
    {
        return [
            'title' => $title,
            'users' => $this->currentUser
        ];
    }
}
