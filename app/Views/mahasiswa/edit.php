<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row" data-aos="fade-in">
    <div class="col-12 col-xl-8">
        <div class="glass-card mb-4">
            <div class="p-4 border-bottom d-flex align-items-center gap-2" style="border-color: var(--border-color) !important;">
                <a href="<?= base_url('mahasiswa') ?>" class="btn btn-sm btn-outline-secondary rounded-circle me-2" style="width:32px; height:32px; padding:0; line-height:30px;"><i class="fas fa-arrow-left"></i></a>
                <h5 class="mb-0 fw-bold text-primary">Edit Mahasiswa</h5>
            </div>
            
            <div class="p-4">
                <form action="<?= base_url('mahasiswa/update/' . $mahasiswa['id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-muted small">NIM <span class="text-danger">*</span></label>
                            <input type="text" name="nim" class="form-control form-control-glass <?= session('errors.nim') ? 'is-invalid' : '' ?>" value="<?= old('nim', $mahasiswa['nim']) ?>" required>
                            <?php if(session('errors.nim')): ?>
                                <div class="invalid-feedback"><?= session('errors.nim') ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-muted small">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control form-control-glass <?= session('errors.nama') ? 'is-invalid' : '' ?>" value="<?= old('nama', $mahasiswa['nama']) ?>" required>
                            <?php if(session('errors.nama')): ?>
                                <div class="invalid-feedback"><?= session('errors.nama') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="alert alert-warning border-0 rounded-3 shadow-sm d-flex align-items-center mb-4">
                        <i class="fas fa-info-circle fs-4 me-3"></i>
                        <div>Merubah profil mahasiswa akan mereset tabel Hasil Perhitungan SAW. Anda harus mengkalkulasi ulang hasil dari menu "Hasil SAW".</div>
                    </div>

                    <h6 class="fw-bold mb-3 mt-4 text-primary"><i class="fas fa-clipboard-list me-2"></i> Data Penilaian Awal</h6>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">IPK <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 border-secondary"><i class="fas fa-star text-warning"></i></span>
                                <input type="number" step="0.01" min="0" max="4" name="ipk" class="form-control form-control-glass border-start-0 <?= session('errors.ipk') ? 'is-invalid' : '' ?>" value="<?= old('ipk', $mahasiswa['ipk']) ?>" required>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Penghasilan Orang Tua <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 border-secondary">Rp</span>
                                <input type="number" name="penghasilan_orangtua" class="form-control form-control-glass border-start-0 <?= session('errors.penghasilan_orangtua') ? 'is-invalid' : '' ?>" value="<?= old('penghasilan_orangtua', $mahasiswa['penghasilan_orangtua']) ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Jumlah Tanggungan <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="jumlah_tanggungan" class="form-control form-control-glass border-end-0 <?= session('errors.jumlah_tanggungan') ? 'is-invalid' : '' ?>" value="<?= old('jumlah_tanggungan', $mahasiswa['jumlah_tanggungan']) ?>" required>
                                <span class="input-group-text bg-transparent border-start-0 border-secondary">Orang</span>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Tingkat Prestasi <span class="text-danger">*</span></label>
                            <?php $prestasi = old('prestasi', $mahasiswa['prestasi']); ?>
                            <select name="prestasi" class="form-select form-control-glass <?= session('errors.prestasi') ? 'is-invalid' : '' ?>" required>
                                <option value="1" <?= $prestasi == '1' ? 'selected' : '' ?>>1 - Tidak Ada</option>
                                <option value="2" <?= $prestasi == '2' ? 'selected' : '' ?>>2 - Tingkat Kabupaten/Kota</option>
                                <option value="3" <?= $prestasi == '3' ? 'selected' : '' ?>>3 - Tingkat Provinsi</option>
                                <option value="4" <?= $prestasi == '4' ? 'selected' : '' ?>>4 - Tingkat Nasional</option>
                                <option value="5" <?= $prestasi == '5' ? 'selected' : '' ?>>5 - Tingkat Internasional</option>
                            </select>
                        </div>
                    </div>

                    <div class="text-end border-top pt-4 mt-4" style="border-color: var(--border-color) !important;">
                        <a href="<?= base_url('mahasiswa') ?>" class="btn btn-light shadow-sm me-2 px-4">Batal</a>
                        <button type="submit" class="btn btn-gradient-primary px-4"><i class="fas fa-save me-2"></i> Perbarui Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
