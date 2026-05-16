<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class='bg-secondary text-white rounded-3 p-5 mb-4'>
    <h1 class='display-5 fw-bold'>
        <i class='bi bi-person-circle'></i> <?= esc($title) ?>
    </h1>
    <p class='fs-5'>Informasi profil mahasiswa:</p>
</div>

<!-- ROW KONTEN -->
<div class="row">

    <!-- CARD INFORMASI DASAR -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-info-circle-fill me-2"></i>Informasi Dasar
                </h5>
            </div>
            <div class="card-body">
                <!-- Avatar -->
                <div class="text-center mb-3">
                    <img src="<?= avatar_url($nama_lengkap) ?>" alt="<?= inisial_nama($nama_lengkap) ?>" class="rounded-circle" style="width: 80px; height: 80px;">
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 fw-semibold text-muted">Nama Lengkap:</div>
                    <div class="col-sm-8">
                        <span><?= esc($nama_lengkap) ?> (<?= inisial_nama($nama_lengkap) ?>)</span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 fw-semibold text-muted">NPM:</div>
                    <div class="col-sm-8">
                        <span class="font-monospace"><?= esc($npm) ?></span>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-sm-4 fw-semibold text-muted">Angkatan:</div>
                    <div class="col-sm-8">
                        <span><?= esc($angkatan) ?></span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-4 fw-semibold text-muted">IPK:</div>
                    <div class="col-sm-8">
                        <?php
                        $ipk_value = (float) $ipk;
                        if ($ipk_value >= 3.5) {
                            $badge_class = 'bg-success';
                        } elseif ($ipk_value >= 3.0) {
                            $badge_class = 'bg-warning text-dark';
                        } else {
                            $badge_class = 'bg-danger';
                        }
                        ?>
                        <span class="badge <?= $badge_class ?> fs-6">
                            <?= esc($ipk) ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CARD INFORMASI DASAR -->

    <!-- CARD MATA KULIAH -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-book-fill me-2"></i>Mata Kuliah yang Diambil
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($matkul)): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($matkul as $mk): ?>
                            <li class="list-group-item d-flex align-items-center">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>
                                <?= esc($mk) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <div class="alert alert-warning mb-0" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Tidak ada mata kuliah yang ditemukan.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <!-- END CARD MATA KULIAH -->

</div>
<!-- END ROW KONTEN -->

<?= $this->endSection() ?>