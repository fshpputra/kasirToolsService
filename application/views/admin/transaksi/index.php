<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Penjualan</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Transaksi/list') ?>">List</a></li>
					<li class="breadcrumb-item active">Sell</li>
				</ol>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="card card-primary card-serv">
				<div class="card-header header-serv">
					<div class="row">
						<div class="col-md-6">
							<p class="text-header">Invoice</p>
							<p class="text-inv"><?= 'TRX-' . htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?></p>
						</div>
						<div class="col-md-6">
							<table class="table table-borderless">
								<tbody>
								<tr class="tanggal">
									<th>Tanggal</th>
									<td><input type="date" class="form-control form-control-sm mt-2" name="tgl"
											   id="tgl" value="<?= date('Y-m-d') ?>" readonly /></td>
								</tr>
								<tr class="kasir">
									<th>Kasir</th>
									<td><input type="text" class="form-control form-control-sm mt-2"
											   value="<?= htmlspecialchars($users->nama_pegawai, ENT_QUOTES, 'UTF-8') ?>" readonly /></td>
								</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<form id="penjualan">
					<!-- KUK 044: CSRF Token -->
					<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
					<input type="hidden" name="invoice" value="<?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?>">
					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label>
										<span>Nama Konsumen</span>
									</label>
									<select class="custom-select select2bs4" name="customers" id="customers">
										<option value="" selected disabled>-- Pilih Customer --</option>
										<?php foreach ($konsumen as $row): ?>
											<option value="<?= $row->id_konsumen ?>">
												<?= htmlspecialchars($row->nama_konsumen, ENT_QUOTES, 'UTF-8') ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>

								<div class="form-group">
									<label>Alamat</label>
									<textarea class="form-control" rows="1" id="alamat" name="alamat" readonly></textarea>
								</div>

								<div class="form-group">
									<label>Kontak (Whatsapp)</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<div class="input-group-text">+62</div>
										</div>
										<input type="number" min="1" class="form-control" id="whatsapp" name="whatsapp" value="" readonly />
									</div>
								</div>
							</div>

							<div class="col-md-6">
								<div class="form-group">
									<label>TOTAL</label>
									<input type="text" class="form-control" name="totalAll" id="finalTotal" readonly />
								</div>
								<div class="form-group">
									<label>Garansi</label>
									<div class="input-group">
										<input type="number" min="0" class="form-control" placeholder="0"
											   id="garansi" name="longtime" value="0" />
										<div class="input-group-append">
											<select class="custom-select" name="garansi">
												<option value="Hari">Hari</option>
												<option value="Minggu">Minggu</option>
												<option value="Bulan">Bulan</option>
												<option value="Tahun">Tahun</option>
											</select>
										</div>
									</div>
								</div>
								<div class="form-group">
									<label>Pembayaran</label>
									<select name="payment" class="form-control" id="payment">
										<option value="1" selected>Cash</option>
										<option value="2">Transfer</option>
									</select>
								</div>
							</div>
							<div class="line"></div>
						</div>

						<!-- Tabel Produk -->
						<div class="row">
							<div class="col-12">
								<table class="table" id="product_info_table">
									<thead>
									<tr>
										<th style="width:30%">Produk</th>
										<th style="width:10%">Stok</th>
										<th style="width:10%">Qty</th>
										<th style="width:20%">Harga Jual</th>
										<th style="width:15%">Sub Total</th>
										<th style="width:5%">
											<button type="button" id="add_row" class="btn btn-primary btn-block btn-sm">
												<i class="fa fa-plus"></i>
											</button>
										</th>
									</tr>
									</thead>
									<tbody>
									<tr id="row_1">
										<td>
											<select class="form-control select2bs4 esse" data-row-id="row_1"
													id="product_1" name="product[]" style="width:100%;"
													onchange="onchangeID('1')">
												<option value="">-- Pilih Produk --</option>
												<?php foreach ($produk as $row): ?>
													<option value="<?= $row->id_produk ?>">
														<?= htmlspecialchars($row->nama_produk, ENT_QUOTES, 'UTF-8') ?>
													</option>
												<?php endforeach; ?>
											</select>
										</td>
										<td><input type="number" name="stok[]" id="stok_1" class="form-control" readonly></td>
										<td><input type="number" min="1" name="qty[]" id="qty_1" class="form-control" onkeyup="getTotal(1)"></td>
										<td><input type="text" name="harga[]" id="hrgJual_1" class="form-control" readonly></td>
										<td><input type="text" name="subtotal[]" id="subtotal_1" class="form-control" readonly></td>
										<td>
											<button type="button" class="btn btn-danger btn-block btn-sm" onclick="removeRow('1')">
												<i class="fa fa-trash"></i>
											</button>
										</td>
									</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
					<div class="card-footer">
						<div class="btn-serv">
							<button type="submit" class="btn btn-secondary dark-custom">
								<i class="fas fa-save"></i> Simpan
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<!-- Cache row counter -->
<input type="hidden" id="cache" value="1">

