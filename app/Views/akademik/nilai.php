<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class='bg-info text-white rounded-3 p-5 mb-4'>
    <h1 class='display-5 fw-bold'>
        <i class='bi bi-award'></i> <?= esc($title) ?>
    </h1>
</div>

<div class='card'>
    <div class='card-body'>
        <h5 class='card-title'>Informasi Nilai</h5>
        <p class='fs-5'><?= esc($pesan) ?></p>
        <div class='alert alert-primary'>
            <strong>NIM:</strong> <?= esc($nim) ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>