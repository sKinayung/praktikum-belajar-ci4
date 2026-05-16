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
            <div class='card h-100'>
                <img src='<?= esc($foto['url_gambar']) ?>' class='card-img-top img-fluid' alt='<?= esc($foto['judul']) ?>'>
                <div class='card-body'>
                    <h5 class='card-title'><?= esc($foto['judul']) ?></h5>
                    <p class='card-text'><?= esc(truncate_text($foto['deskripsi'], 90)) ?></p>
                    <span class='badge bg-info'><?= esc($foto['kategori']) ?></span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?= $this->endSection() ?>