<!-- Modal Tambah Customer -->
<div class="modal fade" id="modal-default">
	<div class="modal-dialog modal-dialog-centered modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Customer Baru</h5>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<form id="modal-customers">
				<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
				<div class="modal-body">
					<div class="form-group">
						<label>Nama Konsumen</label>
						<input type="text" class="form-control" name="namaCust" required />
					</div>
					<div class="form-group">
						<label>Alamat</label>
						<textarea class="form-control" rows="1" name="alamatCust" required></textarea>
					</div>
					<div class="form-group">
						<label>Kontak (Whatsapp)</label>
						<div class="input-group">
							<div class="input-group-prepend">
								<div class="input-group-text">+62</div>
							</div>
							<input type="number" min="1" class="form-control" name="wacust" required />
						</div>
					</div>
				</div>
				<div class="modal-footer justify-content-between">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<button type="submit" class="btn btn-primary">Simpan</button>
				</div>
			</form>
		</div>
	</div>
</div>

<!-- Sidebar active -->
<script>
	document.getElementById("sparepart-open").className += " menu-open";
	document.getElementById("sparepart-active").className += " active";
	document.getElementById("sparepart-input").className += " active";
	$(function() {
		$('.select2bs4').select2({ theme: 'bootstrap4' });
	});
</script>

