<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class='bg-success text-white rounded-3 p-5 mb-4'>
    <h1 class='display-5 fw-bold'>
        <i class='bi bi-images'></i> <?= esc($title) ?>
    </h1>
    <p class='lead'><?= esc($deskripsi) ?></p>
</div>

<div class='mb-4'>
    <h5>Filter Kategori:</h5>
    <?php foreach ($kategori as $kat): ?>
        <a href='<?= site_url('galeri') ?>?kategori=<?= urlencode($kat) ?>' class='badge me-2 <?= ($current_kategori === $kat) ? 'bg-primary' : 'bg-secondary' ?> text-decoration-none'>
            <?= esc($kat) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class='row'>
    <?php foreach ($galeri as $foto): ?>
        <div class='col-md-4 mb-4'>
            <div class='card'>
                <img src='<?= esc($foto['src']) ?>' class='card-img-top img-fluid' alt='<?= esc($foto['alt']) ?>'>
                <div class='card-body'>
                    <p class='card-text'><?= esc($foto['alt']) ?> - Kategori: <?= esc($foto['kategori']) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>