<div class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1 class="m-0">List Transaksi</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
					<li class="breadcrumb-item active">Transaksi</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<section>
	<div class="container-fluid">

		<!-- KUK 026: Flash Messages -->
		<?php if ($this->session->flashdata('flash-success')): ?>
			<div class="alert alert-success alert-dismissible fade show">
				<?= $this->session->flashdata('flash-success') ?>
				<button type="button" class="close" data-dismiss="alert">&times;</button>
			</div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('flash-error')): ?>
			<div class="alert alert-danger alert-dismissible fade show">
				<?= $this->session->flashdata('flash-error') ?>
				<button type="button" class="close" data-dismiss="alert">&times;</button>
			</div>
		<?php endif; ?>

		<!-- KUK 020: Summary Hari Ini & Bulan Ini (dari server, bukan JS) -->
		<div class="row">
			<div class="col-md-4 col-sm-6 col-12">
				<div class="info-box shadow-sm">
					<span class="info-box-icon bg-danger"><i class="fas fa-wallet"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">HARI INI</span>
						<span class="info-box-number">Rp <?= number_format(isset($daily_total) ? $daily_total : 0) ?></span>
					</div>
				</div>
			</div>
			<div class="col-md-4 col-sm-6 col-12">
				<div class="info-box shadow-sm">
					<span class="info-box-icon bg-success"><i class="fas fa-wallet"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">BULAN INI</span>
						<span class="info-box-number">Rp <?= number_format(isset($monthly_total) ? $monthly_total : 0) ?></span>
					</div>
				</div>
			</div>
			<div class="col-md-4 col-sm-6 col-12">
				<div class="info-box shadow-sm">
					<span class="info-box-icon bg-primary"><i class="fas fa-plus-circle"></i></span>
					<div class="info-box-content">
						<span class="info-box-text">TRANSAKSI BARU</span>
						<a href="<?= base_url('Admin/Transaksi') ?>" class="btn btn-primary btn-sm mt-1">
							<i class="fas fa-cart-plus"></i> Buat Transaksi
						</a>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md table-serv">
				<div class="card">
					<div class="card-header p-0 pt-1">
						<ul class="nav nav-tabs">
							<li class="nav-item">
								<a class="nav-link active" href="<?= base_url('Admin/Transaksi/list') ?>">Group</a>
							</li>
							<li class="nav-item">
								<a class="nav-link" href="<?= base_url('Admin/Transaksi/detail') ?>">Detail</a>
							</li>
						</ul>
					</div>
					<div class="card-body table-responsive">
						<table id="dataTable" class="table table-striped dt-responsive" style="width: 100%">
							<thead>
							<tr class="text-sm">
								<th>TANGGAL</th>
								<th>INVOICE</th>
								<th>KONSUMEN</th>
								<th>WHATSAPP</th>
								<th>TOTAL</th>
								<th>PAYMENT</th>
								<th>ADMIN</th>
								<th>ACTION</th>
							</tr>
							</thead>
							<tbody>
							<?php foreach ($log as $row): ?>
								<tr>
									<!-- KUK 044: XSS Prevention -->
									<td><?= htmlspecialchars($row->tanggal_masuk, ENT_QUOTES, 'UTF-8') ?></td>
									<td><strong><?= htmlspecialchars($row->id_transaksi, ENT_QUOTES, 'UTF-8') ?></strong></td>
									<td><?= htmlspecialchars($row->nama_konsumen, ENT_QUOTES, 'UTF-8') ?></td>
									<td>+62<?= htmlspecialchars($row->no_telepon, ENT_QUOTES, 'UTF-8') ?></td>
									<td class="text-right">Rp <?= number_format($row->total_biaya) ?></td>
									<td>
										<?php if ($row->jenis_pembayaran == 2): ?>
											<span class="badge badge-primary">Transfer</span>
										<?php else: ?>
											<span class="badge badge-success">Cash</span>
										<?php endif; ?>
									</td>
									<td><?= htmlspecialchars($row->nama_pegawai, ENT_QUOTES, 'UTF-8') ?></td>
									<td>
										<div class="btn-group btn-group-sm">
											<div class="btn-group btn-group-sm">
												<button type="button"
														class="btn-default btn dropdown-toggle dropdown-icon"
														data-toggle="dropdown">Print</button>
												<div class="dropdown-menu dropdown-menu-right">
													<a class="dropdown-item"
													   href="<?= base_url('Admin/Transaksi/printThermal/'.$row->id_transaksi)?>"
													   target="_blank">Thermal</a>
												</div>
											</div>
											<button type="button" class="btn btn-info btn-sm"
													onclick="lihatDetail('<?= htmlspecialchars($row->id_transaksi, ENT_QUOTES, 'UTF-8') ?>')"
													title="Detail">
												<i class="fas fa-eye"></i>
											</button>
											<!-- Tombol EDIT -->
											<a href="<?= base_url('Admin/Transaksi/edit/' . urlencode($row->id_transaksi)) ?>"
											   class="btn btn-warning btn-sm" title="Edit">
												<i class="fas fa-edit"></i>
											</a>

											<!-- KUK 044: Tombol DELETE via POST (bukan GET link) -->
											<button type="button" class="btn btn-danger btn-sm"
													onclick="hapusINV('<?= htmlspecialchars($row->id_transaksi, ENT_QUOTES, 'UTF-8') ?>')"
													title="Hapus">
												<i class="fas fa-trash"></i>
											</button>
										</div>
									</td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>

						<!-- KUK 031: Server-side Pagination -->
						<div class="mt-3 d-flex justify-content-center">
							<?= isset($pagination) ? $pagination : '' ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- Modal Detail Transaksi -->
