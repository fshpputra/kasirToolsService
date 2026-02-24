<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $title ?></title>

	<link rel="stylesheet"
		  href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/adminlte.min.css?v=3.2.0">
	<link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/style.css">
	<link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/customAdmin.css">

	<!-- DATATABLES -->
	<link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
	<link rel="stylesheet"
		  href="<?= base_url('assets/') ?>plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
	<link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
	<!-- SELECT 2  -->
	<link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/select2/css/select2.min.css">
	<link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">

	<script src="<?= base_url('assets/') ?>plugins/jquery/jquery.min.js"></script>
	<script>
		function loading(status) {
			if (status) {
				$("#loadingStat").css("display", "block")
			} else {
				$("#loadingStat").css("display", "none")
			}
		}
	</script>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
<?php
$owner   = false;
$kasir   = false;
$gudang  = false;

if($users->role == 1){
	$owner = true;
}elseif($users->role == 2){
	$kasir = true;
}elseif($users->role == 3){
	$gudang = true;
}else{
	redirect('Admin');
}
?>
<div class="flash-data" data-flashdata="<?= $this->session->flashdata('flash-success') ?>"></div>
<div class="flash-dataError" data-flashdatax="<?= $this->session->flashdata('flash-error') ?>"></div>
<?php $this->session->unset_userdata('flash-success'); ?>
<?php $this->session->unset_userdata('flash-error'); ?>
<div class="wrapper">
	<nav class="main-header navbar navbar-expand navbar-white navbar-light">
		<ul class="navbar-nav">
			<li class="nav-item">
				<a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
			</li>
		</ul>

		<ul class="navbar-nav ml-auto">
			<li class="nav-item">
				<a class="nav-link" data-widget="fullscreen" href="#" role="button">
					<i class="fas fa-expand-arrows-alt"></i>
				</a>
			</li>
		</ul>
	</nav>


	<aside class="main-sidebar sidebar-dark-primary elevation-4">
		<div class="sidebar">
			<div class="user-panel mt-3 pb-3 mb-3 d-flex">
				<div class="image">
					<img src="<?= base_url('assets/') ?>dist/img/user2-160x160.jpg" class="img-circle elevation-2"
						 alt="User Image">
				</div>
				<div class="info">
					<a href="#" class="d-block"><?= $users->nama_pegawai ?></a>
				</div>
			</div>

			<nav class="mt-2">
				<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
					data-accordion="false">
					<li class="nav-item">
						<a href="<?= base_url('Admin/Dashboard') ?>" class="nav-link" id="dashboard">
							<i class="nav-icon fas fa-th"></i>
							<p>
								Dashboard
							</p>
						</a>
					</li>


					<?php if($owner || $kasir):?>
						<li class="nav-item" id="sparepart-open">
							<!-- menu-open -->
							<a href="#" class="nav-link" id="sparepart-active">
								<!-- active -->
								<i class="nav-icon fas fa-shopping-cart"></i>
								<p>
									Transaksi
									<i class="right fas fa-angle-left"></i>
								</p>
							</a>
							<ul class="nav nav-treeview">
								<li class="nav-item">
									<a href="<?= base_url('Admin/Transaksi') ?>" class="nav-link" id="sparepart-input">
										<!-- active -->
										<i class="far fa-circle nav-icon"></i>
										<p>input</p>
									</a>
								</li>
								<li class="nav-item">
									<a href="<?= base_url('Admin/Transaksi/list') ?>" class="nav-link"
									   id="sparepart-list">
										<!-- active -->
										<i class="far fa-circle nav-icon"></i>
										<p>list</p>
									</a>
								</li>
								<li class="nav-item">
									<a href="<?= base_url('Admin/Transaksi/garansi') ?>" class="nav-link"
									   id="sparepart-garansi">
										<!-- active -->
										<i class="far fa-circle nav-icon"></i>
										<p>garansi</p>
									</a>
								</li>
							</ul>
						</li>
					<?php endif;?>

						<li class="nav-item">
							<a href="<?= base_url('Admin/Produk') ?>" class="nav-link" id="produk">
								<i class="nav-icon fas fa-boxes"></i>
								<p>
									Produk
								</p>
							</a>
						</li>
						<li class="nav-item">
							<a href="<?= base_url('Admin/StokMasuk') ?>" class="nav-link" id="stokmasuk">
								<i class="nav-icon fas fa-dolly-flatbed"></i>
								<p>
									Stok Masuk
								</p>
							</a>
						</li>

					<?php if($owner || $kasir):?>
						<li class="nav-item">
							<a href="<?= base_url('Admin/Customer') ?>" class="nav-link" id="customers">
								<i class="nav-icon fas fa-users"></i>
								<p>
									Customers
								</p>
							</a>
						</li>
					<?php endif;?>
					<?php if ($owner): ?>
						<li class="nav-item">
							<a href="<?= base_url('Admin/Monitor') ?>" class="nav-link" id="monitorM">
								<i class="nav-icon fas fa-tv"></i>
								<p>Monitor</p>
							</a>
						</li>
					<?php endif; ?>
					<?php if($owner):?>
						<li class="nav-item" id="setting-open">
							<!-- menu-open -->
							<a href="#" class="nav-link" id="setting-active">
								<!-- active -->
								<i class="nav-icon fas fa-cogs"></i>
								<p>
									Setting
									<i class="right fas fa-angle-left"></i>
								</p>
							</a>
							<ul class="nav nav-treeview">
								<li class="nav-item">
									<a href="<?= base_url('Admin/Setting/pegawai') ?>" class="nav-link"
									   id="setting-pegawai">
										<!-- active -->
										<i class="far fa-circle nav-icon"></i>
										<p>pegawai</p>
									</a>
								</li>
							</ul>
						</li>
					<?php endif;?>

					<li class="nav-item">
						<a href="<?= base_url('Auth/logout') ?>" class="nav-link">
							<i class="nav-icon fas fa-sign-out-alt"></i>
							<p>
								Logout
							</p>
						</a>
					</li>
				</ul>
			</nav>

		</div>

	</aside>

	<div class="content-wrapper">

		<?php $this->load->view($view_name); ?>

	</div>

	<aside class="control-sidebar control-sidebar-dark">

	</aside>

</div>
<div class="modal fade" id="modal-validation">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Insert password</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form id="auth_password">
				<div class="modal-body">
					<div class="mb-3">
						<label class="form-label">Password</label>
						<input type="text" class="form-control" required name="authpass">
					</div>
				</div>
				<div class="modal-footer justify-content-between">
					<button type="submit" class="btn btn-primary">unlock</button>
				</div>
			</form>

		</div>
	</div>
</div>



<script src="<?= base_url('assets/') ?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/') ?>dist/js/adminlte.min.js?v=3.2.0"></script>
<script src="//fastly.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/jszip/jszip.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/pdfmake/pdfmake.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/pdfmake/vfs_fonts.js"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="<?= base_url('assets/') ?>plugins/select2/js/select2.full.min.js"></script>
<script src="<?= base_url() ?>assets/dist/js/script.js"></script>
<script>
	$(document).ajaxStart(function() {
		loading(true)
	});

	$(document).ajaxStop(function() {
		loading(false)
	});

	if (document.getElementById("form")) {
		document.getElementById("form").addEventListener("submit", function(event) {
			loading(true)
		});
	}
</script>
</body>

</html>
