<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1>Dashboard</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item active">Home</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        <!-- KUK 020: Menampilkan data agregasi (SUM, COUNT) -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>Rp <?= number_format(isset($total_revenue) ? $total_revenue : 0) ?></h3>
                        <p>Total Revenue</p>
                    </div>
                    <div class="icon"><i class="fas fa-money-bill-wave"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>Rp <?= number_format(isset($total_profit) ? $total_profit : 0) ?></h3>
                        <p>Total Profit</p>
                    </div>
                    <div class="icon"><i class="fas fa-chart-line"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= isset($trx_count) ? $trx_count : 0 ?></h3>
                        <p>Total Transaksi</p>
                    </div>
                    <div class="icon"><i class="fas fa-shopping-cart"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?= isset($total_item) ? $total_item : 0 ?></h3>
                        <p>Item Terjual</p>
                    </div>
                    <div class="icon"><i class="fas fa-boxes"></i></div>
                </div>
            </div>
        </div>

        <!-- Filter Tanggal -->
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Filter Periode</h5></div>
            <div class="card-body">
                <div class="row g-2 align-items-center">
                    <div class="col-auto py-2">
                        <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#modal-searchDate">Cari Tanggal</button>
                    </div>
                    <div class="col-auto py-2">
                        <button class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#modal-searchCustom">Rentang Custom</button>
                    </div>
                    <div class="col-auto py-2">
                        <?= form_open('Admin/Dashboard') ?>
                            <button type="submit" name="this_month" class="btn btn-primary btn-sm" value="1">Bulan Ini</button>
                        <?= form_close() ?>
                    </div>
                    <div class="col-auto py-2">
                        <?= form_open('Admin/Dashboard') ?>
                            <button type="submit" name="last_month" class="btn btn-warning btn-sm" value="2">Bulan Lalu</button>
                        <?= form_close() ?>
                    </div>
                    <div class="col-auto py-2">
                        <a href="<?= base_url('Admin/Dashboard') ?>" class="btn btn-info btn-sm">Default</a>
                    </div>
                </div>
                <?php if (isset($date_from) && $date_from): ?>
                    <small class="text-muted">Menampilkan data: <?= htmlspecialchars($date_from) ?> s/d <?= htmlspecialchars($date_to) ?></small>
                <?php endif; ?>
            </div>
        </div>

        <div class="row">
            <!-- KUK 020: Revenue per Pembayaran (GROUP BY) -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Revenue per Pembayaran</h3></div>
                    <div class="card-body">
                        <table class="table table-bordered table-sm">
                            <thead><tr><th>Jenis</th><th>Jumlah Trx</th><th>Total</th></tr></thead>
                            <tbody>
                            <?php if (isset($revenue_per_payment)): ?>
                                <?php foreach ($revenue_per_payment as $rp): ?>
                                    <tr>
                                        <td><?= $rp->jenis_pembayaran == 1 ? 'Cash' : 'Transfer' ?></td>
                                        <td><?= (int) $rp->jumlah ?></td>
                                        <td class="text-right">Rp <?= number_format($rp->total) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>


            <div class="col-md-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Top 5 Produk Terlaris</h3></div>
                    <div class="card-body">
                        <table class="table table-bordered table-sm">
                            <thead><tr><th>Produk</th><th>Qty Terjual</th><th>Pendapatan</th></tr></thead>
                            <tbody>
                            <?php if (isset($best_seller)): ?>
                                <?php foreach ($best_seller as $bs): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($bs->nama_produk, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= (int) $bs->total_terjual ?></td>
                                        <td class="text-right">Rp <?= number_format($bs->total_pendapatan) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- KUK 020: Revenue per Bulan (GROUP BY MONTH) -->
        <div class="card">
            <div class="card-header"><h3 class="card-title">Revenue per Bulan (<?= date('Y') ?>)</h3></div>
            <div class="card-body">
                <table class="table table-bordered table-sm">
                    <thead><tr><th>Bulan</th><th>Jumlah Trx</th><th>Total Revenue</th></tr></thead>
                    <tbody>
                    <?php
                    $namaBulan = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
                    if (isset($revenue_per_bulan)):
                        foreach ($revenue_per_bulan as $rb): ?>
                            <tr>
                                <td><?= $namaBulan[(int) $rb->bulan] ?></td>
                                <td><?= (int) $rb->jumlah_trx ?></td>
                                <td class="text-right">Rp <?= number_format($rb->total) ?></td>
                            </tr>
                        <?php endforeach;
                    endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary Info -->
        <div class="row">
            <div class="col-md-6">
                <div class="info-box"><span class="info-box-icon bg-primary"><i class="fas fa-users"></i></span>
                    <div class="info-box-content"><span class="info-box-text">Total Konsumen</span>
                        <span class="info-box-number"><?= isset($konsumen_count) ? $konsumen_count : 0 ?></span></div></div>
            </div>
            <div class="col-md-6">
                <div class="info-box"><span class="info-box-icon bg-primary"><i class="fas fa-box"></i></span>
                    <div class="info-box-content"><span class="info-box-text">Total Jenis Produk</span>
                        <span class="info-box-number"><?= isset($produk_count) ? $produk_count : 0 ?></span></div></div>
            </div>
        </div>

    </div>

    <!-- Modals -->
    <div class="modal fade" id="modal-searchDate">
        <div class="modal-dialog"><div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Cari Tanggal</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <?= form_open('Admin/Dashboard') ?>
            <div class="modal-body">
                <label>Pilih Tanggal</label>
                <input type="date" class="form-control" required name="tgl_a">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
            <?= form_close() ?>
        </div></div>
    </div>

    <div class="modal fade" id="modal-searchCustom">
        <div class="modal-dialog"><div class="modal-content">
            <div class="modal-header"><h5 class="modal-title">Rentang Custom</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <?= form_open('Admin/Dashboard') ?>
            <div class="modal-body">
                <label>Dari</label>
                <input type="date" class="form-control mb-2" required name="tgl_x">
                <label>Sampai</label>
                <input type="date" class="form-control" required name="tgl_y">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>
            <?= form_close() ?>
        </div></div>
    </div>
</section>

<script>document.getElementById("dashboard").className += " active";</script>
