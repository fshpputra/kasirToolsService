<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/') ?>dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h3><b>PBD</b> ToolService</h3>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Login untuk masuk ke sistem</p>

            <!-- KUK 026: Flash message -->
            <?php if ($this->session->flashdata('flash-success')): ?>
                <div class="alert alert-success"><?= $this->session->flashdata('flash-success') ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('flash-error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('flash-error') ?></div>
            <?php endif; ?>

            <!-- KUK 044: CSRF token otomatis dari form_open -->
            <?= form_open('Auth', ['method' => 'post']) ?>
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email"
                           value="<?= set_value('email') ?>" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>
                <?= form_error('email', '<small class="text-danger">', '</small>') ?>

                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <?= form_error('password', '<small class="text-danger">', '</small>') ?>

                <div class="row">
                    <div class="col-8">
                        <a href="<?= base_url('Auth/register') ?>">Belum punya akun? Daftar</a>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </div>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/') ?>plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url('assets/') ?>dist/js/adminlte.min.js"></script>
</body>
</html>
