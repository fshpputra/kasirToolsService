<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Monitor Controller
 * KUK 030: Pemantauan & Debug
 *
 * Menampilkan info sistem, log, memory usage, response time,
 * status database, dan environment.
 */
class Monitor extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Halaman utama monitor
     */
    public function index()
    {
        $this->checkAccess([1]); // Hanya owner

        $startTime = microtime(true);

        $data = $this->baseData('System Monitor');

        // KUK 030: Memory & Performance
        $data['memory_usage']    = round(memory_get_usage() / 1024 / 1024, 2) . ' MB';
        $data['memory_peak']     = round(memory_get_peak_usage() / 1024 / 1024, 2) . ' MB';
        $data['php_version']     = phpversion();
        $data['ci_version']      = CI_VERSION;
        $data['server_software'] = isset($_SERVER['SERVER_SOFTWARE']) ? $_SERVER['SERVER_SOFTWARE'] : 'CLI';
        $data['os']              = php_uname();
		$data['bootstrap_version'] = '4.6.2';   // sesuaikan versi yang dipakai
		$data['jquery_version']   = '3.6.1';    // sesuaikan versi yang dipakai
		$data['adminlte_version'] = '3.2.0';    // sesuaikan versi yang dipakai

        // PHP Extensions
        $data['extensions'] = [
            'pdo_mysql' => extension_loaded('pdo_mysql') ? 'Aktif' : 'Tidak aktif',
            'openssl'   => extension_loaded('openssl')   ? 'Aktif' : 'Tidak aktif',
            'mbstring'  => extension_loaded('mbstring')  ? 'Aktif' : 'Tidak aktif',
            'gd'        => extension_loaded('gd')        ? 'Aktif' : 'Tidak aktif',
            'json'      => extension_loaded('json')      ? 'Aktif' : 'Tidak aktif',
            'fileinfo'  => extension_loaded('fileinfo')  ? 'Aktif' : 'Tidak aktif',
        ];

        // Database info
        try {
            $data['db_driver']  = $this->db->dbdriver;
            $data['db_version'] = $this->db->version();
            $data['db_name']    = $this->db->database;

            // Tabel dan jumlah record
            $tables = $this->db->list_tables();
            $tableInfo = [];
            foreach ($tables as $table) {
                $tableInfo[$table] = $this->db->count_all($table);
            }
            $data['tables'] = $tableInfo;
        } catch (Exception $e) {
            $data['db_error'] = $e->getMessage();
        }

        // KUK 030: Log files
        $logPath  = APPPATH . 'logs/';
        $logFiles = glob($logPath . 'log-*.php');
        rsort($logFiles); // terbaru dulu
        $data['log_files'] = array_slice($logFiles, 0, 10); // 10 terbaru

        // Baca log terbaru
        $data['recent_logs'] = [];
        if (!empty($logFiles)) {
            $latestLog = file_get_contents($logFiles[0]);
            $lines     = explode("\n", $latestLog);
            $lines     = array_filter($lines);
            $data['recent_logs'] = array_slice($lines, -500); // 50 baris terakhir
        }

        // Response time
        $data['response_time'] = round((microtime(true) - $startTime) * 1000, 2) . ' ms';

        $data['view_name'] = 'admin/monitor/index';
        $this->load->view('admin/templates/index', $data);
    }

    /**
     * AJAX: Baca isi log file tertentu (KUK 030)
     */
    public function readLog()
    {
        $this->checkAccess([1]);
        if (!$this->input->is_ajax_request()) exit('No direct script access');

        $file = $this->input->post('file', true);
        $logPath = APPPATH . 'logs/';

        // Sanitasi nama file — hanya izinkan log-YYYY-MM-DD.php
        if (!preg_match('/^log-\d{4}-\d{2}-\d{2}\.php$/', basename($file))) {
            echo json_encode(['status' => false, 'message' => 'File tidak valid.']);
            return;
        }

        $fullPath = $logPath . basename($file);
        if (file_exists($fullPath)) {
            $content = file_get_contents($fullPath);
            $lines   = explode("\n", $content);
            $lines   = array_filter($lines, function ($line) {
                return strpos($line, '<?php') === false && !empty(trim($line));
            });

            // KUK 030: Filter by level
            $level = $this->input->post('level', true);
            if ($level && in_array($level, ['ERROR', 'INFO', 'DEBUG'])) {
                $lines = array_filter($lines, function ($line) use ($level) {
                    return strpos($line, $level) !== false;
                });
            }

            echo json_encode(['status' => true, 'data' => array_values($lines)]);
        } else {
            echo json_encode(['status' => false, 'message' => 'File tidak ditemukan.']);
        }
    }
}
