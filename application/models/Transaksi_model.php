<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Transaksi_model
 * KUK 020: Query SQL — JOIN, SUM, COUNT, GROUP BY
 * KUK 022: Algoritma & Logika — kalkulasi subtotal, grand total, stok, rollback
 * KUK 025: Error Handling — try/catch, logging
 * KUK 032: Clean Code / SOLID
 */
class Transaksi_model extends MY_Model
{
    protected $table      = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    // ══════════════════════════════════════════════════
    // CREATE TRANSAKSI
    // ══════════════════════════════════════════════════

    /**
     * Simpan transaksi lengkap (header + detail + garansi + update stok)
     * KUK 022: Algoritma loop, kalkulasi, akumulasi
     * KUK 025: try/catch + logging
	 * ADD FIFO
     */
	public function createTransaksi($idUser, $inv, $formData)
	{
		$produk     = $formData['product'];
		$qty        = $formData['qty'];
		$payment    = $formData['payment'];
		$idKonsumen = $formData['customers'];

		try {
			$this->db->trans_start();

			$this->load->model('Produk_model');
			$this->load->model('Stok_masuk_model');

			// Insert header transaksi
			$this->db->insert('transaksi', [
				'id_transaksi'     => $inv,
				'tanggal_masuk'    => date('Y-m-d H:i:s'),
				'total_biaya'      => 0,
				'jenis_pembayaran' => $payment,
				'id_pegawai'       => $idUser,
				'id_konsumen'      => $idKonsumen
			]);

			$fixTotal = 0;

			for ($i = 0; $i < count($produk); $i++) {
				$prd  = $produk[$i];
				$qtyX = (int) $qty[$i];

				$G_prod = $this->Produk_model->getById($prd);

				if ($G_prod && $G_prod->stok > 0) {
					$hargaJual  = $G_prod->hrg_jual;
					$subtotal   = $qtyX * $hargaJual;
					$fixTotal  += $subtotal;

					// Ambil harga modal dari batch FIFO tertua
					$fifoBatches = $this->Stok_masuk_model->getFIFO($prd);
					$hargaModal  = !empty($fifoBatches) ? $fifoBatches[0]->hrg_modal : $G_prod->hrg_modal;

					$this->db->insert('detail_transaksi', [
						'qty'          => $qtyX,
						'harga_modal'  => $hargaModal,
						'harga_jual'   => $hargaJual,
						'total_harga'  => $subtotal,
						'id_transaksi' => $inv,
						'id_produk'    => $prd
					]);

					// Kurangi stok via FIFO (batch terlama dulu)
					$this->Stok_masuk_model->deductFIFO($prd, $qtyX);

					// Sync stok di tabel produk
					$stokBaru = $this->Stok_masuk_model->getTotalStok($prd);
					$this->Produk_model->updateStok($prd, $stokBaru);
				}
			}

			// Update grand total
			$this->db->set('total_biaya', $fixTotal);
			$this->db->where('id_transaksi', $inv);
			$this->db->update('transaksi');

			$this->db->trans_complete();

			if ($this->db->trans_status() === false) {
				log_message('error', 'Transaksi gagal (rollback): ' . $inv);
				return false;
			}

			$this->_insertGaransi($inv, $formData);

			log_message('info', "Transaksi {$inv} berhasil FIFO. Total: {$fixTotal}");
			return true;

		} catch (Exception $e) {
			log_message('error', 'Exception transaksi: ' . $e->getMessage());
			return false;
		}
	}


	// ══════════════════════════════════════════════════
    // UPDATE / EDIT TRANSAKSI
    // ══════════════════════════════════════════════════

