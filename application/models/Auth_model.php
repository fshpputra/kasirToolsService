<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Auth_model
 * KUK 027: Autentikasi — password_hash, login, register, logout
 * KUK 026: Session & Cookie
 */
class Auth_model extends CI_Model
{
    private $_table     = 'pegawai';
    const SESSION_KEY   = 'idEmpl';

    /**
     * Rules validasi login
     */
    public function loginRules()
    {
        return [
            ['field' => 'email',    'label' => 'Email',    'rules' => 'trim|required|valid_email|max_length[50]'],
            ['field' => 'password', 'label' => 'Password', 'rules' => 'trim|required|max_length[50]']
        ];
    }

    /**
     * Rules validasi register
     */
    public function registerRules()
    {
        return [
            ['field' => 'nama',     'label' => 'Nama',     'rules' => 'trim|required|max_length[30]'],
            ['field' => 'email',    'label' => 'Email',    'rules' => 'trim|required|valid_email|max_length[50]|is_unique[pegawai.email_pegawai]'],
            ['field' => 'password', 'label' => 'Password', 'rules' => 'trim|required|min_length[6]|max_length[50]'],
            ['field' => 'password_confirm', 'label' => 'Konfirmasi Password', 'rules' => 'trim|required|matches[password]']
        ];
    }

    /**
     * Proses login — menggunakan password_verify (KUK 027, 044)
     */
    public function login($email, $password)
    {
        $this->db->where('email_pegawai', $email);
        $user = $this->db->get($this->_table)->row();

        if (!$user) {
            return ['status' => false, 'message' => 'Email tidak terdaftar'];
        }

        // KUK 044: Gunakan password_verify (one-way hash, tidak bisa di-decrypt)
        if (!password_verify($password, $user->password)) {
            log_message('info', 'Login gagal untuk email: ' . $email);
            return ['status' => false, 'message' => 'Password tidak benar'];
        }

        // Set session
        $this->session->set_userdata([self::SESSION_KEY => $user->id_pegawai]);
        log_message('info', 'Login berhasil: ' . $email . ' (ID: ' . $user->id_pegawai . ')');

        return ['status' => true, 'message' => 'Berhasil login'];
    }

    /**
     * Proses registrasi — menggunakan password_hash (KUK 027)
     */
    public function register($nama, $email, $password)
    {
        $data = [
            'nama_pegawai'  => $nama,
            'email_pegawai' => $email,
            'password'      => password_hash($password, PASSWORD_DEFAULT), // KUK 044: secure hash
            'role'          => 2 // default role = kasir
        ];

        $this->db->insert($this->_table, $data);
        $insertId = $this->db->insert_id();

        if ($insertId) {
            log_message('info', 'Register berhasil: ' . $email . ' (ID: ' . $insertId . ')');
        }

        return $insertId;
    }

    /**
     * Ambil data user yang sedang login
     */
    public function current_admin()
    {
        if (!$this->session->has_userdata(self::SESSION_KEY)) {
            return null;
        }

        $user_id = $this->session->userdata(self::SESSION_KEY);
        return $this->db->get_where($this->_table, ['id_pegawai' => $user_id])->row();
    }

    /**
     * Logout — hapus session
     */
    public function logout()
    {
        $userId = $this->session->userdata(self::SESSION_KEY);
        $this->session->unset_userdata(self::SESSION_KEY);
        log_message('info', 'Logout user ID: ' . $userId);
        return !$this->session->has_userdata(self::SESSION_KEY);
    }
}
