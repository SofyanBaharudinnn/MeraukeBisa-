<?php $this->extend('layout/template') ?>

<?php $this->section('content') ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm" data-aos="fade-up">
                <div class="card-header">
                    <h4 class="mb-0">Formulir Tambah Tempat Baru</h4>
                </div>
                <div class="card-body">
                    <form action="/place/store" method="post" enctype="multipart/form-data">
                        <?= csrf_field() // Penting untuk keamanan ?>

                        <div class="mb-3">
                            <label for="nama_tempat" class="form-label">Nama Tempat</label>
                            <input type="text" class="form-control" id="nama_tempat" name="nama_tempat" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori">
                                <option value="Alam">Alam</option>
                                <option value="Kuliner">Kuliner</option>
                                <option value="Budaya">Budaya</option>
                                <option value="Sejarah">Sejarah</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" class="form-control" id="alamat" name="alamat">
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Unggah Gambar</label>
                            <input class="form-control" type="file" id="gambar" name="gambar">
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <a href="/dashboard" class="btn btn-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Tempat</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->endSection() ?>