<!-- Stats Cards Partial -->
<?php $this->load->view('partials/stats_cards'); ?>

<!-- Welcome Card -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="card-title text-primary fw-bold">Selamat datang di Unique!</h5>
                <p class="card-text text-muted mb-0">
                    Platform akademik berbasis CodeIgniter 3. 
                    Gunakan menu di samping untuk mengelola data mahasiswa, mata kuliah, dan laporan.
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <a href="<?= site_url('mahasiswa/tambah') ?>" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
                </a>
            </div>
        </div>
    </div>
</div>

</div>
