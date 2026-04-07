<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center" data-aos="fade-in">
    <div class="col-12 col-lg-8">
        <div class="glass-card mb-4 overflow-hidden">
            <div class="p-4 border-bottom d-flex align-items-center gap-3" style="border-color: var(--border-color) !important; background: rgba(99, 102, 241, 0.05);">
                <a href="<?= base_url('hasil') ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width:36px; height:36px; padding:0; line-height:34px;"><i class="fas fa-arrow-left"></i></a>
                <div>
                    <h5 class="mb-0 fw-bold text-primary">Detail Perhitungan (Trace SAW)</h5>
                </div>
            </div>
            
            <div class="p-4">
                <div class="d-flex align-items-center justify-content-between mb-4 p-4 rounded" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white; box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center; color:white; font-size:1.8rem; border: 2px solid rgba(255,255,255,0.5);">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold text-white"><?= esc($detail['nama']) ?></h4>
                            <p class="mb-0 fw-light text-white-50 fs-6">NIM: <?= esc($detail['nim']) ?></p>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="small fw-semibold text-white-50 text-uppercase mb-1">Hasil & Rank</div>
                        <div class="fs-2 fw-bolder lh-1 mb-1"><?= number_format($detail['nilai_preferensi'], 4) ?></div>
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1 mt-1 fs-6 rounded-pill">Rank #<?= $detail['ranking'] ?></span>
                    </div>
                </div>

                <h6 class="fw-bold mb-3 text-dark border-bottom pb-2" style="border-color: var(--border-color) !important;">Breakdown Nilai Per Kriteria</h6>
                <div class="table-responsive">
                    <table class="table table-hover table-bordered table-glass">
                        <thead class="bg-light bg-opacity-50 text-center align-middle">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kriteria</th>
                                <th>Sifat</th>
                                <th>Bobot (W)</th>
                                <th>Nilai Awal (X)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($detail['penilaian'] as $p): ?>
                                <tr>
                                    <td class="text-center font-monospace fw-bold text-secondary"><?= esc($p['kode_kriteria']) ?></td>
                                    <td><?= esc($p['nama_kriteria']) ?></td>
                                    <td class="text-center">
                                        <?php if ($p['tipe'] === 'benefit'): ?>
                                            <span class="badge bg-success bg-opacity-25 text-success rounded-pill px-2"><i class="fas fa-arrow-up fa-sm"></i> Benefit</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger bg-opacity-25 text-danger rounded-pill px-2"><i class="fas fa-arrow-down fa-sm"></i> Cost</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center fw-medium"><?= number_format($p['bobot'], 4) ?></td>
                                    <td class="text-center fw-bolder bg-light bg-opacity-50 text-dark"><?= number_format($p['nilai'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
