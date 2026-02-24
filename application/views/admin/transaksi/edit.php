<section class="content-header">
	<div class="container-fluid">
		<div class="row mb-2">
			<div class="col-sm-6">
				<h1>Edit Transaksi</h1>
			</div>
			<div class="col-sm-6">
				<ol class="breadcrumb float-sm-right">
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
					<li class="breadcrumb-item"><a href="<?= base_url('Admin/Transaksi/list') ?>">List</a></li>
					<li class="breadcrumb-item active">Edit</li>
				</ol>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="card card-warning card-serv">
				<div class="card-header header-serv" style="background:#ffc107;color:#333;">
					<div class="row">
						<div class="col-md-6">
							<p class="text-header">Invoice</p>
							<p class="text-inv"><?= htmlspecialchars($transaksi->id_transaksi, ENT_QUOTES, 'UTF-8') ?></p>
						</div>
						<div class="col-md-6">
							<table class="table table-borderless">
								<tbody>
								<tr>
									<th>Tanggal</th>
									<td><input type="text" class="form-control form-control-sm mt-2"
											   value="<?= htmlspecialchars($transaksi->tanggal_masuk, ENT_QUOTES, 'UTF-8') ?>" readonly /></td>
								</tr>
								<tr>
									<th>Admin</th>
									<td><input type="text" class="form-control form-control-sm mt-2"
											   value="<?= htmlspecialchars($transaksi->nama_pegawai, ENT_QUOTES, 'UTF-8') ?>" readonly /></td>
								</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>

				<form id="editTransaksi">
					<!-- KUK 044: CSRF Token -->
					<input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
					<input type="hidden" name="invoice" value="<?= htmlspecialchars($transaksi->id_transaksi, ENT_QUOTES, 'UTF-8') ?>">

					<div class="card-body">
						<div class="row">
							<div class="col-md-6">
								<!-- Customer -->
								<div class="form-group">
									<label>Nama Konsumen</label>
									<select class="custom-select select2bs4" name="customers" id="customers">
										<option value="" disabled>-- Pilih Customer --</option>
										<?php foreach ($konsumen as $row): ?>
											<option value="<?= $row->id_konsumen ?>"
												<?= ($row->id_konsumen == $transaksi->id_konsumen) ? 'selected' : '' ?>>
												<?= htmlspecialchars($row->nama_konsumen, ENT_QUOTES, 'UTF-8') ?>
											</option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="form-group">
									<label>Alamat</label>
									<textarea class="form-control" rows="1" id="alamat" readonly></textarea>
								</div>
								<div class="form-group">
									<label>Kontak (Whatsapp)</label>
									<div class="input-group">
										<div class="input-group-prepend">
											<div class="input-group-text">+62</div>
										</div>
										<input type="number" class="form-control" id="whatsapp" readonly />
									</div>
								</div>
							</div>

							<div class="col-md-6">
								<!-- Total -->
								<div class="form-group">
									<label>TOTAL</label>
									<input type="text" class="form-control" name="totalAll" id="finalTotal" readonly />
								</div>
								<!-- Garansi -->
								<div class="form-group">
									<label>Garansi</label>
									<div class="input-group">
										<input type="number" min="0" class="form-control" name="longtime"
											   value="<?= (int) $garansi_longtime ?>" />
										<div class="input-group-append">
											<select class="custom-select" name="garansi">
												<?php
												$units = ['Hari', 'Minggu', 'Bulan', 'Tahun'];
												foreach ($units as $u): ?>
													<option value="<?= $u ?>" <?= ($garansi_unit === $u) ? 'selected' : '' ?>>
														<?= $u ?>
													</option>
												<?php endforeach; ?>
											</select>
										</div>
									</div>
								</div>
								<!-- Pembayaran -->
								<div class="form-group">
									<label>Pembayaran</label>
									<select name="payment" class="form-control">
										<option value="1" <?= ($transaksi->jenis_pembayaran == 1) ? 'selected' : '' ?>>Cash</option>
										<option value="2" <?= ($transaksi->jenis_pembayaran == 2) ? 'selected' : '' ?>>Transfer</option>
									</select>
								</div>
							</div>
							<div class="line"></div>
						</div>

						<!-- Tabel Produk — pre-filled dari detail existing -->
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
									<?php
									// Pre-fill dari detail existing
									$rowNum = 0;
									foreach ($details as $d):
										$rowNum++;
										// Stok tersedia = stok sekarang + qty transaksi ini (karena akan di-rollback)
										$availStok = $d->stok_sekarang;
									?>
									<tr id="row_<?= $rowNum ?>">
										<td>
											<select class="form-control select2bs4 esse" data-row-id="row_<?= $rowNum ?>"
													id="product_<?= $rowNum ?>" name="product[]" style="width:100%;"
													onchange="onchangeID('<?= $rowNum ?>')">
												<option value="">-- Pilih Produk --</option>
												<?php foreach ($produk as $p): ?>
													<option value="<?= $p->id_produk ?>"
														<?= ($p->id_produk == $d->id_produk) ? 'selected' : '' ?>>
														<?= htmlspecialchars($p->nama_produk, ENT_QUOTES, 'UTF-8') ?>
													</option>
												<?php endforeach; ?>
											</select>
										</td>
										<td>
											<input type="number" name="stok[]" id="stok_<?= $rowNum ?>"
												   class="form-control" value="<?= $availStok ?>" readonly>
										</td>
										<td>
											<input type="number" min="1" name="qty[]" id="qty_<?= $rowNum ?>"
												   class="form-control" value="<?= (int) $d->qty ?>"
												   onkeyup="getTotal(<?= $rowNum ?>)">
										</td>
										<td>
											<input type="text" name="harga[]" id="hrgJual_<?= $rowNum ?>"
												   class="form-control" value="<?= (int) $d->harga_jual ?>" readonly>
										</td>
										<td>
											<input type="text" name="subtotal[]" id="subtotal_<?= $rowNum ?>"
												   class="form-control" value="" readonly>
										</td>
										<td>
											<button type="button" class="btn btn-danger btn-block btn-sm"
													onclick="removeRow('<?= $rowNum ?>')">
												<i class="fa fa-trash"></i>
											</button>
										</td>
									</tr>
									<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>

					<div class="card-footer">
						<div class="btn-serv d-flex justify-content-between">
							<a href="<?= base_url('Admin/Transaksi/list') ?>" class="btn btn-default">
								<i class="fas fa-arrow-left"></i> Kembali
							</a>
							<button type="submit" class="btn btn-warning">
								<i class="fas fa-save"></i> Update Transaksi
							</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</section>

