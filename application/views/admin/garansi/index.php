<div class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1 class="m-0">Garansi</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard')?>">Home</a></li>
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
					<div class="card-body table-responsive">
						<table id="dataTable" class="table table-striped dt-responsive" style="width: 100%">
							<thead>
							<tr class="text-sm">
								<th>INVOICE</th>
								<th>KONSUMEN</th>
								<th>MASA BERLAKU</th>
								<th>EXPIRED</th>
							</tr>
							</thead>
							<tbody>
							<?php foreach($log as $row): ?>
								<?php if ($row->status_garansi == 1 || $row->status_garansi == 2): ?>
									<tr>
										<td><?= $row->id_transaksi; ?></td>
										<td><?= $row->nama_konsumen; ?></td>
										<td><?= $row->masa_berlaku; ?></td>
										<td><?= $row->tanggal_akhir; ?></td>
									</tr>
								<?php endif; ?>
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
	document.getElementById("sparepart-garansi").className += " active";;
</script>
<script>
	$(function() {
		$("#dataTable").DataTable({
			"responsive": false,
			"lengthChange": true,
			"autoWidth": true,
			"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
		}).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
	});
</script>
