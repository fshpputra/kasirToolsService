<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $title;?></title>
	<link rel="stylesheet"
		  href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
	<link rel="stylesheet" href="<?= base_url('assets/')?>plugins/fontawesome-free/css/all.min.css">
	<link rel="stylesheet" href="<?= base_url('assets/')?>plugins/icheck-bootstrap/icheck-bootstrap.min.css">
	<link rel="stylesheet" href="<?= base_url('assets/')?>dist/css/adminlte.min.css?v=3.2.0">
</head>

<body class="hold-transition login-page">
<div class="login-box">
	<div class="card card-outline card-primary">
		<div class="card-header text-center">
			<a href="<?= base_url('Auth')?>" class="h1"><b>Login</b>ADMIN</a>
		</div>
		<div class="card-body">
			<p class="login-box-msg">Sign in to start your session</p>
			<?= $this->session->flashdata('message'); ?>
			<?php $this->session->unset_userdata('message'); ?>
			<form action="<?= base_url('Auth')?>" method="post">
				<?= form_error('email', '<small class="text-danger pl-3">', '</small>'); ?>
				<div class="input-group mb-3">
					<input type="email" class="form-control" placeholder="Email" name="email"
						   value="<?= set_value('email')?>">
					<div class="input-group-append">
						<div class="input-group-text">
							<span class="fas fa-envelope"></span>
						</div>
					</div>
				</div>
				<?= form_error('password', '<small class="text-danger pl-3">', '</small>'); ?>
				<div class="input-group mb-3">
					<input type="password" class="form-control" placeholder="Password" name="password"
						   id="password">
					<div class="input-group-append">
						<div class="input-group-text">
							<span class="fas fa-lock" onclick="seePas()"></span>
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-8">

					</div>
					<div class="col-4">
						<button type="submit" class="btn btn-primary btn-block">Sign In</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>
<script src="<?= base_url('assets/')?>plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url('assets/')?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/')?>dist/js/adminlte.min.js?v=3.2.0"></script>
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
</body>

</html>
