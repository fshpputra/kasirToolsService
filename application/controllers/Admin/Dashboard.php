<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Dashboard Controller
 * KUK 020: Query SQL — menampilkan data agregasi
 * KUK 025: Error handling
 * KUK 028: Otorisasi via Admin_Controller
 */
class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $this->checkAccess([1, 2, 3]);

        // KUK 025: try/catch
        try {
            // Ambil filter tanggal dari POST
            $dateFrom = null;
            $dateTo   = null;

            if ($this->input->post('tgl_a')) {
                $dateFrom = $this->input->post('tgl_a');
                $dateTo   = $this->input->post('tgl_a');
            } elseif ($this->input->post('tgl_x') && $this->input->post('tgl_y')) {
                $dateFrom = $this->input->post('tgl_x');
                $dateTo   = $this->input->post('tgl_y');
            } elseif ($this->input->post('this_month')) {
                $dateFrom = date('Y-m-01');
                $dateTo   = date('Y-m-t');
            } elseif ($this->input->post('last_month')) {
                $dateFrom = date('Y-m-01', strtotime('first day of last month'));
                $dateTo   = date('Y-m-t', strtotime('last day of last month'));
            }

            // KUK 020: Query agregasi — SUM, COUNT, GROUP BY
            $data = $this->baseData('Dashboard');
            $data['total_revenue']    = $this->Dashboard_model->getTotalRevenue($dateFrom, $dateTo);
            $data['total_profit']     = $this->Dashboard_model->getTotalProfit($dateFrom, $dateTo);
            $data['trx_count']        = $this->Dashboard_model->getTransaksiCount($dateFrom, $dateTo);
            $data['total_item']       = $this->Dashboard_model->getTotalItemTerjual($dateFrom, $dateTo);
            $data['revenue_per_bulan'] = $this->Dashboard_model->getRevenuePerBulan();
            $data['revenue_per_payment'] = $this->Dashboard_model->getRevenuePerPayment($dateFrom, $dateTo);
            $data['best_seller']      = $this->Dashboard_model->getBestSeller(5);
            $data['konsumen_count']   = $this->Dashboard_model->getKonsumenCount();
            $data['produk_count']     = $this->Dashboard_model->getProdukCount();
            $data['date_from']        = $dateFrom;
            $data['date_to']          = $dateTo;

            $data['view_name'] = 'admin/dashboard/index';
            $this->load->view('admin/templates/index', $data);

        } catch (Exception $e) {
            log_message('error', 'Dashboard error: ' . $e->getMessage());
            $this->session->set_flashdata('flash-error', 'Gagal memuat data dashboard.');
            $data = $this->baseData('Dashboard');
            $data['view_name'] = 'admin/dashboard/index';
            $this->load->view('admin/templates/index', $data);
        }
    }
}
