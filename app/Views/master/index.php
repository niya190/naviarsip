<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Master</h1>
    <p class="mb-0">Kelola referensi Kategori dan Lokasi Arsip</p>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold"><i class="fas fa-tags me-1"></i> Kategori Surat</h6>
                <button class="btn btn-sm btn-light text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalKategori">+ Tambah</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light"><tr><th>No</th><th>Nama Kategori</th><th>Label</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach($kategori as $i => $k): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td><?= $k['nama_kategori'] ?></td>
                                <td><span class="badge bg-<?= $k['kode_warna'] ?>"><?= $k['kode_warna'] ?></span></td>
                                <td class="text-center">
                                    <a href="<?= base_url('master/delete/kategori/'.$k['id']) ?>" class="btn btn-danger btn-sm rounded-circle" onclick="return confirm('Hapus?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-success text-white d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold"><i class="fas fa-archive me-1"></i> Lokasi Penyimpanan</h6>
                <button class="btn btn-sm btn-light text-success fw-bold" data-bs-toggle="modal" data-bs-target="#modalLokasi">+ Tambah</button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light"><tr><th>No</th><th>Nama Lokasi</th><th>Keterangan</th><th>Aksi</th></tr></thead>
                        <tbody>
                            <?php foreach($lokasi as $i => $l): ?>
                            <tr>
                                <td><?= $i+1 ?></td>
                                <td><?= $l['nama_lokasi'] ?></td>
                                <td><small class="text-muted"><?= $l['keterangan'] ?></small></td>
                                <td class="text-center">
                                    <a href="<?= base_url('master/delete/lokasi/'.$l['id']) ?>" class="btn btn-danger btn-sm rounded-circle" onclick="return confirm('Hapus?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('master/store/kategori') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header"><h5 class="modal-title">Tambah Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Kategori</label><input type="text" name="nama_kategori" class="form-control" required placeholder="Cth: Surat Rahasia"></div>
                <div class="mb-3"><label class="form-label">Warna Label</label>
                    <select name="kode_warna" class="form-select">
                        <option value="primary">Biru (Primary)</option>
                        <option value="success">Hijau (Success)</option>
                        <option value="danger">Merah (Danger)</option>
                        <option value="warning">Kuning (Warning)</option>
                        <option value="info">Cyan (Info)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalLokasi" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('master/store/lokasi') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header"><h5 class="modal-title">Tambah Lokasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Rak/Lemari</label><input type="text" name="nama_lokasi" class="form-control" required placeholder="Cth: Lemari C - Rak 2"></div>
                <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"></textarea></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-success">Simpan</button></div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>