<div class="modal fade" id="modal-detail" tabindex="-1">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header bg-info text-white">
				<h5 class="modal-title"><i class="fas fa-file-invoice"></i> Detail Transaksi — <span id="detail-invoice"></span></h5>
				<button type="button" class="close text-white" data-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<!-- Info Header -->
				<div class="row mb-3" id="detail-header">
					<div class="col-md-6">
						<table class="table table-sm table-borderless">
							<tr><th style="width:40%">Tanggal</th><td id="detail-tanggal"></td></tr>
							<tr><th>Konsumen</th><td id="detail-konsumen"></td></tr>
							<tr><th>Whatsapp</th><td id="detail-wa"></td></tr>
							<tr><th>Alamat</th><td id="detail-alamat"></td></tr>
						</table>
					</div>
					<div class="col-md-6">
						<table class="table table-sm table-borderless">
							<tr><th style="width:40%">Admin</th><td id="detail-admin"></td></tr>
							<tr><th>Pembayaran</th><td id="detail-payment"></td></tr>
							<tr><th>Garansi</th><td id="detail-garansi"></td></tr>
							<tr><th>Total</th><td><strong class="text-success" id="detail-total"></strong></td></tr>
						</table>
					</div>
				</div>

				<!-- Tabel Produk -->
				<h6><i class="fas fa-box"></i> Item Produk</h6>
				<div class="table-responsive">
					<table class="table table-bordered table-sm">
						<thead class="thead-dark">
						<tr>
							<th>Produk</th>
							<th class="text-center">Qty</th>
							<th class="text-right">Harga Satuan</th>
							<th class="text-right">Subtotal</th>
						</tr>
						</thead>
						<tbody id="detail-items">
						</tbody>
						<tfoot>
						<tr>
							<td colspan="3" class="text-right"><strong>TOTAL</strong></td>
							<td class="text-right text-success"><strong id="detail-total-footer"></strong></td>
						</tr>
						</tfoot>
					</table>
				</div>

				<!-- Loading spinner -->
				<div id="detail-loading" class="text-center py-4" style="display:none">
					<i class="fas fa-spinner fa-spin fa-2x"></i>
					<p class="mt-2 text-muted">Memuat data...</p>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>
<!-- Sidebar active -->
<script>
	document.getElementById("sparepart-open").className += " menu-open";
	document.getElementById("sparepart-active").className += " active";
	document.getElementById("sparepart-list").className += " active";