    /**
     * Update transaksi — rollback stok lama, apply stok baru
     * KUK 022: Algoritma rollback + kalkulasi ulang + FIFO
     */
	public function updateTransaksi($inv, $formData)
	{
		$produk     = $formData['product'];
		$qty        = $formData['qty'];
		$payment    = $formData['payment'];
		$idKonsumen = $formData['customers'];

		try {
			$this->db->trans_start();

			$this->load->model('Produk_model');
			$this->load->model('Stok_masuk_model');

			// STEP 1: Rollback stok FIFO dari detail lama
			$oldDetails = $this->getDetailByInvoice($inv);
			foreach ($oldDetails as $old) {
				// Kembalikan stok ke batch via FIFO rollback
				$this->Stok_masuk_model->rollbackFIFO($old->id_produk, (int) $old->qty);

				// Sync stok di tabel produk
				$stokBaru = $this->Stok_masuk_model->getTotalStok($old->id_produk);
				$this->Produk_model->updateStok($old->id_produk, $stokBaru);
			}

			// STEP 2: Hapus detail lama
			$this->db->where('id_transaksi', $inv);
			$this->db->delete('detail_transaksi');

			// STEP 3: Insert detail baru + deduct FIFO baru
			$fixTotal = 0;

			for ($i = 0; $i < count($produk); $i++) {
				$prd  = $produk[$i];
				$qtyX = (int) $qty[$i];

				$G_prod = $this->Produk_model->getById($prd);

				if ($G_prod) {
					$hargaJual = $G_prod->hrg_jual;
					$subtotal  = $qtyX * $hargaJual;
					$fixTotal += $subtotal;

					// Ambil harga modal dari batch FIFO tertua
					$fifoBatches = $this->Stok_masuk_model->getFIFO($prd);
					$hargaModal  = !empty($fifoBatches) ? $fifoBatches[0]->hrg_modal : $G_prod->hrg_modal;

					$this->db->insert('detail_transaksi', [
						'qty'          => $qtyX,
						'harga_modal'  => $hargaModal,
						'harga_jual'   => $hargaJual,
						'total_harga'  => $subtotal,
						'id_transaksi' => $inv,
						'id_produk'    => $prd
					]);

					// Deduct FIFO baru
					$this->Stok_masuk_model->deductFIFO($prd, $qtyX);

					// Sync stok di tabel produk
					$stokBaru = $this->Stok_masuk_model->getTotalStok($prd);
					$this->Produk_model->updateStok($prd, $stokBaru);
				}
			}

			// STEP 4: Update header
			$this->db->where('id_transaksi', $inv);
			$this->db->update('transaksi', [
				'total_biaya'      => $fixTotal,
				'jenis_pembayaran' => $payment,
				'id_konsumen'      => $idKonsumen
			]);

			// STEP 5: Update garansi
			$this->_updateGaransi($inv, $formData);

			$this->db->trans_complete();

			if ($this->db->trans_status() === false) {
				log_message('error', 'Update transaksi gagal: ' . $inv);
				return false;
			}

			log_message('info', "Transaksi {$inv} diupdate FIFO. Total: {$fixTotal}");
			return true;

		} catch (Exception $e) {
			log_message('error', 'Exception update transaksi: ' . $e->getMessage());
			return false;
		}
	}

    // ══════════════════════════════════════════════════
    // DELETE TRANSAKSI
    // ══════════════════════════════════════════════════

    /**
     * Hapus transaksi — rollback stok, hapus detail, garansi, header
     * KUK 022: Algoritma rollback stok dan FIFO rollback
     */
	public function deleteTransaksi($inv)
	{
		try {
			$this->db->trans_start();

			$this->load->model('Produk_model');
			$this->load->model('Stok_masuk_model');

			// Rollback stok FIFO dari detail
			$details = $this->getDetailByInvoice($inv);
			foreach ($details as $d) {
				// Kembalikan ke batch FIFO
				$this->Stok_masuk_model->rollbackFIFO($d->id_produk, (int) $d->qty);

				// Sync stok di tabel produk
				$stokBaru = $this->Stok_masuk_model->getTotalStok($d->id_produk);
				$this->Produk_model->updateStok($d->id_produk, $stokBaru);
			}

			// Hapus garansi
			$this->db->where('id_transaksi', $inv)->delete('garansi');

			// Hapus detail
			$this->db->where('id_transaksi', $inv)->delete('detail_transaksi');

			// Hapus header
			$this->db->where('id_transaksi', $inv)->delete('transaksi');

			$this->db->trans_complete();

			if ($this->db->trans_status() === false) {
				log_message('error', 'Delete transaksi gagal: ' . $inv);
				return false;
			}

			log_message('info', 'Transaksi dihapus + stok FIFO dikembalikan: ' . $inv);
			return true;

		} catch (Exception $e) {
			log_message('error', 'Exception delete transaksi: ' . $e->getMessage());
			return false;
		}
	}

    // ══════════════════════════════════════════════════
    // READ / QUERY
    // ══════════════════════════════════════════════════

    /**
     * Cek apakah invoice sudah ada
     */
    public function getByInvoice($inv)
    {
        return $this->db->get_where('transaksi', ['id_transaksi' => $inv])->row();
    }

    /**
     * Ambil detail transaksi by invoice (tanpa JOIN, untuk rollback stok)
     */
    public function getDetailByInvoice($inv)
    {
        return $this->db->get_where('detail_transaksi', ['id_transaksi' => $inv])->result();
    }

