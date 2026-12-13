<div class="row g-3 mb-4">
  <div class="col-12 col-md-6 col-xl-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">Nama</div>
            <div class="fw-semibold"><?= html_escape($nama) ?></div>
          </div>
          <i class="bi bi-person-circle fs-3 text-primary"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6 col-xl-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">NIM / NPM</div>
            <div class="fw-semibold"><?= html_escape($nim) ?></div>
          </div>
          <i class="bi bi-card-heading fs-3 text-primary"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6 col-xl-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">Program Studi</div>
            <div class="fw-semibold"><?= html_escape($jurusan) ?></div>
          </div>
          <i class="bi bi-mortarboard fs-3 text-primary"></i>
        </div>
      </div>
    </div>
  </div>
  <div class="col-12 col-md-6 col-xl-3">
    <div class="card border-0 shadow-sm">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small">Email</div>
            <div class="fw-semibold text-truncate" style="max-width:140px;"><?= html_escape($email) ?></div>
          </div>
          <i class="bi bi-envelope fs-3 text-primary"></i>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card border-0 shadow-sm">
  <div class="card-body">
    <h5 class="mb-2">Selamat datang, <?= html_escape($nama) ?>!</h5>
    <p class="text-muted mb-3">Anda berhasil login ke sistem Unique.</p>
    <a href="<?= site_url('profil') ?>" class="btn btn-primary btn-sm">
      <i class="bi bi-person-lines-fill me-1"></i> Lengkapi Profil / Data Mahasiswa
    </a>
    <a href="<?= site_url('mahasiswa') ?>" class="btn btn-outline-primary btn-sm">
      <i class="bi bi-people me-1"></i> Data Mahasiswa
    </a>
  </div>
</div>
