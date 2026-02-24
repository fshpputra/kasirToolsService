<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1>Tambah Produk</h1></div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="<?= base_url('Admin/Dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('Admin/Produk') ?>">Produk</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <!-- KUK 024: enctype multipart + CSRF via form_open -->
                <?= form_open_multipart('Admin/Produk/add') ?>
					<div class="form-group">
						<label>Kode Produk <span class="text-danger">*</span></label>
						<?= form_error('name', '<small class="text-danger d-block">', '</small>') ?>
						<input type="text" class="form-control" placeholder="Kode Produk" name="kode"
							   value="<?= set_value('kode') ?>" required>
					</div>
                    <div class="form-group">
                        <label>Nama Produk <span class="text-danger">*</span></label>
                        <?= form_error('name', '<small class="text-danger d-block">', '</small>') ?>
                        <input type="text" class="form-control" placeholder="Nama Produk" name="name"
                               value="<?= set_value('name') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Stok <span class="text-danger">*</span></label>
                        <?= form_error('stok', '<small class="text-danger d-block">', '</small>') ?>
                        <input type="number" class="form-control" placeholder="Stok" name="stok"
                               value="<?= set_value('stok') ?>" min="0" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Modal <span class="text-danger">*</span></label>
                        <?= form_error('beli', '<small class="text-danger d-block">', '</small>') ?>
                        <input type="text" class="form-control money" placeholder="Harga Modal" name="beli"
                               value="<?= set_value('beli') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Harga Jual <span class="text-danger">*</span></label>
                        <?= form_error('jual', '<small class="text-danger d-block">', '</small>') ?>
                        <input type="text" class="form-control money" placeholder="Harga Jual" name="jual"
                               value="<?= set_value('jual') ?>" required>
                    </div>

                    <!-- KUK 024: Upload File Multimedia -->
                    <div class="form-group">
                        <label>Gambar Produk</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="gambar" name="gambar"
                                   accept="image/jpeg,image/png,image/gif">
                            <label class="custom-file-label" for="gambar">Pilih gambar (JPG/PNG, maks 2MB)</label>
                        </div>
                        <small class="text-muted">Format: JPG, JPEG, PNG, GIF. Maksimal 2MB.</small>
                        <!-- KUK 024: Preview gambar sebelum upload -->
                        <div class="mt-2">
                            <img id="preview" src="#" alt="Preview" style="display:none;max-height:150px;" class="img-thumbnail">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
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
    // Preview gambar sebelum upload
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
