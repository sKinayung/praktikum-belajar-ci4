<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class='d-flex justify-content-between align-items-center mb-4'>
    <div>
        <h2><i class='bi bi-bar-chart-line'></i> Statistik Buku</h2>
        <p class='text-muted mb-0'>Ringkasan stok dan distribusi buku per kategori.</p>
    </div>
    <a href='<?= base_url('buku') ?>' class='btn btn-outline-secondary'>
        <i class='bi bi-arrow-left'></i> Kembali ke Daftar Buku
    </a>
</div>

<div class='row g-3 mb-4'>
    <div class='col-md-4'>
        <div class='card shadow-sm border-0'>
            <div class='card-body'>
                <h6 class='text-uppercase text-muted'>Total Buku</h6>
                <h2 class='display-6'><?= number_format($statistik['total']) ?></h2>
                <p class='mb-0 text-muted'>Jumlah semua judul buku yang tercatat.</p>
            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card shadow-sm border-0'>
            <div class='card-body'>
                <h6 class='text-uppercase text-muted'>Total Stok</h6>
                <h2 class='display-6'><?= number_format($statistik['total_stok']) ?></h2>
                <p class='mb-0 text-muted'>Total jumlah salinan buku di semua kategori.</p>
            </div>
        </div>
    </div>
    <div class='col-md-4'>
        <div class='card shadow-sm border-0'>
            <div class='card-body'>
                <h6 class='text-uppercase text-muted'>Rata-rata Stok</h6>
                <h2 class='display-6'><?= number_format($statistik['avg_stok'], 2) ?></h2>
                <p class='mb-0 text-muted'>Rata-rata stok per buku.</p>
            </div>
        </div>
    </div>
</div>

<div class='row gy-4'>
    <div class='col-lg-6'>
        <div class='card shadow-sm border-0'>
            <div class='card-header bg-primary text-white'>
                <h5 class='mb-0'>Distribusi Buku per Kategori</h5>
            </div>
            <div class='table-responsive'>
                <table class='table table-bordered table-hover mb-0'>
                    <thead class='table-light'>
                        <tr>
                            <th>Nama Kategori</th>
                            <th class='text-center'>Jumlah Buku</th>
                            <th class='text-center'>Jumlah Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($statistik['per_kategori'])): ?>
                            <tr>
                                <td colspan='3' class='text-center text-muted'>Belum ada data kategori.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($statistik['per_kategori'] as $kategori): ?>
                                <tr>
                                    <td><?= esc($kategori['nama'] ?: 'Tidak Diketahui') ?></td>
                                    <td class='text-center'><?= number_format($kategori['jumlah_buku']) ?></td>
                                    <td class='text-center'><?= number_format($kategori['jumlah_stok']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class='col-lg-6'>
        <div class='card shadow-sm border-0'>
            <div class='card-header bg-success text-white'>
                <h5 class='mb-0'>5 Buku dengan Stok Terbanyak</h5>
            </div>
            <div class='table-responsive'>
                <table class='table table-bordered table-hover mb-0'>
                    <thead class='table-light'>
                        <tr>
                            <th width='50'>No.</th>
                            <th>Judul</th>
                            <th class='text-center'>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topBuku)): ?>
                            <tr>
                                <td colspan='3' class='text-center text-muted'>Data buku belum tersedia.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($topBuku as $i => $b): ?>
                                <tr>
                                    <td class='text-center'><?= $i + 1 ?></td>
                                    <td>
                                        <strong><?= esc($b['judul']) ?></strong><br>
                                        <small class='text-muted'><?= esc($b['nama_kategori'] ?? '-') ?></small>
                                    </td>
                                    <td class='text-center'>
                                        <span class='badge bg-<?= $b['stok'] > 5 ? 'success' : ($b['stok'] > 0 ? 'warning' : 'danger') ?>'>
                                            <?= $b['stok'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class='row mt-4'>
    <div class='col-12'>
        <div class='card shadow-sm border-0'>
            <div class='card-header bg-danger text-white'>
                <h5 class='mb-0'>Buku yang Perlu Restock (Stok 0)</h5>
            </div>
            <div class='table-responsive'>
                <table class='table table-bordered table-hover mb-0'>
                    <thead class='table-light'>
                        <tr>
                            <th width='50'>No.</th>
                            <th>Judul</th>
                            <th width='150'>Kategori</th>
                            <th width='100' class='text-center'>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($habisStok)): ?>
                            <tr>
                                <td colspan='4' class='text-center text-success'>Semua buku memiliki stok di atas 0.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($habisStok as $i => $b): ?>
                                <tr>
                                    <td class='text-center'><?= $i + 1 ?></td>
                                    <td><strong><?= esc($b['judul']) ?></strong></td>
                                    <td><?= esc($b['nama_kategori'] ?? '-') ?></td>
                                    <td class='text-center'>
                                        <span class='badge bg-danger'>0</span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>