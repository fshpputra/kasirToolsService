<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Pegawai</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard')?>">Home</a></li>
				</ol>
			</div>
		</div>
	</div>
</section>

<section class="content">
	<div class="card">
		<div class="card-header">
		    <a href="<?= base_url('Admin/Setting/pegawai_add')?>" class="btn btn-primary"><i
		            class="fas fa-plus"></i>&nbsp;add
		        new
		    </a>
		</div>

		<div class="card-body">
			<table id="dataTable" class="table table-bordered table-striped">
				<thead>
				<tr>
					<th>Nama</th>
					<th>Email</th>
					<th>Role</th>
					<th>Action</th>
				</tr>
				</thead>
				<tbody>
				<?php foreach($pegawai as $row):?>
					<tr>
						<td><?= $row->nama_pegawai;?></td>
						<td><?= $row->email_pegawai;?></td>
						<td><?php if($row->role == 2):?>
								<button class="btn btn-primary btn-sm">Admin</button>
							<?php elseif($row->role == 3):?>
								<button class="btn btn-warning btn-sm">Gudang</button>
							<?php endif;?>
						</td>
						<td>
						    <div class="btn-group">
								<a href="<?= base_url('Admin/Setting/pegawai_edit/'.encrypt_url($row->id_pegawai))?>"
						    	class="btn btn-success btn-sm"><i class="fas fa-edit"></i>
								</a>
								<?= form_open('Admin/Setting/pegawai_delete/'.encrypt_url($row->id_pegawai), [
									'style' => 'display:inline',
									'onsubmit' => "return confirm('Yakin hapus Pegawai ini?')"
								]) ?>
								<button type="submit" class="btn btn-danger btn-sm">
									<i class="fas fa-trash"></i>
								</button>
								<?= form_close() ?>
						    </div>
						</td>
					</tr>
				<?php endforeach;?>
				</tbody>
			</table>
		</div>
</section>

<script>
	document.getElementById("setting-open").className += " menu-open";
	document.getElementById("setting-active").className += " active";
	document.getElementById("setting-pegawai").className += " active";
</script>
<script>
	$(function() {
		$("#dataTable").DataTable({
			"responsive": true,
			"lengthChange": false,
			"autoWidth": false,
			"buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
		}).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
	});
</script>
