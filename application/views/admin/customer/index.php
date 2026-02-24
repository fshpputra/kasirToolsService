<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Customers</h1>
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
			<a class="btn btn-primary" data-toggle="modal" data-target="#modal-default"><i
					class="fas fa-plus"></i>&nbsp;add
				new
			</a>
		</div>
		<div class="card-body">
			<!-- FILTER BAR -->
			<form method="get" action="<?= base_url('Admin/Customer/index') ?>" id="filter-form">
				<div class="row mb-3">
					<div class="col-md-5">
						<label>Cari Customer</label>
						<input type="text" name="search" class="form-control"
							   placeholder="Nama atau nomor whatsapp..."
							   value="<?= htmlspecialchars($search ?? '') ?>">
					</div>
					<div class="col-md-3">
						<label>Urutkan</label>
						<select name="sort" class="form-control">
							<option value="id_konsumen" <?= ($sort ?? '') == 'id_konsumen' ? 'selected' : '' ?>>Default</option>
							<option value="nama_konsumen" <?= ($sort ?? '') == 'nama_konsumen' ? 'selected' : '' ?>>Nama</option>
							<option value="alamat" <?= ($sort ?? '') == 'alamat' ? 'selected' : '' ?>>Alamat</option>
							<option value="no_telepon" <?= ($sort ?? '') == 'no_telepon' ? 'selected' : '' ?>>Whatsapp</option>
						</select>
					</div>
					<div class="col-md-2">
						<label>Arah</label>
						<select name="order" class="form-control">
							<option value="ASC" <?= ($order ?? '') == 'ASC' ? 'selected' : '' ?>>A → Z / Kecil</option>
							<option value="DESC" <?= ($order ?? '') == 'DESC' ? 'selected' : '' ?>>Z → A / Besar</option>
						</select>
					</div>
					<div class="col-md-2 d-flex align-items-end">
						<button type="submit" class="btn btn-primary mr-1" style="flex:1">
							<i class="fas fa-search"></i> Filter
						</button>
						<a href="<?= base_url('Admin/Customer/index') ?>" class="btn btn-secondary">
							<i class="fas fa-times"></i>
						</a>
					</div>
				</div>
			</form>
			<!-- END FILTER BAR -->
			<table id="dataTable" class="table table-bordered table-striped">
				<thead>
				<tr>
					<th>Nama</th>
					<th>Alamat</th>
					<th>Whatshapp</th>
					<th>Action</th>
				</tr>
				</thead>
				<tbody>
				<?php foreach($customers as $row):?>
					<tr>
						<td><?= $row->nama_konsumen;?></td>
						<td><?= $row->alamat;?></td>
						<td>+62 <?= $row->no_telepon;?></td>
						<td>
							<div class="btn-group">
								<a href="<?= base_url('Admin/Customer/edit/'.encrypt_url($row->id_konsumen))?>"
								   class="btn btn-success btn-sm"><i class="fas fa-edit"></i>
								</a>
								<?= form_open('Admin/Customer/delete/' . encrypt_url($row->id_konsumen), [
									'style' => 'display:inline',
									'onsubmit' => "return confirm('Yakin hapus Customer ini?')"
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
			<!-- KUK 031: Server-side Pagination -->
			<div class="d-flex justify-content-between align-items-center mt-3">
				<small class="text-muted">
					<?= $pagination_info ?? '' ?>
				</small>
				<div>
					<?= isset($pagination) ? $pagination : '' ?>
				</div>
			</div>
		</div>
</section>
<div class="modal fade" id="modal-default">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">New Customer</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<form id="modal-customers">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>"
					   value="<?= $this->security->get_csrf_hash() ?>">
				<div class="modal-body">
					<div class="form-group">
						<label for="exampleInputEmail1">Nama Konsumen</label>
						<input type="text" class="form-control" placeholder="" name="namaCust" />
					</div>
					<div class="form-group">
						<label for="exampleInputEmail1">Alamat</label>
						<textarea class="form-control" rows="1" placeholder="" name="alamatCust"></textarea>
					</div>
					<div>
						<label for="exampleInputEmail1">Kontak (Whatsapp)</label>
						<div class="input-group mb-3">
							<div class="input-group-prepend">
								<div class="input-group-text">+62</div>
							</div>
							<input type="number" min="1" class="form-control" placeholder="integer (positive)"
								   id="dateOut" name="wacust" value="" required="" />
						</div>
					</div>
				</div>
				<div class="modal-footer justify-content-between">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Save changes</button>
				</div>
			</form>
		</div>
	</div>
</div>
<script>
	document.getElementById("customers").className += " active";
</script>
<script>

	$('#modal-customers').submit(function(e) {
		e.preventDefault();
		var formData = $(this).serialize();
		var isValid = true;
		$('#modal-customers input, #modal-customers textarea').each(function() {
			if ($(this).val() === '') {
				isValid = false;
				return false;
			}
		});
		if (isValid) {
			var base_url = "<?= base_url()?>";
			$.ajax({
				url: base_url + 'Admin/Customer/customerAJAX_post',
				type: 'post',
				dataType: 'json',
				data: formData,
				success: function(response) {
					if (response.status == false) {
						Swal.fire(
							'Error!',
							response.message,
							'error'
						)
					} else {
						Swal.fire(
							'Success!',
							response.message,
							'success'
						)
						location.reload();
					}

				}
			});
		} else {
			Swal.fire(
				'Error!',
				'Pastikan semua inputan terisi!',
				'error'
			)
		}

	})
</script>