<script>
	var base_url = "<?= base_url() ?>";
	var csrf_name = "<?= $this->security->get_csrf_token_name() ?>";
	var csrf_hash = "<?= $this->security->get_csrf_hash() ?>";

	// ══════════════════════════════════════════
	// SUBMIT FORM PENJUALAN
	// ══════════════════════════════════════════
	$('#penjualan').submit(function(e) {
		e.preventDefault();
		var isValid = true;
		var errorMsg = '';

		// Cek customer dipilih
		var customerVal = $('#customers').select2('data')[0] ? $('#customers').select2('data')[0].id : '';
		if (!customerVal || customerVal === '') {
			isValid = false;
			errorMsg = 'Pilih customer terlebih dahulu!';
		}

		// Cek total tidak kosong/nol
		if ($('#finalTotal').val() === '' || $('#finalTotal').val() === '0.00') {
			isValid = false;
			errorMsg = 'Total tidak boleh kosong!';
		}

		// Cek minimal 1 produk dipilih dengan qty valid
		var hasProduct = false;
		$('.esse').each(function() {
			if ($(this).val() !== '' && $(this).val() !== null) {
				hasProduct = true;
			}
		});
		if (!hasProduct) {
			isValid = false;
			errorMsg = 'Pilih minimal 1 produk!';
		}

		// Cek qty semua produk terisi dan > 0
		$('input[name="qty[]"]').each(function() {
			if ($(this).val() === '' || parseInt($(this).val()) < 1) {
				isValid = false;
				errorMsg = 'Qty produk harus diisi dan lebih dari 0!';
				return false;
			}
		});

		if (isValid) {
			var formData = $(this).serialize();
			$.ajax({
				url: base_url + 'Admin/Transaksi/penjualan_post',
				type: 'post',
				dataType: 'json',
				data: formData,
				success: function(response) {
					if (response.status == false) {
						Swal.fire('Error!', response.message, 'error');
					} else {
						Swal.fire('Success!', response.message, 'success')
							.then(() => {
								window.location.href = base_url + "Admin/Transaksi/list";
							});
					}
				},
				error: function(xhr) {
					console.log(xhr.responseText);
					Swal.fire('Error!', 'Gagal menghubungi server.', 'error');
				}
			});
		} else {
			Swal.fire('Error!', errorMsg || 'Pastikan semua inputan terisi!', 'error');
		}
	});

	// ══════════════════════════════════════════
	// TAMBAH BARIS PRODUK
	// ══════════════════════════════════════════
	$(function() {
		$("#add_row").unbind('click').bind('click', function() {
			var cacheID = document.getElementById('cache');
			var row_id = parseInt(cacheID.value) + 1;
			cacheID.value = row_id;

			$.ajax({
				url: base_url + 'Admin/Transaksi/getProdukByStok',
				type: 'POST',
				dataType: 'json',
				data: { [csrf_name]: csrf_hash },
				success: function(response) {
					var html = '<tr id="row_' + row_id + '">' +
						'<td>' +
						'<select class="form-control select2bs4 esse" data-row-id="' + row_id + '" id="product_' + row_id + '" name="product[]" style="width:100%;" onchange="onchangeID(' + row_id + ')">' +
						'<option value="">-- Pilih Produk --</option>';

					if (response && response.length > 0) {
						$.each(response, function(index, value) {
							html += '<option value="' + value.id_produk + '">' + value.nama_produk + '</option>';
						});
					}

					html += '</select></td>' +
						'<td><input type="number" name="stok[]" id="stok_' + row_id + '" class="form-control" readonly></td>' +
						'<td><input type="number" min="1" name="qty[]" id="qty_' + row_id + '" class="form-control" onkeyup="getTotal(' + row_id + ')"></td>' +
						'<td><input type="text" name="harga[]" id="hrgJual_' + row_id + '" class="form-control" readonly></td>' +
						'<td><input type="text" name="subtotal[]" id="subtotal_' + row_id + '" class="form-control" readonly></td>' +
						'<td><button type="button" class="btn btn-danger btn-block btn-sm" onclick="removeRow(' + row_id + ')"><i class="fa fa-trash"></i></button></td>' +
						'</tr>';

					$("#product_info_table tbody tr:last").after(html);
					$(".select2bs4").select2({ theme: 'bootstrap4' });
				}
			});
		});
	});

	// ══════════════════════════════════════════
	// HELPER FUNCTIONS
	// ══════════════════════════════════════════

	function removeRow(tr_id) {
		if ($("#product_info_table tbody tr").length > 1) {
			$("#product_info_table tbody tr#row_" + tr_id).remove();
			finalTotal();
		}
	}

	function getRupiah(value) {
		return value.toFixed(2).replace(/(\d)(?=(\d{3})+\.)/g, '$1,');
	}

	function removeDot(val) {
		val = val.replace(/\,/g, '');
		val = parseInt(val, 10);
		return isNaN(val) ? 0 : val;
	}

	// Ketika produk dipilih → isi stok & harga
	function onchangeID(row_id) {
		var n = $("#product_" + row_id).val();
		var c = "product_" + row_id;
		var stat = true;

		// Cek duplikat produk
		if ($(".esse").length > 1) {
			$(".esse").each(function() {
				let value = $(this).val();
				let idclss = $(this).attr('id');
				if (value != '' && idclss != c && n == value) {
					Swal.fire('Error!', 'Produk sudah ada!', 'error');
					$("#product_" + row_id).val('').change();
					$("#stok_" + row_id).val('');
					$("#qty_" + row_id).val('');
					$("#hrgJual_" + row_id).val('');
					$("#subtotal_" + row_id).val('');
					finalTotal();
					stat = false;
					return false;
				}
			});
		}

		if (!!n && stat) {
			$.ajax({
				url: base_url + 'Admin/Transaksi/produkById',
				type: 'post',
				dataType: 'json',
				data: {
					idprod: n,
					[csrf_name]: csrf_hash
				},
				success: function(response) {
					if (response) {
						$("#stok_" + row_id).val(response.stok);
						let qtyX = parseInt($("#qty_" + row_id).val());
						let qtyY = (!isNaN(qtyX) && qtyX > 1) ? qtyX : 1;
						if (isNaN(qtyX) || qtyX < 1) {
							$("#qty_" + row_id).val('1');
						}
						var harga = parseInt(response.hrg_jual);
						$("#hrgJual_" + row_id).val(harga);
						var subtotal = harga * qtyY;
						$("#subtotal_" + row_id).val(getRupiah(subtotal));
						finalTotal();
					}
				}
			});
		}
	}

	// Kalkulasi subtotal ketika qty berubah
	function getTotal(row_id) {
		var stok = parseInt($("#stok_" + row_id).val()) || 0;
		var qty  = parseInt($("#qty_" + row_id).val()) || 0;
		var harga = parseInt($("#hrgJual_" + row_id).val()) || 0;
		var subtotal = harga * qty;

		$("#subtotal_" + row_id).val(getRupiah(subtotal));

		if (qty < 1) {
			Swal.fire('Error!', 'Qty minimal 1!', 'error');
			$("#qty_" + row_id).val('1');
			$("#subtotal_" + row_id).val(getRupiah(harga));
		} else if (qty > stok) {
			Swal.fire('Error!', 'Qty melebihi stok!', 'error');
			$("#qty_" + row_id).val(stok);
			$("#subtotal_" + row_id).val(getRupiah(harga * stok));
		}
		finalTotal();
	}

	// Hitung grand total
	function finalTotal() {
		var totalSubAmount = 0;
		$("#product_info_table tbody tr").each(function() {
			var count = $(this).attr('id').substring(4);
			var a = $("#subtotal_" + count).val();
			if (a) totalSubAmount += removeDot(a);
		});
		$("#finalTotal").val(getRupiah(totalSubAmount));
	}

	// ══════════════════════════════════════════
	// CUSTOMER SELECT — isi alamat & whatsapp
	// ══════════════════════════════════════════
	$(document).on("change", "#customers", function() {
		let customerId = $(this).val();
		$.ajax({
			url: base_url + "Admin/Transaksi/customerAJAX_get",
			type: "POST",
			data: {
				id: customerId,
				[csrf_name]: csrf_hash
			},
			dataType: "json",
			success: function(response) {
				if (response.status == true && response.data && response.data.length > 0) {
					$('#alamat').val(response.data[0].alamat);
					$('#whatsapp').val(response.data[0].no_telepon);
				} else {
					$('#alamat').val('');
					$('#whatsapp').val('');
				}
			}
		});
	});

	// ══════════════════════════════════════════
	// MODAL TAMBAH CUSTOMER
	// ══════════════════════════════════════════
	$('#modal-customers').submit(function(e) {
		e.preventDefault();
		var formData = $(this).serialize();
		var isValid = true;
		$('#modal-customers input:visible, #modal-customers textarea:visible').each(function() {
			if ($(this).val().trim() === '') {
				isValid = false;
				return false;
			}
		});
		if (isValid) {
			$.ajax({
				url: base_url + 'Admin/Customer/customerAJAX_post',
				type: 'post',
				dataType: 'json',
				data: { formData: formData },
				success: function(response) {
					if (response.status == false) {
						Swal.fire('Error!', response.message, 'error');
					} else {
						Swal.fire('Success!', response.message, 'success')
							.then(() => { location.reload(); });
					}
				}
			});
		} else {
			Swal.fire('Error!', 'Pastikan semua inputan terisi!', 'error');
		}
	});
</script>