</script>

<script>
	$(function() {
		$("#dataTable").DataTable({
			"order": [[0, 'desc']],
			"responsive": false,
			"lengthChange": true,
			"autoWidth": true,
			"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
		}).buttons().container().appendTo('#dataTable_wrapper .col-md-6:eq(0)');
	});

	// KUK 044: Delete via AJAX POST (bukan GET link)
	function hapusINV(invoice) {
		Swal.fire({
			title: 'Konfirmasi Hapus',
			text: 'Yakin hapus transaksi ' + invoice + '? Stok produk akan dikembalikan.',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#d33',
			cancelButtonColor: '#3085d6',
			confirmButtonText: 'Ya, Hapus!',
			cancelButtonText: 'Batal'
		}).then((result) => {
			if (result.isConfirmed) {
				var base_url = "<?= base_url() ?>";
				$.ajax({
					url: base_url + 'Admin/Transaksi/delete_post',
					type: 'POST',
					dataType: 'json',
					data: {
						invoice: invoice,
						<?= $this->security->get_csrf_token_name() ?>: '<?= $this->security->get_csrf_hash() ?>'
					},
					success: function(response) {
						if (response.status == true) {
							Swal.fire('Berhasil!', response.message, 'success')
								.then(() => { location.reload(); });
						} else {
							Swal.fire('Error!', response.message, 'error');
						}
					},
					error: function() {
						Swal.fire('Error!', 'Gagal menghubungi server.', 'error');
					}
				});
			}
		});
	}

	function lihatDetail(invoice) {
		// Reset & tampilkan modal
		$('#detail-invoice').text(invoice);
		$('#detail-items').html('');
		$('#detail-header').css('opacity', 0.4);
		$('#detail-loading').show();
		$('#modal-detail').modal('show');

		var base_url = "<?= base_url() ?>";
		$.ajax({
			url: base_url + 'Admin/Transaksi/getDetail_AJAX',
			type: 'POST',
			dataType: 'json',
			data: {
				invoice: invoice,
				<?= $this->security->get_csrf_token_name() ?>: '<?= $this->security->get_csrf_hash() ?>'
			},
			success: function(response) {
				$('#detail-loading').hide();
				$('#detail-header').css('opacity', 1);

				if (response.status == false) {
					Swal.fire('Error!', response.message, 'error');
					$('#modal-detail').modal('hide');
					return;
				}

				var h = response.header;
				var payment = h.jenis_pembayaran == 2
					? '<span class="badge badge-primary">Transfer</span>'
					: '<span class="badge badge-success">Cash</span>';

				$('#detail-tanggal').text(h.tanggal_masuk);
				$('#detail-konsumen').text(h.nama_konsumen);
				$('#detail-wa').text('+62' + h.no_telepon);
				$('#detail-alamat').text(h.alamat);
				$('#detail-admin').text(h.nama_pegawai);
				$('#detail-payment').html(payment);
				$('#detail-garansi').text(h.masa_berlaku || 'Tanpa Garansi');
				$('#detail-total').text('Rp ' + number_format(h.total_biaya));
				$('#detail-total-footer').text('Rp ' + number_format(h.total_biaya));

				// Render items
				var html = '';
				$.each(response.items, function(i, item) {
					var subtotal = parseInt(item.harga_jual) * parseInt(item.qty);
					html += '<tr>' +
						'<td>' + item.nama_produk + '</td>' +
						'<td class="text-center">' + item.qty + '</td>' +
						'<td class="text-right">Rp ' + number_format(item.harga_jual) + '</td>' +
						'<td class="text-right">Rp ' + number_format(subtotal) + '</td>' +
						'</tr>';
				});
				$('#detail-items').html(html);
			},
			error: function() {
				$('#detail-loading').hide();
				Swal.fire('Error!', 'Gagal memuat detail transaksi.', 'error');
				$('#modal-detail').modal('hide');
			}
		});
	}

	function number_format(num) {
		return parseInt(num).toLocaleString('id-ID');
	}
</script>
