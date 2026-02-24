<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6"><h1><i class="fas fa-boxes"></i> Stok Masuk (FIFO)</h1></div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
					<li class="breadcrumb-item active">Stok Masuk</li>
				</ol>
			</div>
		</div>
	</div>
</section>

<section class="content">
	<div class="container-fluid">
		<div class="card">
			<div class="card-header">
				<button class="btn btn-primary" data-toggle="modal" data-target="#modal-stok-masuk">
					<i class="fas fa-plus"></i> Tambah Stok Masuk
				</button>
				<button class="btn btn-info ml-2" data-toggle="modal" data-target="#modal-cek-batch">
					<i class="fas fa-search"></i> Cek Batch Produk
				</button>
			</div>
			<div class="card-body">
				<table class="table table-bordered table-striped" id="dataTable">
					<thead>
					<tr>
						<th>Tanggal Masuk</th>
						<th>Kode Produk</th>
						<th>Nama Produk</th>
						<th class="text-center">Qty Masuk</th>
						<th class="text-center">Qty Sisa</th>
						<th class="text-right">Harga Modal</th>
						<th>Keterangan</th>
						<th class="text-center">Status</th>
					</tr>
					</thead>
					<tbody>
					<?php foreach ($list as $row): ?>
						<tr>
							<td><?= $row->tanggal_masuk ?></td>
							<td><span class="badge badge-secondary"><?= $row->kode_produk ?></span></td>
							<td><?= htmlspecialchars($row->nama_produk, ENT_QUOTES, 'UTF-8') ?></td>
							<td class="text-center"><?= $row->qty_masuk ?></td>
							<td class="text-center">
								<?php
								$persen = $row->qty_masuk > 0 ? ($row->qty_sisa / $row->qty_masuk) * 100 : 0;
								$color  = $persen > 50 ? 'success' : ($persen > 20 ? 'warning' : 'danger');
								?>
								<span class="badge badge-<?= $color ?>"><?= $row->qty_sisa ?></span>
							</td>
							<td class="text-right">Rp <?= number_format($row->hrg_modal) ?></td>
							<td><?= htmlspecialchars($row->keterangan ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
							<td class="text-center">
								<?php if ($row->qty_sisa == 0): ?>
									<span class="badge badge-secondary">Habis</span>
								<?php elseif ($row->qty_sisa == $row->qty_masuk): ?>
									<span class="badge badge-success">Penuh</span>
								<?php else: ?>
									<span class="badge badge-warning">Sebagian</span>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</section>

<!-- Modal Tambah Stok Masuk -->
<div class="modal fade" id="modal-stok-masuk">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header bg-primary text-white">
				<h5 class="modal-title"><i class="fas fa-plus"></i> Tambah Stok Masuk</h5>
				<button type="button" class="close text-white" data-dismiss="modal">&times;</button>
			</div>
			<form id="form-stok-masuk">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
				<div class="modal-body">
					<div class="form-group">
						<label>Produk</label>
						<select class="form-control select2" name="id_produk" id="sm-produk" required>
							<option value="">-- Pilih Produk --</option>
							<?php foreach ($produk as $p): ?>
								<option value="<?= $p->id_produk ?>">
									[<?= $p->kode_produk ?>] <?= htmlspecialchars($p->nama_produk, ENT_QUOTES, 'UTF-8') ?>
									— Stok: <?= $p->stok ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="form-group">
						<label>Tanggal Masuk</label>
						<input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d') ?>" required>
					</div>
					<div class="form-group">
						<label>Qty Masuk</label>
						<input type="number" min="1" class="form-control" name="qty" placeholder="Jumlah unit masuk" required>
					</div>
					<div class="form-group">
						<label>Harga Modal (per unit)</label>
						<div class="input-group">
							<div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
							<input type="number" min="0" class="form-control" name="hrg_modal" placeholder="0" required>
						</div>
					</div>
					<div class="form-group">
						<label>Keterangan <small class="text-muted">(opsional)</small></label>
						<input type="text" class="form-control" name="keterangan" placeholder="Supplier, no PO, dll">
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Modal Cek Batch -->
<div class="modal fade" id="modal-cek-batch">
	<div class="modal-dialog modal-lg modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header bg-info text-white">
				<h5 class="modal-title"><i class="fas fa-layer-group"></i> Batch Stok Produk (FIFO)</h5>
				<button type="button" class="close text-white" data-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label>Pilih Produk</label>
					<select class="form-control select2" id="cek-produk">
						<option value="">-- Pilih Produk --</option>
						<?php foreach ($produk as $p): ?>
							<option value="<?= $p->id_produk ?>">
								[<?= $p->kode_produk ?>] <?= htmlspecialchars($p->nama_produk, ENT_QUOTES, 'UTF-8') ?>
							</option>
						<?php endforeach; ?>
					</select>
				</div>
				<div id="batch-result" style="display:none">
					<p>Total Stok Tersedia: <strong class="text-success" id="batch-total"></strong></p>
					<p class="text-muted"><small><i class="fas fa-info-circle"></i> Urutan FIFO: batch paling atas akan diambil duluan saat penjualan</small></p>
					<table class="table table-bordered table-sm">
						<thead class="thead-dark">
						<tr>
							<th>Urutan FIFO</th>
							<th>Tanggal Masuk</th>
							<th class="text-center">Qty Masuk</th>
							<th class="text-center">Qty Sisa</th>
							<th class="text-right">Harga Modal</th>
							<th>Status</th>
						</tr>
						</thead>
						<tbody id="batch-tbody"></tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
	document.getElementById("stokmasuk").className += " active";

	$(function() {
		$('.select2').select2({ theme: 'bootstrap4' });
	});

	var base_url  = "<?= base_url() ?>";
	var csrf_name = "<?= $this->security->get_csrf_token_name() ?>";
	var csrf_hash = "<?= $this->security->get_csrf_hash() ?>";

	// Submit form stok masuk
	$('#form-stok-masuk').submit(function(e) {
		e.preventDefault();
		$.ajax({
			url: base_url + 'Admin/StokMasuk/store',
			type: 'POST',
			dataType: 'json',
			data: $(this).serialize(),
			success: function(response) {
				if (response.status) {
					Swal.fire('Berhasil!', response.message, 'success')
						.then(() => location.reload());
				} else {
					Swal.fire('Error!', response.message, 'error');
				}
			}
		});
	});

	// Cek batch per produk
	$('#cek-produk').on('change', function() {
		var id = $(this).val();
		if (!id) return;

		$.ajax({
			url: base_url + 'Admin/StokMasuk/getBatch',
			type: 'POST',
			dataType: 'json',
			data: { id_produk: id, [csrf_name]: csrf_hash },
			success: function(res) {
				if (!res.status) return;

				$('#batch-total').text(res.total_stok + ' unit');
				var html = '';
				$.each(res.batches, function(i, b) {
					var persen = b.qty_masuk > 0 ? (b.qty_sisa / b.qty_masuk * 100).toFixed(0) : 0;
					var badge  = persen > 50 ? 'success' : (persen > 20 ? 'warning' : 'danger');
					var status = b.qty_sisa == 0 ? '<span class="badge badge-secondary">Habis</span>'
						: (i == 0 ? '<span class="badge badge-primary">▶ Next FIFO</span>'
							: '<span class="badge badge-light">Antri</span>');
					html += '<tr' + (i == 0 ? ' class="table-primary"' : '') + '>' +
						'<td><strong>#' + (i+1) + '</strong>' + (i == 0 ? ' ← diambil duluan' : '') + '</td>' +
						'<td>' + b.tanggal_masuk + '</td>' +
						'<td class="text-center">' + b.qty_masuk + '</td>' +
						'<td class="text-center"><span class="badge badge-' + badge + '">' + b.qty_sisa + '</span></td>' +
						'<td class="text-right">Rp ' + parseInt(b.hrg_modal).toLocaleString('id-ID') + '</td>' +
						'<td>' + status + '</td>' +
						'</tr>';
				});
				$('#batch-tbody').html(html);
				$('#batch-result').show();
			}
		});
	});

	// DataTable
	$(function() {
		$('#dataTable').DataTable({
			order: [[0, 'desc']],
			language: {
				search: "Cari:",
				lengthMenu: "Tampilkan _MENU_ data",
				info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
				paginate: { next: "&raquo;", previous: "&laquo;" }
			}
		});
	});
</script>
