<?php
$pv = function ($field) use ($profil) {
    return set_value($field, ($profil && isset($profil->$field)) ? $profil->$field : '');
};
?>

<div class="row g-4">
  <!-- Info akun -->
  <div class="col-12 col-lg-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header bg-primary text-white">
        <i class="bi bi-person-circle me-1"></i> Informasi Akun
      </div>
      <div class="card-body">
        <dl class="row mb-0 small">
          <dt class="col-5">Username</dt>
          <dd class="col-7"><?= html_escape($this->session->userdata('username')) ?></dd>
          <dt class="col-5">Nama</dt>
          <dd class="col-7"><?= html_escape($this->session->userdata('nama')) ?></dd>
          <dt class="col-5">Email</dt>
          <dd class="col-7"><?= html_escape($this->session->userdata('email')) ?></dd>
          <dt class="col-5">No. HP</dt>
          <dd class="col-7 mb-0"><?= html_escape($this->session->userdata('no_hp')) ?></dd>
        </dl>
      </div>
    </div>
  </div>

  <!-- Form data mahasiswa -->
  <div class="col-12 col-lg-8">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-primary text-white">
        <i class="bi bi-person-lines-fill me-1"></i> Data Mahasiswa
      </div>
      <div class="card-body">
        <p class="text-muted small mb-3">Isi nama, NPM, program studi, dan semester lalu klik Simpan Data.</p>

        <?= form_open('profil', array('novalidate' => 'novalidate')) ?>
          <div class="row g-3">
            <div class="col-12">
              <label for="nama" class="form-label">Nama Mahasiswa <span class="text-danger">*</span></label>
              <input type="text" id="nama" name="nama"
                     class="form-control <?= form_error('nama') ? 'is-invalid' : '' ?>"
                     value="<?= $pv('nama') ?>"
                     placeholder="Contoh: Budi Santoso">
              <div class="invalid-feedback"><?= form_error('nama') ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label for="npm" class="form-label">NPM <span class="text-danger">*</span></label>
              <input type="text" id="npm" name="npm" inputmode="numeric"
                     class="form-control <?= form_error('npm') ? 'is-invalid' : '' ?>"
                     value="<?= $pv('npm') ?>"
                     placeholder="Contoh: 24111100034">
              <div class="invalid-feedback"><?= form_error('npm') ?></div>
            </div>

            <div class="col-12 col-md-6">
              <label for="semester" class="form-label">Semester <span class="text-danger">*</span></label>
              <select id="semester" name="semester"
                      class="form-select <?= form_error('semester') ? 'is-invalid' : '' ?>">
                <option value="">Pilih semester</option>
                <?php for ($i = 1; $i <= 14; $i++): ?>
                  <option value="<?= $i ?>" <?= set_select('semester', (string) $i, (string) $pv('semester') === (string) $i) ?>>
                    Semester <?= $i ?>
                  </option>
                <?php endfor; ?>
              </select>
              <div class="invalid-feedback"><?= form_error('semester') ?></div>
            </div>

            <div class="col-12">
              <label for="prodi" class="form-label">Program Studi <span class="text-danger">*</span></label>
              <select id="prodi" name="prodi"
                      class="form-select <?= form_error('prodi') ? 'is-invalid' : '' ?>">
                <option value="">Pilih program studi</option>
                <?php foreach ($prodi_list as $p): ?>
                  <option value="<?= html_escape($p) ?>" <?= set_select('prodi', $p, $pv('prodi') === $p) ?>>
                    <?= html_escape($p) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback"><?= form_error('prodi') ?></div>
            </div>
          </div>

          <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
              <i class="bi bi-save me-1"></i> Simpan Data
            </button>
            <a href="<?= site_url('dashboard') ?>" class="btn btn-outline-secondary">Kembali</a>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
