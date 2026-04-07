<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Settings Modal Box -->
<div class="modal fade" id="settingsModal" tabindex="-1" aria-labelledby="settingsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="glass-card modal-content border-0">
      <div class="modal-header border-bottom border-secondary border-opacity-25 py-3 px-4">
        <h5 class="modal-title fw-bold text-primary" id="settingsModalLabel"><i class="fas fa-cog me-2"></i> Pengaturan Hasil Seleksi</h5>
        <button type="button" class="btn-close shadow-none bg-light rounded-circle p-2" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('hasil/settings') ?>" method="POST">
          <?= csrf_field() ?>
          <div class="modal-body p-4">
            
            <div class="mb-4">
                <label class="form-label fw-semibold text-dark">Mode Penentuan Penerima Beasiswa</label>
                <div class="d-flex flex-column gap-2 mb-3">
                    <div class="form-check p-3 rounded" style="background: rgba(99, 102, 241, 0.05); border: 1px solid var(--border-color);">
                        <input class="form-check-input ms-1 me-2" type="radio" name="mode_seleksi" id="modeTopN" value="top_n" <?= $mode == 'top_n' ? 'checked' : '' ?> onclick="document.getElementById('divTopN').style.display='block'; document.getElementById('divThresh').style.display='none';">
                        <label class="form-check-label fw-semibold text-dark w-100" for="modeTopN">Kuota (Top N)</label>
                        <div class="small text-muted ms-4 ps-1 mt-1">Mengambil peringkat teratas berdasarkan kuota jumlah orang.</div>
                    </div>
                    <div class="form-check p-3 rounded" style="background: rgba(99, 102, 241, 0.05); border: 1px solid var(--border-color);">
                        <input class="form-check-input ms-1 me-2" type="radio" name="mode_seleksi" id="modeThresh" value="threshold" <?= $mode == 'threshold' ? 'checked' : '' ?> onclick="document.getElementById('divTopN').style.display='none'; document.getElementById('divThresh').style.display='block';">
                        <label class="form-check-label fw-semibold text-dark w-100" for="modeThresh">Ambang Batas Nilai (Threshold)</label>
                        <div class="small text-muted ms-4 ps-1 mt-1">Mengambil semua mahasiswa yang nilainya mencapai titik minimum tertentu.</div>
                    </div>
                </div>
            </div>

            <div id="divTopN" class="mb-3" style="display: <?= $mode == 'top_n' ? 'block' : 'none' ?>;">
                <label class="form-label fw-semibold text-muted small">Kuota Penerima (Orang)</label>
                <input type="number" min="1" name="top_n" class="form-control form-control-glass fw-bold text-primary" value="<?= esc($topN) ?>">
            </div>

            <div id="divThresh" class="mb-3" style="display: <?= $mode == 'threshold' ? 'block' : 'none' ?>;">
                <label class="form-label fw-semibold text-muted small">Nilai Preferensi Minimal (0 - 1.0)</label>
                <input type="number" step="0.001" min="0" max="1" name="threshold" class="form-control form-control-glass fw-bold text-primary" value="<?= esc($thresh) ?>">
            </div>

          </div>
          <div class="modal-footer border-top border-secondary border-opacity-25 py-3 px-4">
            <button type="button" class="btn btn-light shadow-none" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-gradient-primary shadow-none px-4">Simpan Perubahan</button>
          </div>
      </form>
    </div>
  </div>
</div>

