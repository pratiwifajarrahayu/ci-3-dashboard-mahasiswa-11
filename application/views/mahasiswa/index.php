<!-- Header Aksi -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <div>
        <p class="text-muted mb-0 small">Kelola data mahasiswa aktif, cuti, dan lulus.</p>
    </div>
    <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
    </a>
</div>

<!-- Tabel Mahasiswa -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th scope="col" class="ps-3">#</th>
                        <th scope="col">NIM</th>
                        <th scope="col">Nama</th>
                        <th scope="col">Jurusan</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($mahasiswa)): ?>
                        <?php $no = 1; foreach ($mahasiswa as $m): ?>
                            <tr>
                                <td class="ps-3"><?= $no++ ?></td>
                                <td><code><?= htmlspecialchars($m['nim']) ?></code></td>
                                <td class="fw-medium"><?= htmlspecialchars($m['nama']) ?></td>
                                <td><?= htmlspecialchars($m['jurusan']) ?></td>
                                <td>
                                    <?php
                                    $badgeClass = 'bg-secondary';
                                    if ($m['status'] === 'Aktif') $badgeClass = 'bg-success';
                                    elseif ($m['status'] === 'Cuti') $badgeClass = 'bg-warning text-dark';
                                    elseif ($m['status'] === 'Lulus') $badgeClass = 'bg-info text-dark';
                                    ?>
                                    <span class="badge <?= $badgeClass ?>"><?= $m['status'] ?></span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="<?= site_url('mahasiswa/edit/' . $m['id']) ?>" 
                                       class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= site_url('mahasiswa/hapus/' . $m['id']) ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Yakin ingin menghapus data ini?')" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada data mahasiswa.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