<!-- Cache row counter -->
<input type="hidden" id="cache" value="<?= $rowNum ?>">

<!-- Data detail lama untuk validasi stok (JSON) -->
<script>
	// Map: id_produk → qty lama (untuk hitung available stok)
	var oldDetailMap = {};
	<?php foreach ($details as $d): ?>
		oldDetailMap["<?= $d->id_produk ?>"] = <?= (int) $d->qty ?>;
	<?php endforeach; ?>
</script>

<!-- Sidebar active -->
<script>
	document.getElementById("sparepart-open").className += " menu-open";
	document.getElementById("sparepart-active").className += " active";
	document.getElementById("sparepart-list").className += " active";
	$(function() {
		$('.select2bs4').select2({ theme: 'bootstrap4' });
	});
</script>

<script>
	var base_url = "<?= base_url() ?>";
	var csrf_name = "<?= $this->security->get_csrf_token_name() ?>";
	var csrf_hash = "<?= $this->security->get_csrf_hash() ?>";

	// ══════════════════════════════════════════
	// ON LOAD: Hitung subtotal & total awal
	// ══════════════════════════════════════════
	$(document).ready(function() {
		// 1. Init Select2
		$('.select2bs4').select2({ theme: 'bootstrap4' });

		// 2. Hitung subtotal
		$("#product_info_table tbody tr").each(function() {
			var rowId = $(this).attr('id').substring(4);
			var harga = parseInt($("#hrgJual_" + rowId).val()) || 0;
			var qty   = parseInt($("#qty_" + rowId).val()) || 0;
			$("#subtotal_" + rowId).val(getRupiah(harga * qty));
		});
		finalTotal();

		// 3. Ambil customer ID langsung dari option[selected] di HTML (bukan dari Select2)
		var customerId = $('#customers option[selected]').val();

		if (customerId) {
			loadCustomerInfo(customerId);
		}
	});

	function loadCustomerInfo(customerId) {
		// Jika tidak ada parameter, ambil dari select2
		if (!customerId) {
			customerId = $('#customers').val();
		}

		if (!customerId) return;

		$.ajax({
			url: base_url + "Admin/Customer/customerAJAX_get",
			type: "POST",
			data: {
				id: customerId,
				[csrf_name]: csrf_hash
			},
			dataType: "json",
			success: function(response) {
				console.log('Response:', response);
				if (response.status == true && response.data) {
					var data = Array.isArray(response.data) ? response.data[0] : response.data;
					$('#alamat').val(data.alamat);
					$('#whatsapp').val(data.no_telepon);
				}
			},
			error: function(xhr) {
				console.log('AJAX Error:', xhr.status, xhr.responseText);
			}
		});
	}

	// ══════════════════════════════════════════
	// SUBMIT UPDATE
	// ══════════════════════════════════════════
	$('#editTransaksi').submit(function(e) {
		e.preventDefault();
		var isValid = true;

		// Cek customer
		var customerVal = $('#customers').select2('data')[0] ? $('#customers').select2('data')[0].id : '';
		if (!customerVal || customerVal === '') {
			isValid = false;
			errorMsg = 'Pilih customer terlebih dahulu!';
		}

		// Cek minimal 1 produk
		var hasProduct = false;
		$('.esse').each(function() {
			if ($(this).val() !== '' && $(this).val() !== null) {
				hasProduct = true;
			}
		});
		if (!hasProduct) isValid = false;

		// Cek qty terisi
		$('input[name="qty[]"]').each(function() {
			if ($(this).val() === '' || parseInt($(this).val()) < 1) {
				isValid = false;
				return false;
			}
		});

		if (isValid) {
			Swal.fire({
				title: 'Konfirmasi Update',
				text: 'Yakin ingin mengupdate transaksi ini?',
				icon: 'question',
				showCancelButton: true,
				confirmButtonText: 'Ya, Update!',
				cancelButtonText: 'Batal'
			}).then((result) => {
				if (result.isConfirmed) {
					var formData = $(this).serialize();
					$.ajax({
						url: base_url + 'Admin/Transaksi/update_post',
						type: 'post',
						dataType: 'json',
						data: $('#editTransaksi').serialize(),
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
				}
			});
		} else {
			Swal.fire('Error!', 'Pastikan semua inputan terisi dengan benar!', 'error');
		}
	});

	// ══════════════════════════════════════════
	// TAMBAH BARIS PRODUK BARU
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
						'<td><select class="form-control select2bs4 esse" data-row-id="' + row_id + '" id="product_' + row_id + '" name="product[]" style="width:100%;" onchange="onchangeID(' + row_id + ')">' +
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

	// Ketika produk dipilih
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
				data: { idprod: n, [csrf_name]: csrf_hash },
				success: function(response) {
					if (response) {
						// Stok = stok sekarang + rollback lama (jika produk ini ada di transaksi lama)
						var stokSekarang = parseInt(response.stok);
						var rollback = oldDetailMap[n] ? parseInt(oldDetailMap[n]) : 0;
						var availableStok = stokSekarang + rollback;

						$("#stok_" + row_id).val(availableStok);

						let qtyX = parseInt($("#qty_" + row_id).val());
						let qtyY = (!isNaN(qtyX) && qtyX >= 1) ? qtyX : 1;
						if (isNaN(qtyX) || qtyX < 1) {
							$("#qty_" + row_id).val('1');
							qtyY = 1;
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

	// Kalkulasi subtotal
	function getTotal(row_id) {
		var stok  = parseInt($("#stok_" + row_id).val()) || 0;
		var qty   = parseInt($("#qty_" + row_id).val()) || 0;
		var harga = parseInt($("#hrgJual_" + row_id).val()) || 0;

		if (qty < 1) {
			Swal.fire('Error!', 'Qty minimal 1!', 'error');
			$("#qty_" + row_id).val('1');
			qty = 1;
		} else if (qty > stok) {
			Swal.fire('Error!', 'Qty melebihi stok tersedia (' + stok + ')!', 'error');
			$("#qty_" + row_id).val(stok);
			qty = stok;
		}

		var subtotal = harga * qty;
		$("#subtotal_" + row_id).val(getRupiah(subtotal));
		finalTotal();
	}

	// Grand total
	function finalTotal() {
		var totalSubAmount = 0;
		$("#product_info_table tbody tr").each(function() {
			var count = $(this).attr('id').substring(4);
			var a = $("#subtotal_" + count).val();
			if (a) totalSubAmount += removeDot(a);
		});
		$("#finalTotal").val(getRupiah(totalSubAmount));
	}

	// Customer change
	$(document).on("change", "#customers", function() {
		loadCustomerInfo($(this).val());
	});
</script>
