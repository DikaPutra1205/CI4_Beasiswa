<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="row" data-aos="fade-in">
    <div class="col-12">
        
        <?php 
            // Total Bobot Validation Warning
            if (abs($totalBobot - 1.0) > 0.0001): 
        ?>
        <div class="alert alert-warning border-0 shadow-sm d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-3">
                <i class="fas fa-exclamation-triangle fs-3 text-warning"></i>
                <div>
                    <h6 class="mb-1 fw-bold text-dark">Validasi Bobot Kriteria Gagal</h6>
                    <span class="text-dark opacity-75">Syarat perhitungan SAW: Total bobot harus tepat <strong>1</strong> (100%). Total saat ini: <strong><?= number_format($totalBobot, 4) ?></strong>.</span>
                </div>
            </div>
            <?php if ($totalBobot < 1.0): ?>
            <div><span class="badge bg-danger rounded-pill px-3 py-2">Kurang <?= number_format(1.0 - $totalBobot, 4) ?></span></div>
            <?php else: ?>
            <div><span class="badge bg-danger rounded-pill px-3 py-2">Lebih  <?= number_format($totalBobot - 1.0, 4) ?></span></div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="glass-card mb-4 overflow-hidden">
            <div class="p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom" style="border-color: var(--border-color) !important;">
                <h4 class="mb-0 fw-bold text-primary"><i class="fas fa-list-check me-2"></i> Indikator Kriteria</h4>
                
                <a href="<?= base_url('kriteria/create') ?>" class="btn btn-gradient-primary shadow-none d-flex align-items-center gap-2 flex-shrink-0">
                    <i class="fas fa-plus"></i> <span class="d-none d-md-inline">Tambah Kriteria</span>
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-glass mb-0">
                    <thead>
                        <tr>
                            <th scope="col" width="10%">Kode</th>
                            <th scope="col" width="40%">Nama Kriteria</th>
                            <th scope="col" width="15%" class="text-center">Tipe</th>
                            <th scope="col" width="15%" class="text-center">Bobot</th>
                            <th scope="col" width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($kriteria)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fs-1 opacity-25 mb-3 d-block"></i>
                                    Belum ada data kriteria indikator sistem.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($kriteria as $row): ?>
                                <tr>
                                    <td><span class="badge bg-secondary bg-opacity-25 text-secondary fw-bold font-monospace px-2 py-1"><i class="fas fa-tag fa-sm me-1"></i> <?= esc($row['kode_kriteria']) ?></span></td>
                                    <td class="fw-semibold pb-1"><?= esc($row['nama_kriteria']) ?></td>
                                    <td class="text-center">
                                        <?php if ($row['tipe'] === 'benefit'): ?>
                                            <span class="badge bg-success rounded-pill px-3"><i class="fas fa-arrow-up fa-sm me-1"></i> Benefit</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger rounded-pill px-3"><i class="fas fa-arrow-down fa-sm me-1"></i> Cost</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center fw-bold "><?= number_format($row['bobot'], 4) ?></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <a href="<?= base_url('kriteria/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary shadow-none" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="<?= base_url('kriteria/delete/' . $row['id']) ?>" method="POST" class="d-inline form-delete">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" class="btn btn-sm btn-outline-danger shadow-none" title="Hapus">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot class="bg-light bg-opacity-25 fw-bold text-center">
                        <tr>
                            <td colspan="3" class="text-end pe-4">Total Bobot Keseluruhan:</td>
                            <td class="<?= abs($totalBobot - 1.0) <= 0.0001 ? 'text-success' : 'text-danger' ?>">
                                <?= number_format($totalBobot, 4) ?>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
