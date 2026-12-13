<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <p class="text-muted mb-0">Daftar seluruh mahasiswa terdaftar.</p>
  </div>
  <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-primary btn-sm">
    <i class="bi bi-plus-lg me-1"></i>Tambah mahasiswa
  </a>
</div>

<div class="card border-0 shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>NIM</th>
          <th>Nama</th>
          <th class="d-none d-md-table-cell">Jurusan</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($mahasiswa)): ?>
          <tr>
            <td colspan="5" class="text-center text-muted py-4">Belum ada data mahasiswa.</td>
          </tr>
        <?php endif; ?>
        <?php foreach ($mahasiswa as $row): ?>
          <tr>
            <td><?= html_escape($row['nim']) ?></td>
            <td><?= html_escape($row['nama']) ?></td>
            <td class="d-none d-md-table-cell"><?= html_escape($row['jurusan']) ?></td>
            <td>
              <?php
                $badge = 'secondary';
                if ($row['status'] === 'Aktif') $badge = 'success';
                elseif ($row['status'] === 'Cuti') $badge = 'warning';
                elseif ($row['status'] === 'Lulus') $badge = 'primary';
              ?>
              <span class="badge bg-<?= $badge ?>"><?= html_escape($row['status']) ?></span>
            </td>
            <td class="text-end text-nowrap">
              <a href="<?= site_url('mahasiswa/edit/'.$row['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                <i class="bi bi-pencil"></i>
              </a>
              <a href="<?= site_url('mahasiswa/hapus/'.$row['id']) ?>" class="btn btn-sm btn-outline-danger"
                 onclick="return confirm('Hapus data <?= html_escape($row['nama']) ?>?')" title="Hapus">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
