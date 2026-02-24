<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Pegawai - Add</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard')?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Setting/pegawai')?>">Pegawai</a></li>
					<li class="breadcrumb-item active">Add</li>
				</ol>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="card card-primary">
		<div class="card-header dark-card">
			<h3 class="card-title">Tambah pegawai</h3>
		</div>
		<form action="<?=base_url('Admin/Setting/pegawai_add') ?>" method="post" id="form">
			<div class="card-body">
				<div class="form-group">
					<label for="exampleInputFile">Nama</label>
					<?= form_error('nama', '<small class="text-danger pl-3">', '</small>'); ?>
					<input type="text" class="form-control" placeholder="nama" name="nama"
						   value="<?= set_value('nama');?>">
				</div>
				<div class="form-group">
					<label for="exampleInputFile">Email</label>
					<?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
					<input type="email" class="form-control" placeholder="email" name="email"
						   value="<?= set_value('email');?>">
				</div>
				<label for="exampleInputFile">Password</label>
				<?= form_error('password', '<small class="text-danger pl-3">', '</small>'); ?>
				<div class="input-group mb-3">
					<input type="password" class="form-control" placeholder="Password" name="password" id="password">
					<div class="input-group-append">
						<div class="input-group-text">
							<span class="fas fa-lock" onclick="seePas()"></span>
						</div>
					</div>
				</div>
				<div class="form-group">
					<label for="exampleInputFile">Role</label>
					<?= form_error('role', '<small class="text-danger pl-3">', '</small>'); ?>
					<select name="role" class="custom-select">
						<option value="" selected disabled>-select role-</option>
						<option value="2">Admin</option>
						<option value="3">Gudang</option>
					</select>
				</div>
			</div>
			<div class="card-footer">
				<button type="submit" class="btn btn-primary dark-custom" id="b-submit"
						onclick="submitButton()">Tambah</button>
			</div>
		</form>
	</div>
</section>

<script>
	document.getElementById("setting-open").className += " menu-open";
	document.getElementById("setting-active").className += " active";
	document.getElementById("setting-pegawai").className += " active";
</script>
<script>
	function submitButton() {
		document.getElementById("b-submit").className += " disabled";
	}
</script>

<script>
	function seePas() {
		var x = document.getElementById("password");
		if (x.type === "password") {
			x.type = "text";
		} else {
			x.type = "password";
		}
	}
</script>
