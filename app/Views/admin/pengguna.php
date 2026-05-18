<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class='d-flex justify-content-between align-items-center mb-4'>
    <div>
        <h2><i class='bi bi-people'></i> Manajemen Pengguna</h2>
        <p class='text-muted mb-0'>Kelola akun, status aktif, dan role pengguna di sistem.</p>
    </div>
    <a href='<?= base_url('admin') ?>' class='btn btn-outline-secondary'>
        <i class='bi bi-arrow-left'></i> Kembali ke Dashboard
    </a>
</div>
<div class='card'>
    <div class='card-body p-0'>
        <div class='table-responsive'>
            <table class='table table-hover mb-0'>
                <thead class='table-light'>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aktif</th>
                        <th>Login Terakhir</th>
                        <th>Bergabung</th>
                        <th class='text-end'>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan='9' class='text-center py-4 text-muted'>Tidak ada pengguna.</td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($users as $index => $user): ?>
                        <?php $isSelf = $currentUserId === $user['id']; ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= esc($user['username']) ?></td>
                            <td><?= esc($user['nama_lengkap']) ?></td>
                            <td><?= esc($user['email']) ?></td>
                            <td>
                                <?php if ($isSelf): ?>
                                    <span class='badge bg-secondary'><?= esc($user['role']) ?></span>
                                <?php else: ?>
                                    <form action='<?= base_url("admin/pengguna/ubah-role/{$user['id']}") ?>' method='post' class='d-flex gap-2 mb-0'>
                                        <?= csrf_field() ?>
                                        <select name='role' class='form-select form-select-sm'>
                                            <?php foreach ($roles as $role): ?>
                                                <option value='<?= esc($role) ?>' <?= $role === $user['role'] ? 'selected' : '' ?>>
                                                    <?= ucfirst(esc($role)) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type='submit' class='btn btn-sm btn-primary'>Simpan</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class='badge bg-<?= $user['aktif'] ? 'success' : 'secondary' ?>'>
                                    <?= $user['aktif'] ? 'Aktif' : 'Nonaktif' ?>
                                </span>
                            </td>
                            <td>
                                <?= $user['last_login'] ? format_tanggal($user['last_login']) : '-' ?>
                            </td>
                            <td><?= $user['created_at'] ? format_tanggal($user['created_at']) : '-' ?></td>
                            <td class='text-end'>
                                <form action='<?= base_url("admin/pengguna/aktifkan/{$user['id']}") ?>' method='post' class='d-inline'>
                                    <?= csrf_field() ?>
                                    <button type='submit' class='btn btn-sm <?= $user['aktif'] ? 'btn-warning' : 'btn-success' ?>' <?= $isSelf ? 'disabled' : '' ?>>
                                        <?= $user['aktif'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>