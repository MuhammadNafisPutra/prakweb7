<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="form-header">
    <h1><?= $title ?></h1>
</div>

<div class="form-card">

    <?php
    $action = isset($buku)
        ? base_url('buku/update/' . $buku['id'])
        : base_url('buku/simpan');
    echo form_open($action);
    ?>

        <div class="form-group">
            <label class="form-label" for="judul">Judul Buku</label>
            <input
                type="text"
                id="judul"
                name="judul"
                class="form-input <?= isset($errors['judul']) ? 'is-invalid' : '' ?>"
                value="<?= old('judul', $buku['judul'] ?? '') ?>"
                placeholder="Masukkan judul buku"
            >
            <?php if (isset($errors['judul'])): ?>
                <div class="invalid-feedback"><?= $errors['judul'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label class="form-label" for="penulis">Penulis</label>
            <input
                type="text"
                id="penulis"
                name="penulis"
                class="form-input <?= isset($errors['penulis']) ? 'is-invalid' : '' ?>"
                value="<?= old('penulis', $buku['penulis'] ?? '') ?>"
                placeholder="Nama penulis buku"
            >
            <?php if (isset($errors['penulis'])): ?>
                <div class="invalid-feedback"><?= $errors['penulis'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label class="form-label" for="penerbit">Penerbit</label>
            <input
                type="text"
                id="penerbit"
                name="penerbit"
                class="form-input <?= isset($errors['penerbit']) ? 'is-invalid' : '' ?>"
                value="<?= old('penerbit', $buku['penerbit'] ?? '') ?>"
                placeholder="Nama penerbit"
            >
            <?php if (isset($errors['penerbit'])): ?>
                <div class="invalid-feedback"><?= $errors['penerbit'] ?></div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label class="form-label" for="tahun_terbit">Tahun Terbit</label>
            <input
                type="number"
                id="tahun_terbit"
                name="tahun_terbit"
                class="form-input <?= isset($errors['tahun_terbit']) ? 'is-invalid' : '' ?>"
                value="<?= old('tahun_terbit', $buku['tahun_terbit'] ?? '') ?>"
                placeholder="Contoh: 2020"
            >
            
            <?php if (isset($errors['tahun_terbit'])): ?>
                <div class="invalid-feedback"><?= $errors['tahun_terbit'] ?></div>
            <?php endif; ?>
            <div class="invalid-feedback" id="tahun-error" style="display:none;"></div>
        </div>

        <div class="form-footer">
            <a href="<?= base_url('buku') ?>" class="btn btn-secondary">Batal</a>
            <button type="button" class="btn btn-primary" id="btn-submit" onclick="submitForm()">
                <?= isset($buku) ? 'Simpan Perubahan' : 'Tambah Buku' ?>
            </button>
        </div>

    <?= form_close() ?>
</div>

<script>
function submitForm() {
    const tahunInput = document.getElementById('tahun_terbit');
    const errEl      = document.getElementById('tahun-error');
    const val        = parseInt(tahunInput.value, 10);

    // Reset dulu
    errEl.style.display = 'none';
    tahunInput.classList.remove('is-invalid');

    if (tahunInput.value === '' || isNaN(val)) {
        errEl.textContent  = 'Tahun terbit wajib diisi.';
        errEl.style.display = 'block';
        tahunInput.classList.add('is-invalid');
        return;
    }

    if (val > 2024) {
        errEl.textContent  = 'Tahun terbit tidak boleh lebih dari 2024!';
        errEl.style.display = 'block';
        tahunInput.classList.add('is-invalid');
        return;
    }

    if (val <= 1800) {
        errEl.textContent  = 'Tahun terbit harus lebih besar dari 1800!';
        errEl.style.display = 'block';
        tahunInput.classList.add('is-invalid');
        return;
    }

    tahunInput.closest('form').submit();
}
</script>

<?= $this->endSection() ?>
