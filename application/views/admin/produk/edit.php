<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1>Edit Produk</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('Admin/Produk') ?>">Produk</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <?= form_open_multipart('Admin/Produk/edit/' . encrypt_url($list->id_produk)) ?>
					<div class="form-group">
						<label>Kode Produk <span class="text-danger">*</span></label>
						<?= form_error('name', '<small class="text-danger d-block">', '</small>') ?>
						<input type="text" class="form-control" placeholder="Kode Produk" name="kode"
							   value="<?= htmlspecialchars($list->kode_produk, ENT_QUOTES, 'UTF-8') ?>" required>
					</div>
                    <div class="form-group">
                        <label>Nama Produk <span class="text-danger">*</span></label>
                        <?= form_error('name', '<small class="text-danger d-block">', '</small>') ?>
                        <input type="text" class="form-control" name="name"
                               value="<?= htmlspecialchars($list->nama_produk, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Stok <span class="text-danger">*</span></label>
                        <?= form_error('stok', '<small class="text-danger d-block">', '</small>') ?>
                        <input type="number" class="form-control" name="stok"
                               value="<?= (int) $list->stok ?>" min="0" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Modal <span class="text-danger">*</span></label>
                        <?= form_error('beli', '<small class="text-danger d-block">', '</small>') ?>
                        <input type="text" class="form-control money" name="beli"
                               value="<?= number_format($list->hrg_modal) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual <span class="text-danger">*</span></label>
                        <?= form_error('jual', '<small class="text-danger d-block">', '</small>') ?>
                        <input type="text" class="form-control money" name="jual"
                               value="<?= number_format($list->hrg_jual) ?>" required>
                    </div>

                    <!-- KUK 024: Upload gambar dengan preview gambar lama -->
                    <div class="form-group">
                        <label>Gambar Produk</label>
                        <?php if (!empty($list->gambar) && file_exists('./uploads/produk/' . $list->gambar)): ?>
                            <div class="mb-2">
                                <p class="text-muted mb-1">Gambar saat ini:</p>
                                <img src="<?= base_url('uploads/produk/' . $list->gambar) ?>"
                                     style="max-height:150px;" class="img-thumbnail">
                            </div>
                        <?php endif; ?>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="gambar" name="gambar"
                                   accept="image/jpeg,image/png,image/gif">
                            <label class="custom-file-label" for="gambar">Pilih gambar baru (opsional)</label>
                        </div>
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                        <div class="mt-2">
                            <img id="preview" src="#" alt="Preview" style="display:none;max-height:150px;" class="img-thumbnail">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="<?= base_url('Admin/Produk') ?>" class="btn btn-secondary">Batal</a>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</section>
<script>
	document.getElementById("produk").className += " active";
</script>
<script>
    document.getElementById('gambar').addEventListener('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            var reader = new FileReader();
            reader.onload = function(ev) {
                var img = document.getElementById('preview');
                img.src = ev.target.result;
                img.style.display = 'block';
            };
            reader.readAsDataURL(file);
            e.target.nextElementSibling.textContent = file.name;
        }
    });
</script>