<div class="row justify-content-center" data-aos="fade-in">
    <div class="col-12">
        <div class="glass-card mb-4 overflow-hidden">
            <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3" style="border-color: var(--border-color) !important;">
        <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-trophy me-2 text-warning"></i> Hasil Akhir (Perankingan)</h5>
        
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-outline-secondary shadow-none" data-bs-toggle="modal" data-bs-target="#settingsModal">
                <i class="fas fa-cog"></i> Pengaturan
            </button>
            
            <?php if (!empty($ranking)): ?>
            <div class="dropdown">
                <button class="btn btn-secondary shadow-none dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i> Download
                </button>
                <ul class="dropdown-menu shadow border-0">
                    <li><a class="dropdown-item py-2" href="<?= base_url('hasil/export-pdf') ?>"><i class="fas fa-file-pdf text-danger me-2"></i> File PDF</a></li>
                    <li><a class="dropdown-item py-2" href="<?= base_url('hasil/export-excel') ?>"><i class="fas fa-file-excel text-success me-2"></i> File Excel</a></li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover table-glass mb-0">
            <thead class="align-middle">
                <tr>
                    <th scope="col" width="10%" class="text-center">Rank</th>
                    <th scope="col" width="15%">NIM</th>
                    <th scope="col" width="30%">Nama Mahasiswa</th>
                    <th scope="col" width="25%">Nilai Preferensi</th>
                    <th scope="col" width="20%" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($ranking)): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-calculator fs-1 mb-3 opacity-25 d-block"></i>
                            Hasil belum dihitung atau data di-reset. Silakan ke menu Penilaian untuk klik <b>Hitung SAW</b>.<br>
                            <a href="<?= base_url('penilaian') ?>" class="btn btn-sm btn-primary mt-3">Ke Menu Penilaian</a>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($ranking as $row): ?>
                        <?php 
                            $mhsId = $row['mahasiswa_id'];
                            $rank = $row['ranking'];
                            $isLolos = in_array($mhsId, $lolosIds);
                            
                            $rankClass = 'text-dark';
                            $trClass = '';
                            if ($rank == 1) { $rankClass = 'badge-rank-1'; $trClass = 'bg-warning bg-opacity-10 fw-bold'; }
                            else if ($rank == 2) { $rankClass = 'badge-rank-2'; $trClass = 'bg-secondary bg-opacity-10 fw-bold'; }
                            else if ($rank == 3) { $rankClass = 'badge-rank-3'; $trClass = 'bg-primary bg-opacity-10 fw-bold'; }
                            
                            $valScore = (float)$row['nilai_preferensi'];
                            $valPct = min(100, $valScore * 100);
                            $progressClass = 'bg-primary';
                            if ($valScore >= 0.8) $progressClass = 'bg-success';
                            else if ($valScore < 0.5) $progressClass = 'bg-danger';
                        ?>
                        <tr class="<?= $isLolos ? $trClass : '' ?>" style="<?= $isLolos ? 'border-left: 4px solid var(--success-color);' : '' ?>">
                            <td class="text-center">
                                <?php if ($rank <= 3): ?>
                                    <div class="<?= $rankClass ?> d-inline-flex justify-content-center align-items-center rounded-circle" style="width: 35px; height: 35px;"><?= $rank ?></div>
                                <?php else: ?>
                                    <div class="d-inline-flex justify-content-center align-items-center rounded-circle fw-bold bg-light text-secondary border border-secondary border-opacity-25" style="width: 35px; height: 35px;"><?= $rank ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle fw-medium font-monospace"><?= esc($row['nim']) ?></td>
                            <td class="align-middle">
                                <?= esc($row['nama']) ?>
                                <a href="<?= base_url('hasil/detail/' . $mhsId) ?>" class="btn btn-link btn-sm p-0 ms-2 text-decoration-none shadow-none"><i class="fas fa-search-plus"></i> Detail</a>
                            </td>
                            <td class="align-middle">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bolder" style="min-width: 55px;"><?= number_format($valScore, 4) ?></span>
                                    <div class="progress flex-grow-1 border" style="height: 10px; background: rgba(0,0,0,0.05); border-color: rgba(0,0,0,0.1) !important;">
                                        <div class="progress-bar <?= $progressClass ?> progress-bar-striped <?= $rank == 1 ? 'progress-bar-animated' : '' ?>" role="progressbar" style="width: <?= $valPct ?>%;"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="align-middle text-center">
                                <?php if ($isLolos): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success fw-bold px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> LOLOS</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary fw-medium px-3 py-2 rounded-pill">TIDAK LOLOS</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
    </div>
</div>
<?= $this->endSection() ?>
