<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<?php
$isEdit = !is_null($kategori);
$errors = session()->getFlashdata('errors') ?? [];
?>
<div class='row justify-content-center'>
    <div class='col-md-8'>
        <div class='card shadow-sm'>
            <div class='card-header bg-primary text-white'>
                <h4 class='mb-0'><?= esc($title) ?></h4>
            </div>
            <div class='card-body p-4'>
                <?php if (!empty($errors)): ?>
                    <div class='alert alert-danger'>
                        <h6 class='alert-heading'>
                            <i class='bi bi-exclamation-triangle-fill'></i>
                            Terdapat <?= count($errors) ?> kesalahan:
                        </h6>
                        <ul class='mb-0 ps-3'>
                            <?php foreach ($errors as $msg): ?>
                                <li><?= esc($msg) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action='<?= base_url($isEdit ? 'kategori/update/' . $kategori['id'] : 'kategori/simpan') ?>' method='post' novalidate>
                    <?= csrf_field() ?>

                    <div class='mb-3'>
                        <label class='form-label fw-bold'>Nama Kategori <span class='text-danger'>*</span></label>
                        <input type='text' name='nama'
                            class='form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>'
                            value='<?= esc(old('nama', $kategori['nama'] ?? '')) ?>'
                            required>
                        <?php if (isset($errors['nama'])): ?>
                            <div class='invalid-feedback'><?= esc($errors['nama']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class='mb-3'>
                        <label class='form-label fw-bold'>Deskripsi</label>
                        <textarea name='deskripsi' rows='4'
                            class='form-control <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>'
                            placeholder='Deskripsi singkat kategori'><?= esc(old('deskripsi', $kategori['deskripsi'] ?? '')) ?></textarea>
                        <?php if (isset($errors['deskripsi'])): ?>
                            <div class='invalid-feedback'><?= esc($errors['deskripsi']) ?></div>
                        <?php endif; ?>
                    </div>

                    <div class='d-flex flex-wrap gap-2'>
                        <button type='submit' class='btn btn-primary'>
                            <i class='bi bi-save'></i>
                            <?= $isEdit ? 'Perbarui Kategori' : 'Simpan Kategori' ?>
                        </button>
                        <a href='<?= base_url('kategori') ?>' class='btn btn-secondary'>
                            <i class='bi bi-x-circle'></i> Batal
                        </a>
                        <?php if ($isEdit): ?>
                            <a href='<?= base_url('kategori/hapus/' . $kategori['id']) ?>' class='btn btn-danger ms-auto'
                                onclick="return confirm('Yakin ingin menghapus kategori <?= esc($kategori['nama'], 'js') ?>?')">
                                <i class='bi bi-trash'></i> Hapus Kategori
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>