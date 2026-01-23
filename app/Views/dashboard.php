<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white shadow-sm border-0" style="background: linear-gradient(135deg, #1e3a8a 0%, #0f766e 100%);">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-1">Selamat Datang, <?= session()->get('user_nama') ?>!</h2>
                    <p class="mb-0 opacity-75">Di Sistem Informasi Manajemen Arsip Distrik Navigasi</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Arsip</h6>
                            <h3 class="fw-bold mb-0 text-primary"><?= $total_arsip ?></h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                            <i class="fas fa-archive fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Nota Dinas</h6>
                            <h3 class="fw-bold mb-0 text-success"><?= $total_nota ?></h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                            <i class="fas fa-file-alt fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Perlengkapan</h6>
                            <h3 class="fw-bold mb-0 text-warning"><?= $total_alat ?></h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                            <i class="fas fa-tools fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Pengguna</h6>
                            <h3 class="fw-bold mb-0 text-info"><?= $total_user ?></h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded-circle text-info">
                            <i class="fas fa-users fa-lg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Grafik Arsip (Coming Soon)</h6>
                </div>
                <div class="card-body text-center py-5 text-muted">
                    <i class="fas fa-chart-area fa-3x mb-3 opacity-25"></i>
                    <p>Area ini nanti diisi grafik Chart.js</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0 fw-bold">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('arsip/create') ?>" class="btn btn-outline-primary text-start">
                            <i class="fas fa-plus me-2"></i> Upload Arsip Baru
                        </a>
                        <a href="<?= base_url('nota-dinas/create') ?>" class="btn btn-outline-success text-start">
                            <i class="fas fa-pen me-2"></i> Buat Nota Dinas
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>