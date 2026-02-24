<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Customer - Edit</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard')?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Customer')?>">List customers</a></li>
					<li class="breadcrumb-item active">Edit</li>
				</ol>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="card card-primary">
		<div class="card-header dark-card">
			<h3 class="card-title">Edit Customer</h3>
		</div>
		<?= form_open_multipart('Admin/Customer/edit/'.encrypt_url($log->id_konsumen)) ?>
			<div class="card-body">
				<div class="form-group">
					<label for="exampleInputFile">Nama</label>
					<?= form_error('nama', '<small class="text-danger pl-3">', '</small>'); ?>
					<input type="text" class="form-control" placeholder="nama" name="nama" value="<?= $log->nama_konsumen;?>">
				</div>
				<div class="form-group">
					<label for="exampleInputFile">Alamat</label>
					<?= form_error('alamat', '<small class="text-danger pl-3">', '</small>'); ?>
					<input type="text" class="form-control" placeholder="alamat" name="alamat"
						   value="<?= $log->alamat;?>">
				</div>
				<div class="form-group">
					<label for="exampleInputFile">Whatsapp</label>
					<?= form_error('whatsapp', '<small class="text-danger pl-3">', '</small>'); ?>
					<div class="input-group mb-3">
						<div class="input-group-prepend">
							<div class="input-group-text">+62</div>
						</div>
						<input type="number" min="1" class="form-control" placeholder="integer (positive)" id="dateOut"
							   name="whatsapp" value="<?= $log->no_telepon;?>" required="" />
					</div>
				</div>
			</div>
			<div class="card-footer">
				<button type="submit" class="btn btn-primary dark-custom" id="b-submit">Update</button>
			</div>
		<?= form_close() ?>
	</div>
</section>

<script>
	document.getElementById("customers").className += " active";
</script>
