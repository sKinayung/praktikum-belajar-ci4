<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class='bg-success text-white rounded-3 p-5 mb-4'>
    <h1 class='display-5 fw-bold'>
        <i class='bi bi-book'></i> <?= esc($title) ?>
    </h1>
    <p class='fs-5'>Daftar mata kuliah yang diambil semester ini:</p>
</div>

<div class='card'>
    <div class='card-body'>
        <h5 class='card-title'>Mata Kuliah</h5>
        <ul class='list-group list-group-flush'>
            <?php foreach ($mata_kuliah as $matkul): ?>
                <li class='list-group-item'><i class='bi bi-check-circle text-success me-2'></i><?= esc($matkul) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<?= $this->endSection() ?>