<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row mb-4" data-aos="fade-in">
    <!-- Summary Progress -->
    <div class="col-12 col-md-6 mb-3 mb-md-0">
        <div class="glass-card p-4 h-100 border-start border-4 <?= $summary['belum'] > 0 ? 'border-warning' : 'border-success' ?>">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0 fw-bold text-dark">Kesiapan Data Penilaian</h6>
                <span class="badge <?= $summary['belum'] > 0 ? 'bg-warning text-dark' : 'bg-success' ?> rounded-pill">
                    <?= $summary['lengkap'] ?> / <?= $summary['total'] ?> Mahasiswa
                </span>
            </div>
            
            <?php 
                $percent = $summary['total'] > 0 ? ($summary['lengkap'] / $summary['total']) * 100 : 0; 
            ?>
            <div class="progress" style="height: 10px; background: rgba(0,0,0,0.05);">
                <div class="progress-bar <?= $summary['belum'] > 0 ? 'bg-warning' : 'bg-success' ?>" role="progressbar" style="width: <?= $percent ?>%;" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            
            <div class="mt-2 text-muted small">
                <?php if ($summary['belum'] > 0): ?>
                    Terdapat <strong><?= $summary['belum'] ?></strong> mahasiswa yang belum memiliki nilai lengkap. Perhitungan SAW tidak dapat dilakukan.
                <?php else: ?>
                    <span class="text-success fw-semibold"><i class="fas fa-check-circle me-1"></i> Semua data penilaian sudah lengkap. Siap dikalkulasi!</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Action Cards -->
    <div class="col-12 col-md-6 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
        <form action="<?= base_url('hasil/calculate') ?>" method="POST" id="form-calculate" class="w-100" style="max-width: 250px;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-gradient-primary w-100 pt-2 pb-2 d-flex justify-content-center align-items-center shadow-none" <?= $summary['belum'] > 0 ? 'disabled' : '' ?> style="font-size: 0.95rem; min-height: 44px;">
                <i class="fas fa-calculator me-2"></i> Hitung SAW
            </button>
        </form>
    </div>
</div>

<div class="glass-card overflow-hidden" data-aos="fade-in" data-aos-delay="100">
    <div class="p-4 border-bottom d-flex align-items-center gap-2" style="border-color: var(--border-color) !important;">
        <h5 class="mb-0 fw-bold brand-text"><i class="fas fa-th-list me-2" style="color: var(--gold);"></i> Matriks Keputusan (X)</h5>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover table-glass table-bordered mb-0" style="font-size: 0.95rem;">
            <thead class="text-center align-middle">
                <tr>
                    <th rowspan="2" align="center" width="5%">No</th>
                    <th rowspan="2" align="left" width="25%">Nama Mahasiswa</th>
                    <th colspan="<?= count($kriteriaList) ?>" align="center" class="bg-primary bg-opacity-10">Kriteria Penilaian</th>
                    <th rowspan="2" align="center" width="10%">Aksi</th>
                </tr>
                <tr>
                    <?php foreach ($kriteriaList as $k): ?>
                        <th class="fw-semibold text-secondary" style="font-size: 0.85rem;" title="<?= esc($k['nama_kriteria']) ?>">
                            <?= esc($k['kode_kriteria']) ?>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr>
                        <td colspan="<?= count($kriteriaList) + 3 ?>" class="text-center py-5 text-muted">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                        $no = 1; 
                        $totalKriteria = count($kriteriaList);
                    ?>
                    <?php foreach ($mahasiswa as $row): ?>
                        <?php 
                            $mhsId = $row['id'];
                            $nilaiMhs = $matriks[$mhsId] ?? [];
                            $countInput = count($nilaiMhs);
                            $isLengkap = ($countInput >= $totalKriteria);
                        ?>
                        <tr>
                            <td align="center" class="align-middle"><?= $no++ ?></td>
                            <td class="align-middle">
                                <div class="fw-bold text-dark"><?= esc($row['nama']) ?></div>
                                <div class="small text-muted"><?= esc($row['nim']) ?></div>
                                <?php if (!$isLengkap): ?>
                                    <span class="badge bg-danger mt-1 px-2" style="font-size: 0.70rem;">Belum Lengkap</span>
                                <?php endif; ?>
                            </td>
                            
                            <?php foreach ($kriteriaList as $k): ?>
                                <td align="center" class="align-middle <?= isset($nilaiMhs[$k['id']]) ? 'fw-bold' : 'text-danger' ?>">
                                    <?= isset($nilaiMhs[$k['id']]) ? (float)$nilaiMhs[$k['id']] : '-' ?>
                                </td>
                            <?php endforeach; ?>
                            
                            <td align="center" class="align-middle">
                                <a href="<?= base_url('penilaian/edit/' . $mhsId) ?>" class="btn btn-sm <?= $isLengkap ? 'btn-outline-secondary' : 'btn-primary' ?> shadow-none">
                                    <i class="fas <?= $isLengkap ? 'fa-edit' : 'fa-keyboard' ?> me-1"></i> <?= $isLengkap ? 'Ubah' : 'Input' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="p-3 border-top d-flex justify-content-end" style="border-color: var(--border-color) !important;">
        <?= $pager->links('mahasiswa', 'bootstrap_pagination') ?>
    </div>
</div>

<?= $this->endSection() ?>
