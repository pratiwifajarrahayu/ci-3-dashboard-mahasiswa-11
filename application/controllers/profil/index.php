<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-person-circle me-2"></i>Profil Mahasiswa</h5>
            </div>
            <div class="card-body p-4">

                <?= form_open('profil/update') ?>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">NIM</label>
                        <input type="text" class="form-control" value="<?= $this->session->userdata('nim') ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" class="form-control" value="<?= $this->session->userdata('username') ?>" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" 
                           value="<?= $this->session->userdata('nama') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jurusan</label>
                    <select name="jurusan" class="form-select">
                        <?php
                        $jurusan = ['Informatika', 'Sistem Informasi', 'Teknik Komputer', 'Teknik Elektro'];
                        $selected = $this->session->userdata('jurusan');
                        foreach ($jurusan as $j) {
                            echo '<option value="'.$j.'" '.($selected==$j?'selected':'').'>'.$j.'</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control" 
                           value="<?= $this->session->userdata('email') ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" 
                           value="<?= $this->session->userdata('no_hp') ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>