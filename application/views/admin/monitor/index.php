<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1><i class="fas fa-tv"></i> System Monitor</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Monitor</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- KUK 030: Performance Monitoring -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $memory_usage ?></h3>
                        <p>Memory Usage</p>
                    </div>
                    <div class="icon"><i class="fas fa-memory"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= $memory_peak ?></h3>
                        <p>Peak Memory</p>
                    </div>
                    <div class="icon"><i class="fas fa-tachometer-alt"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= $response_time ?></h3>
                        <p>Response Time</p>
                    </div>
                    <div class="icon"><i class="fas fa-clock"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?= $php_version ?></h3>
                        <p>PHP Version</p>
                    </div>
                    <div class="icon"><i class="fab fa-php"></i></div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- System Info -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Info Sistem</h3></div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped">
                            <tr><td>CodeIgniter</td><td><strong><?= $ci_version ?></strong></td></tr>
							<tr><td>Framework</td><td><strong>CodeIgniter <?= $ci_version ?></strong></td></tr>
							<tr><td>Bootstrap</td><td><strong><?= $bootstrap_version ?></strong></td></tr>
							<tr><td>jQuery</td><td><strong><?= $jquery_version ?></strong></td></tr>
							<tr><td>AdminLTE</td><td><strong><?= $adminlte_version ?></strong></td></tr>
                            <tr><td>Server</td><td><?= htmlspecialchars($server_software, ENT_QUOTES, 'UTF-8') ?></td></tr>
                            <tr><td>OS</td><td><?= htmlspecialchars($os, ENT_QUOTES, 'UTF-8') ?></td></tr>
                            <?php if (isset($db_driver)): ?>
                            <tr><td>Database Driver</td><td><?= $db_driver ?></td></tr>
                            <tr><td>Database Version</td><td><?= $db_version ?></td></tr>
                            <tr><td>Database Name</td><td><?= htmlspecialchars($db_name, ENT_QUOTES, 'UTF-8') ?></td></tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>

                <!-- PHP Extensions -->
                <div class="card">
                    <div class="card-header"><h3 class="card-title">PHP Extensions</h3></div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped">
                            <?php foreach ($extensions as $ext => $status): ?>
                                <tr>
                                    <td><?= $ext ?></td>
                                    <td>
                                        <?php if ($status === 'Aktif'): ?>
                                            <span class="badge badge-success"><?= $status ?></span>
                                        <?php else: ?>
                                            <span class="badge badge-danger"><?= $status ?></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Database Tables -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Tabel Database & Jumlah Record</h3></div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-striped">
                            <thead><tr><th>Tabel</th><th>Jumlah Record</th></tr></thead>
                            <tbody>
                            <?php if (isset($tables)): ?>
                                <?php foreach ($tables as $table => $count): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($table, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="badge badge-primary"><?= $count ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- KUK 030: Log Viewer -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-file-alt"></i> Log Viewer (500 baris terakhir)</h3>
                <div class="card-tools">
                    <select id="logLevel" class="form-control form-control-sm" style="width:auto;display:inline-block">
                        <option value="">Semua Level</option>
                        <option value="ERROR">ERROR</option>
                        <option value="INFO">INFO</option>
                        <option value="DEBUG">DEBUG</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                <div style="max-height:400px;overflow-y:auto;font-family:monospace;font-size:12px;background:#1e1e1e;color:#d4d4d4;padding:10px;border-radius:4px;">
                    <?php if (!empty($recent_logs)): ?>
                        <?php foreach ($recent_logs as $line): ?>
                            <?php
                            $class = '';
                            if (strpos($line, 'ERROR') !== false) $class = 'color:#f44336';
                            elseif (strpos($line, 'INFO') !== false) $class = 'color:#4caf50';
                            elseif (strpos($line, 'DEBUG') !== false) $class = 'color:#2196f3';
                            ?>
                            <div class="log-line" style="<?= $class ?>"><?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?></div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">Belum ada log.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Log Files List -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">File Log Tersedia</h3></div>
            <div class="card-body">
                <?php if (!empty($log_files)): ?>
                    <div class="list-group">
                        <?php foreach ($log_files as $lf): ?>
                            <span class="list-group-item list-group-item-action py-1">
                                <i class="fas fa-file-alt text-muted"></i>
                                <?= htmlspecialchars(basename($lf), ENT_QUOTES, 'UTF-8') ?>
                                <small class="text-muted float-right"><?= date('Y-m-d H:i', filemtime($lf)) ?></small>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">Tidak ada file log.</p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>
<script>
	document.getElementById("monitorM").className += " active";
</script>
<script>
    // Filter log by level (client-side)
    document.getElementById('logLevel').addEventListener('change', function() {
        var level = this.value;
        var lines = document.querySelectorAll('.log-line');
        lines.forEach(function(line) {
            if (!level || line.textContent.indexOf(level) !== -1) {
                line.style.display = '';
            } else {
                line.style.display = 'none';
            }
        });
    });
</script>
