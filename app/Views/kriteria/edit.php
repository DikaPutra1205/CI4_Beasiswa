<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row" data-aos="fade-in">
    <div class="col-12 col-xl-6">
        <div class="glass-card mb-4">
            <div class="p-4 border-bottom d-flex align-items-center gap-2" style="border-color: var(--border-color) !important;">
                <a href="<?= base_url('kriteria') ?>" class="btn btn-sm btn-outline-secondary rounded-circle me-2" style="width:32px; height:32px; padding:0; line-height:30px;"><i class="fas fa-arrow-left"></i></a>
                <h5 class="mb-0 fw-bold text-primary">Edit Kriteria</h5>
            </div>
            
            <div class="p-4">
                <?php 
                    $bobotDiluarIni = $totalBobot - $kriteria['bobot'];
                    $sisaMax = max(0, 1.0 - $bobotDiluarIni);
                ?>
                <div class="alert bg-info bg-opacity-10 border-info border-start border-4 mb-4 text-info d-flex align-items-center">
                    <i class="fas fa-info-circle fs-4 me-3"></i>
                    <div>Bobot maksimal yang boleh diinput untuk kriteria ini adalah: <strong><?= number_format($sisaMax, 4) ?></strong></div>
                </div>

                <form action="<?= base_url('kriteria/update/' . $kriteria['id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Kode Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="kode_kriteria" class="form-control form-control-glass <?= session('errors.kode_kriteria') ? 'is-invalid' : '' ?>" value="<?= old('kode_kriteria', $kriteria['kode_kriteria']) ?>" required>
                        <?php if(session('errors.kode_kriteria')): ?>
                            <div class="invalid-feedback"><?= session('errors.kode_kriteria') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted small">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kriteria" class="form-control form-control-glass <?= session('errors.nama_kriteria') ? 'is-invalid' : '' ?>" value="<?= old('nama_kriteria', $kriteria['nama_kriteria']) ?>" required>
                        <?php if(session('errors.nama_kriteria')): ?>
                            <div class="invalid-feedback"><?= session('errors.nama_kriteria') ?></div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Tipe Kriteria <span class="text-danger">*</span></label>
                            <?php $tipe = old('tipe', $kriteria['tipe']); ?>
                            <select name="tipe" class="form-select form-control-glass <?= session('errors.tipe') ? 'is-invalid' : '' ?>" required>
                                <option value="benefit" <?= $tipe == 'benefit' ? 'selected' : '' ?>>Benefit</option>
                                <option value="cost" <?= $tipe == 'cost' ? 'selected' : '' ?>>Cost</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-muted small">Bobot Desimal <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" min="0.0001" max="1" name="bobot" class="form-control form-control-glass <?= session('errors.bobot') ? 'is-invalid' : '' ?>" value="<?= old('bobot', $kriteria['bobot']) ?>" required>
                        </div>
                    </div>

                    <div class="text-end border-top pt-4 mt-2" style="border-color: var(--border-color) !important;">
                        <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm me-2 px-4">Batal</a>
                        <button type="submit" class="btn btn-gradient-primary px-4"><i class="fas fa-save me-2"></i> Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
