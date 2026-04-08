<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="glass-card mb-4 overflow-hidden" data-aos="fade-in">
    <div class="p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom" style="border-color: var(--border-color) !important;">
        <h4 class="mb-0 fw-bold brand-text"><i class="fas fa-user-graduate me-2" style="color: var(--gold);"></i> Data Mahasiswa</h4>
        
        <div class="d-flex flex-column flex-md-row align-items-md-stretch gap-2">
            <form action="" method="GET" class="d-flex m-0">
                <div class="input-group">
                    <input type="text" name="search" class="form-control form-control-glass shadow-none" placeholder="Cari nim, nama..." value="<?= esc($search) ?>" style="min-height: 40px;">
                    <button class="btn btn-outline-primary shadow-none" type="submit" style="min-height: 40px;"><i class="fas fa-search"></i></button>
                    <?php if (!empty($search)): ?>
                        <a href="<?= base_url('mahasiswa') ?>" class="btn btn-outline-secondary shadow-none d-flex align-items-center px-3"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </div>
            </form>
            <a href="<?= base_url('mahasiswa/create') ?>" class="btn btn-gradient-primary shadow-none d-flex align-items-center justify-content-center gap-2" style="min-height: 40px;">
                <i class="fas fa-plus"></i> <span class="d-none d-md-inline">Tambah Data</span>
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-glass mb-0">
            <thead>
                <tr>
                    <th scope="col" width="5%" class="text-center">No</th>
                    <th scope="col" width="15%">NIM</th>
                    <th scope="col" width="30%">Nama Mahasiswa</th>
                    <th scope="col" width="10%">IPK</th>
                    <th scope="col" width="15%" class="text-end">Tanggungan</th>
                    <th scope="col" width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($mahasiswa)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fs-1 opacity-25 mb-3 d-block"></i>
                            Belum ada data mahasiswa atau pencarian tidak ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                        // LOGIKA PENOMORAN TABEL (PAGINATION):
                        // Menyesuaikan nomor urut table supaya tidak mengulang dari awal (angka 1) 
                        // ketika user berpindah ke halaman page selanjutnya.
                        $start = ($currentPage - 1) * 10 + 1;
                    ?>
                    <?php foreach ($mahasiswa as $i => $row): ?>
                        <tr>
                            <td class="text-center"><?= $start++ ?></td>
                            <td><span class="badge bg-secondary opacity-75 fw-normal font-monospace py-1"><?= esc($row['nim']) ?></span></td>
                            <td class="fw-semibold"><?= esc($row['nama']) ?></td>
                            <td>
                                <?php
                                    // LOGIKA PEWARNAAN INDIKATOR IPK:
                                    // Memberi indikasi warna visual secara otomatis berdasar syarat besaran threshold IPK.
                                    // Kurang dari 3.0 (Warna Merah), 3.0 hingga < 3.5 (Warna Kuning), >= 3.5 (Warna Hijau Aman)
                                    $ipkCls = 'text-success';
                                    if ($row['ipk'] < 3.0) $ipkCls = 'text-danger';
                                    else if ($row['ipk'] < 3.5) $ipkCls = 'text-warning';
                                ?>
                                <span class="<?= $ipkCls ?> fw-bold"><?= esc($row['ipk']) ?></span>
                            </td>
                            <td class="text-end"><?= esc($row['jumlah_tanggungan']) ?> Orang</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="<?= base_url('mahasiswa/edit/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary shadow-none" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('mahasiswa/delete/' . $row['id']) ?>" method="POST" class="d-inline form-delete">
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
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($pager->getPageCount() > 1): ?>
    <div class="p-3 border-top d-flex justify-content-end" style="border-color: var(--border-color) !important;">
        <?= $pager->links('mahasiswa', 'bootstrap_pagination') ?>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
