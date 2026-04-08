<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row justify-content-center" data-aos="fade-in">
    <div class="col-12 col-lg-8">
        <div class="glass-card mb-4 overflow-hidden">
            <div class="p-4 border-bottom d-flex align-items-center gap-3" style="border-color: var(--border-color) !important; background: var(--bg-canvas);">
                <a href="<?= base_url('hasil') ?>" class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center" style="width:36px; height:36px; padding:0; border-radius: 50%;"><i class="fas fa-arrow-left"></i></a>
                <div>
                    <h5 class="mb-0 fw-bold brand-text">Detail Perhitungan (Trace SAW)</h5>
                </div>
            </div>
            
            <div class="p-4">
                <div class="d-flex align-items-center justify-content-between mb-4 p-4 rounded" style="background: linear-gradient(135deg, #111111, #222222); color: var(--gold-pale); box-shadow: var(--shadow-gold);">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(184,150,78,0.1); display:flex; align-items:center; justify-content:center; color:var(--gold); font-size:1.8rem; border: 1px solid rgba(184,150,78,0.3);">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold brand-text" style="color: var(--gold-pale);"><?= esc($detail['nama']) ?></h4>
                            <p class="mb-0 fw-light fs-6" style="color: var(--text-muted); font-family: 'DM Mono', monospace;">NIM: <?= esc($detail['nim']) ?></p>
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="small fw-semibold text-uppercase mb-1" style="color: var(--gold-deep); letter-spacing: 0.1em;">Hasil & Rank</div>
                        <div class="fs-2 fw-bolder lh-1 mb-1 font-serif" style="color: var(--gold-light);"><?= number_format($detail['nilai_preferensi'], 4) ?></div>
                        <span class="px-3 py-1 mt-1 fs-6 rounded-pill" style="border: 1px solid var(--gold); color: var(--gold-light); background: rgba(184,150,78,0.1); display: inline-block;">Rank #<?= $detail['ranking'] ?></span>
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
                                    <td class="text-center font-monospace fw-bold" style="color: var(--text-secondary);"><?= esc($p['kode_kriteria']) ?></td>
                                    <td><?= esc($p['nama_kriteria']) ?></td>
                                    <td class="text-center">
                                        <!-- BLOK PENENTUAN VISUAL TIPE KRITERIA (COST/BENEFIT): -->
                                        <!-- Ditampilkan untuk menginformasikan apakah Kriteria ini adalah tipe Benefit (semakin besar semakin bagus) -->
                                        <!-- Ataukah tipe Cost (seperti jumlah tanggungan, dsb - semakin kecil semakin bagus) -->
                                        <?php if ($p['tipe'] === 'benefit'): ?>
                                            <span class="badge-benefit rounded-pill px-2 pb-1 pt-1"><i class="fas fa-arrow-up fa-sm"></i> Benefit</span>
                                        <?php else: ?>
                                            <span class="badge-cost rounded-pill px-2 pb-1 pt-1"><i class="fas fa-arrow-down fa-sm"></i> Cost</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center fw-medium"><?= number_format($p['bobot'], 4) ?></td>
                                    <td class="text-center fw-bolder" style="color: var(--text-primary);"><?= number_format($p['nilai'], 2) ?></td>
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
