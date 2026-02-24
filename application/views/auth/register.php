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
<body class="hold-transition register-page">
<div class="register-box">
    <div class="card card-outline card-primary">
        <div class="card-header text-center">
            <h3><b>PBD</b> ToolService</h3>
        </div>
        <div class="card-body">
            <p class="login-box-msg">Daftar Akun Baru</p>

            <?php if ($this->session->flashdata('flash-error')): ?>
                <div class="alert alert-danger"><?= $this->session->flashdata('flash-error') ?></div>
            <?php endif; ?>

            <!-- KUK 044: CSRF token via form_open -->
            <?= form_open('Auth/register', ['method' => 'post']) ?>
                <div class="input-group mb-3">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap"
                           value="<?= set_value('nama') ?>" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-user"></span></div>
                    </div>
                </div>
                <?= form_error('nama', '<small class="text-danger">', '</small>') ?>

                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email"
                           value="<?= set_value('email') ?>" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>
                <?= form_error('email', '<small class="text-danger">', '</small>') ?>

                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password (min 6 karakter)" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <?= form_error('password', '<small class="text-danger">', '</small>') ?>

                <div class="input-group mb-3">
                    <input type="password" name="password_confirm" class="form-control" placeholder="Konfirmasi Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>
                <?= form_error('password_confirm', '<small class="text-danger">', '</small>') ?>

                <div class="row">
                    <div class="col-8">
                        <a href="<?= base_url('Auth') ?>">Sudah punya akun? Login</a>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Daftar</button>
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
