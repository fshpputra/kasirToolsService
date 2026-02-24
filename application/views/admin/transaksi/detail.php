<div class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1 class="m-0">List Detail Transaksi</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
					<li class="breadcrumb-item active">Detail Transaksi</li>
				</ol>
			</div>
		</div>
	</div>
</div>
<section>
	<div class="container-fluid">
		<div class="row">
			<div class="col-md table-serv">
				<div class="card">
					<div class="card-header p-0 pt-1">
						<ul class="nav nav-tabs">
							<li class="nav-item">
								<a class="nav-link" href="<?= base_url('Admin/Transaksi/list') ?>">Group</a>
							</li>
							<li class="nav-item">
								<a class="nav-link active" href="<?= base_url('Admin/Transaksi/detail') ?>">Detail</a>
							</li>
						</ul>
					</div>
					<div class="card-body table-responsive">
						<table id="dataTable" class="table table-striped dt-responsive" style="width: 100%">
							<thead>
							<tr class="text-sm">
								<th>TANGGAL</th>
								<th>INVOICE</th>
								<th>PRODUK</th>
								<th>QTY</th>
								<th>HARGA JUAL</th>
								<th>SUBTOTAL</th>
							</tr>
							</thead>
							<tbody>
							<?php foreach ($log as $row): ?>
								<tr>
									<!-- KUK 044: XSS Prevention -->
									<td><?= htmlspecialchars($row->tanggal_masuk, ENT_QUOTES, 'UTF-8') ?></td>
									<td><?= htmlspecialchars($row->id_transaksi, ENT_QUOTES, 'UTF-8') ?></td>
									<td><?= htmlspecialchars($row->nama_produk, ENT_QUOTES, 'UTF-8') ?></td>
									<td><?= (int) $row->qty ?></td>
									<td class="text-right">Rp <?= number_format($row->harga_jual) ?></td>
									<td class="text-right">Rp <?= number_format($row->total_harga) ?></td>
								</tr>
							<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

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
</script>
