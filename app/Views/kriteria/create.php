<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row" data-aos="fade-in">
    <div class="col-12 col-xl-6">
        <div class="glass-card mb-4">
            <div class="p-4 border-bottom d-flex align-items-center gap-2" style="border-color: var(--border-color) !important;">
                <a href="<?= base_url('kriteria') ?>" class="btn btn-sm btn-outline-secondary rounded-circle me-2" style="width:32px; height:32px; padding:0; line-height:30px;"><i class="fas fa-arrow-left"></i></a>
                <h5 class="mb-0 fw-bold text-primary">Tambah Indikator Kriteria</h5>
            </div>
            
            <div class="p-4">

                <?php 
                    $sisaBobot = max(0, 1.0 - $totalBobot);
                ?>
                <div class="alert bg-primary bg-opacity-10 border-primary border-start border-4 mb-4 text-primary d-flex align-items-center">
                    <i class="fas fa-info-circle fs-4 me-3"></i>
                    <div>Sisa bobot kalkulasi yang bisa digunakan adalah: <strong><?= number_format($sisaBobot, 4) ?></strong></div>
                </div>

                <form action="<?= base_url('kriteria/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Kode Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="kode_kriteria" class="form-control form-control-glass <?= session('errors.kode_kriteria') ? 'is-invalid' : '' ?>" value="<?= old('kode_kriteria') ?>" placeholder="Misal: C1, C2" required>
                        <?php if(session('errors.kode_kriteria')): ?>
                            <div class="invalid-feedback"><?= session('errors.kode_kriteria') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kriteria" class="form-control form-control-glass <?= session('errors.nama_kriteria') ? 'is-invalid' : '' ?>" value="<?= old('nama_kriteria') ?>" placeholder="Misal: Indeks Prestasi" required>
                        <?php if(session('errors.nama_kriteria')): ?>
                            <div class="invalid-feedback"><?= session('errors.nama_kriteria') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Tipe Kriteria <span class="text-danger">*</span></label>
                            <select name="tipe" class="form-select form-control-glass <?= session('errors.tipe') ? 'is-invalid' : '' ?>" required>
                                <option value="benefit" <?= old('tipe') == 'benefit' ? 'selected' : '' ?>>Benefit (Semakin besar semakin baik)</option>
                                <option value="cost" <?= old('tipe') == 'cost' ? 'selected' : '' ?>>Cost (Semakin kecil semakin baik)</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Bobot Desimal <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" min="0.0001" max="1" name="bobot" class="form-control form-control-glass <?= session('errors.bobot') ? 'is-invalid' : '' ?>" value="<?= old('bobot', $sisaBobot) ?>" placeholder="0.2500" required>
                            <div class="form-text">Isi dengan proporsi desimal dari 0 hingga 1.</div>
                        </div>
                    </div>

                    <div class="text-end border-top pt-4 mt-2" style="border-color: var(--border-color) !important;">
                        <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm me-2 px-4">Batal</a>
                        <button type="submit" class="btn btn-gradient-primary px-4"><i class="fas fa-save me-2"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