    /**
     * List transaksi dengan JOIN (KUK 020)
     */
    public function getListWithJoin($invoice = null)
    {
        $this->db->select('t.*, c.nama_konsumen, c.no_telepon, c.alamat, e.nama_pegawai');
        $this->db->from('transaksi t');
        $this->db->join('konsumen c', 't.id_konsumen = c.id_konsumen', 'LEFT');
        $this->db->join('pegawai e', 't.id_pegawai = e.id_pegawai');
        $this->db->order_by('t.tanggal_masuk', 'DESC');

        if ($invoice !== null) {
            $this->db->where('t.id_transaksi', $invoice);
            return $this->db->get()->row();
        }
        return $this->db->get()->result();
    }

    /**
     * Detail transaksi dengan JOIN (KUK 020)
     */
    public function getDetailWithJoin($invoice = null)
    {
        $this->db->select('s.*, g.nama_produk, g.stok as stok_sekarang, t.tanggal_masuk');
        $this->db->from('detail_transaksi s');
        $this->db->join('transaksi t', 's.id_transaksi = t.id_transaksi');
        $this->db->join('produk g', 's.id_produk = g.id_produk');

        if ($invoice !== null) {
            $this->db->where('s.id_transaksi', $invoice);
        }
        return $this->db->get()->result();
    }

    /**
     * Ambil garansi by invoice
     */
    public function getGaransiByInvoice($inv)
    {
        return $this->db->get_where('garansi', ['id_transaksi' => $inv])->row();
    }

    /**
     * Pagination list transaksi (KUK 031)
     */
    public function getListPaginated($limit, $offset)
    {
        $this->db->select('t.*, c.nama_konsumen, c.no_telepon, e.nama_pegawai');
        $this->db->from('transaksi t');
        $this->db->join('konsumen c', 't.id_konsumen = c.id_konsumen', 'LEFT');
        $this->db->join('pegawai e', 't.id_pegawai = e.id_pegawai');
        $this->db->order_by('t.tanggal_masuk', 'DESC');
        return $this->db->get('', $limit, $offset)->result();
    }

    /**
     * Total revenue hari ini — untuk summary di list (KUK 020)
     */
    public function getRevenueToday()
    {
        $this->db->select_sum('total_biaya', 'total');
        $this->db->where('DATE(tanggal_masuk)', date('Y-m-d'));
        $row = $this->db->get('transaksi')->row();
        return $row ? (float) $row->total : 0;
    }

    /**
     * Total revenue bulan ini (KUK 020)
     */
    public function getRevenueThisMonth()
    {
        $this->db->select_sum('total_biaya', 'total');
        $this->db->where('YEAR(tanggal_masuk)', date('Y'));
        $this->db->where('MONTH(tanggal_masuk)', date('m'));
        $row = $this->db->get('transaksi')->row();
        return $row ? (float) $row->total : 0;
    }

    public function countTransaksi()
    {
        return $this->db->count_all('transaksi');
    }

    // ══════════════════════════════════════════════════
    // GARANSI HELPERS (private)
    // ══════════════════════════════════════════════════

    /**
     * Insert garansi baru
     */
    private function _insertGaransi($inv, $formData)
    {
        $longtime = isset($formData['longtime']) ? (int) $formData['longtime'] : 0;
        $garansi  = isset($formData['garansi']) ? $formData['garansi'] : '';
        $tgl      = date('Y-m-d H:i:s');

        if ($longtime > 0) {
            $mapUnit = ['Hari' => 'days', 'Minggu' => 'weeks', 'Bulan' => 'months', 'Tahun' => 'years'];
            $unit    = isset($mapUnit[$garansi]) ? $mapUnit[$garansi] : 'days';
            $expired = date('Y-m-d H:i:s', strtotime("+{$longtime} {$unit}", strtotime($tgl)));

            $data = [
                'masa_berlaku'   => $longtime . ' ' . $garansi,
                'tanggal_awal'   => $tgl,
                'tanggal_akhir'  => $expired,
                'id_transaksi'   => $inv,
                'status_garansi' => 1
            ];
        } else {
            $data = [
                'masa_berlaku'   => 'Tanpa Garansi',
                'tanggal_awal'   => $tgl,
                'tanggal_akhir'  => null,
                'id_transaksi'   => $inv,
                'status_garansi' => 0
            ];
        }
        $this->db->insert('garansi', $data);
    }

    /**
     * Update garansi (hapus lama, insert baru)
     */
    private function _updateGaransi($inv, $formData)
    {
        // Hapus garansi lama
        $this->db->where('id_transaksi', $inv);
        $this->db->delete('garansi');

        // Insert garansi baru
        $this->_insertGaransi($inv, $formData);
    }
}
