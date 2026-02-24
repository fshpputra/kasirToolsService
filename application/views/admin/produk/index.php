<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1>Produk</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Produk</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <!-- KUK 026: Flash message -->
        <?php if ($this->session->flashdata('flash-success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $this->session->flashdata('flash-success') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('flash-error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $this->session->flashdata('flash-error') ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Produk</h3>
                <div class="card-tools">
                    <a href="<?= base_url('Admin/Produk/add') ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Produk
                    </a>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped" id="dataTable">
                    <thead>
                    <tr>
                        <th>Gambar</th>
						<th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                        <th>Harga Modal</th>
                        <th>Harga Jual</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php $no = isset($start_no) ? $start_no : 1; ?>
                    <?php foreach ($list as $row): ?>
                        <tr>
                            <!-- KUK 024: Tampilkan gambar produk -->
                            <td>
                                <?php if (!empty($row->gambar) && file_exists('./uploads/produk/' . $row->gambar)): ?>
                                    <img src="<?= base_url('uploads/produk/' . $row->gambar) ?>"
                                         alt="<?= htmlspecialchars($row->nama_produk, ENT_QUOTES, 'UTF-8') ?>"
                                         style="width:60px;height:60px;object-fit:cover;" class="img-thumbnail">
                                <?php else: ?>
                                    <span class="badge badge-secondary">No Image</span>
                                <?php endif; ?>
                            </td>
                            <!-- KUK 044: XSS Prevention — htmlspecialchars -->
							<td><?= htmlspecialchars($row->kode_produk, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($row->nama_produk, ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int) $row->stok ?></td>
                            <td>Rp <?= number_format($row->hrg_modal) ?></td>
                            <td>Rp <?= number_format($row->hrg_jual) ?></td>
                            <td>
                                <a href="<?= base_url('Admin/Produk/edit/' . encrypt_url($row->id_produk)) ?>"
                                   class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>

                                <!-- KUK 044: Delete harus POST (bukan GET link) -->
                                <?= form_open('Admin/Produk/delete/' . encrypt_url($row->id_produk), [
                                    'style' => 'display:inline',
                                    'onsubmit' => "return confirm('Yakin hapus produk ini?')"
                                ]) ?>
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?= form_close() ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</section>

<script>
	document.getElementById("produk").className += " active";

	$(document).ready(function () {
		$('#dataTable').DataTable({
			"responsive": true,
			"autoWidth": false,
			"pageLength": 10,
			"lengthMenu": [5, 10, 25, 50, 100],
			"language": {
				"search": "Cari:",
				"lengthMenu": "Tampilkan _MENU_ data",
				"zeroRecords": "Data tidak ditemukan",
				"info": "Menampilkan _START_–_END_ dari _TOTAL_ data",
				"infoEmpty": "Tidak ada data",
				"infoFiltered": "(difilter dari _MAX_ total data)",
				"paginate": {
					"first": "Pertama",
					"last": "Terakhir",
					"next": "&raquo;",
					"previous": "&laquo;"
				}
			},
			"columnDefs": [
				{ "orderable": false, "targets": [1, 6] }, // kolom Gambar & Aksi tidak bisa di-sort
				{ "searchable": false, "targets": [0, 1, 6] } // kolom No, Gambar, Aksi tidak ikut search
			],
			"order": [[2, "asc"]] // default sort by Nama Produk
		});
	});
</script>
