<?php $this->extend('layout/template') ?>

<?php $this->section('content') ?>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>


<div class="dashboard-container">
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
        <div>
            <h1 class="h3 mb-0">Dashboard Kontributor</h1>
            <p class="mb-0 text-muted">Selamat datang kembali, <?= esc(session()->get('user_nama')) ?>!</p>
        </div>
        <a href="/place/create" class="btn btn-primary btn-gradient shadow-sm">
            <i class="fas fa-plus-circle me-2"></i>
            Tambah Tempat Baru
        </a>
    </div>

    <div class="row">
        <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card shadow-sm h-100 border-start-primary">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-primary text-uppercase mb-1">Total Tempat</div>
                            <div class="h5 mb-0 fw-bold text-gray-800 stat-number" data-target="<?= count($places) ?>">35</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-map-marked-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6 mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card shadow-sm h-100 border-start-success">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Dilihat Bulan Ini</div>
                            <div class="h5 mb-0 fw-bold text-gray-800 stat-number" data-target="1245">20.000</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-eye fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4 col-md-12 mb-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card shadow-sm h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 fw-bold text-primary">Tempat per Kategori</h6>
                </div>
                <div class="card-body">
                    <canvas id="kategoriChart" style="max-height: 150px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm" data-aos="fade-up" data-aos-delay="400">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Tempat Anda</h5>
            <form action="" method="get" class="d-flex">
                <input type="text" class="form-control form-control-sm" name="keyword" placeholder="Cari nama tempat..." value="<?= esc($keyword ?? '') ?>">
                <button type="submit" class="btn btn-sm btn-primary ms-2">Cari</button>
            </form>
        </div>
        <div class="card-body">
            <?php if (!empty($places)) : ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col"></th>
                                <th scope="col">Gambar</th>
                                <th scope="col">Nama Tempat</th>
                                <th scope="col">Kategori</th>
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1; ?>
                            <?php foreach ($places as $place) : ?>
                                <tr>
                                    <th scope="row"><?= $i++ ?></th>
                                    <td><img src="/uploads/<?= esc($place['gambar']) ?>" alt="<?= esc($place['nama_tempat']) ?>" width="100" class="img-thumbnail"></td>
                                    <td><?= esc($place['nama_tempat']) ?></td>
                                    <td><span class="badge bg-secondary"><?= esc($place['kategori']) ?></span></td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm btn-outline-warning">Edit</a>
                                        <a href="/place/delete/<?= $place['id'] ?>" class="btn btn-sm btn-outline-danger btn-delete">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    <?= $pager->links('places', 'bootstrap_5_pagination') ?>
                </div>
            <?php else : ?>
                <div class="text-center p-5">
                    <h4 class="text-muted">Ups! Tempat yang Anda cari belum tersedia.</h4>
                    <p>Coba gunakan kata kunci lain atau periksa kembali pencarian Anda.</p>
                    <a href="/place/create" class="btn btn-primary mt-3">Telusuri Tempat Lainnya</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
    body { background-color: #f8f9fa; }
    .text-xs { font-size: 0.7rem; }
    .text-gray-300 { color: #dddfeb !important; }
    .text-gray-800 { color: #5a5c69 !important; }
    .border-start-primary { border-left: 0.25rem solid #4e73df !important; }
    .border-start-success { border-left: 0.25rem solid #1cc88a !important; }
    .card { border: none; }
    .btn-gradient {
        background-image: linear-gradient(to right, #4e73df, #1cc88a);
        background-size: 200% auto;
        border: none;
        transition: 0.5s;
    }
    .btn-gradient:hover { background-position: right center; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ... (kode JavaScript untuk animasi angka berhitung) ...
        
        // ... (kode JavaScript untuk konfirmasi hapus SweetAlert2) ...
    });

    // Inisialisasi Grafik Chart.js
    const ctx = document.getElementById('kategoriChart').getContext('2d');
    // ... (kode JavaScript untuk inisialisasi Chart.js) ...
</script>

<?php $this->endSection() ?>