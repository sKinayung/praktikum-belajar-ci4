<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class='bg-primary text-white rounded-3 p-5 mb-4'>
    <h1 class='display-5 fw-bold'>
        <i class='bi bi-mortarboard'></i> <?= esc($title) ?>
    </h1>
    <p class='fs-4'>Nama Mahasiswa: <?= esc($nama_mahasiswa) ?></p>
</div>

<?= $this->endSection() ?>