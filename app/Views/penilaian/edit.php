<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center" data-aos="fade-in">
    <div class="col-12 col-lg-8">
        <div class="glass-card mb-4 overflow-hidden">
            <div class="p-4 border-bottom d-flex align-items-center gap-3" style="border-color: var(--border-color) !important; background: rgba(99, 102, 241, 0.05);">
                <a href="<?= base_url('penilaian') ?>" class="btn btn-sm btn-outline-secondary rounded-circle" style="width:36px; height:36px; padding:0; line-height:34px;"><i class="fas fa-arrow-left"></i></a>
                <div>
                    <h5 class="mb-0 fw-bold text-primary">Input Nilai Mahasiswa</h5>
                    <p class="mb-0 small text-muted">Data akan otomatis dikonversi sesuai indikator benefit/cost saat kalkulasi.</p>
                </div>
            </div>
            
            <div class="p-4">
                <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded" style="background: var(--bg-body); border: 1px dashed var(--border-color);">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); display:flex; align-items:center; justify-content:center; color:white; font-size:1.5rem;">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold text-dark"><?= esc($mahasiswa['nama']) ?></h5>
                        <p class="mb-0 text-muted">NIM: <?= esc($mahasiswa['nim']) ?></p>
                    </div>
                </div>

                <form action="<?= base_url('penilaian/update/' . $mahasiswa['id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="table-responsive mb-4">
                        <table class="table table-borderless align-middle m-0">
                            <tbody>
                                <?php foreach ($kriteriaList as $k): ?>
                                    <tr class="border-bottom" style="border-color: var(--border-color) !important;">
                                        <td width="5%" class="py-3">
                                            <span class="badge bg-primary bg-opacity-10 text-primary py-2 px-3 fs-6 rounded-3 border border-primary border-opacity-25">
                                                <?= esc($k['kode_kriteria']) ?>
                                            </span>
                                        </td>
                                        <td width="55%" class="py-3">
                                            <div class="fw-bold text-dark"><?= esc($k['nama_kriteria']) ?></div>
                                            <div class="small text-muted mt-1">
                                                <i class="fas fa-info-circle me-1"></i> Tipe: <?= ucfirst($k['tipe']) ?> (Bobot: <?= number_format($k['bobot'] * 100, 0) ?>%)
                                            </div>
                                        </td>
                                        <td width="40%" class="py-3">
                                            <?php 
                                                // Mengambil nilai apabila sebelumnya sudah pernah diisi di database
                                                $val = isset($nilaiExist[$k['id']]) ? (float)$nilaiExist[$k['id']] : ''; 
                                                
                                                // BLOK LOGIKA PENTING (AUTO-FILL):
                                                // Jika nilai masih kosong, sistem akan mencoba menembak/mengisi data secara otomatis
                                                // berdasarkan kemiripan nama algoritma dengan atribut yang sudah ada di profil dasar mahasiswa.
                                                // Keuntungan: Mencegah kepanitiaan menginput ulang hal yang sama (seperti IPK/Tanggungan).
                                                if ($val === '') {
                                                    $namaKritLower = strtolower($k['nama_kriteria']);
                                                    if (strpos($namaKritLower, 'ipk') !== false) {
                                                        $val = $mahasiswa['ipk'];
                                                    } else if (strpos($namaKritLower, 'penghasilan') !== false) {
                                                        $val = $mahasiswa['penghasilan_orangtua'];
                                                    } else if (strpos($namaKritLower, 'tanggungan') !== false) {
                                                        $val = $mahasiswa['jumlah_tanggungan'];
                                                    } else if (strpos($namaKritLower, 'prestasi') !== false) {
                                                        $val = $mahasiswa['prestasi'];
                                                    }
                                                }
                                            ?>
                                            <input type="number" step="0.01" min="0" name="nilai[<?= $k['id'] ?>]" class="form-control form-control-glass form-control-lg fw-bold text-center" value="<?= $val ?>" placeholder="0" required>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-end">
                        <a href="<?= base_url('penilaian') ?>" class="btn btn-light shadow-sm me-2 px-4">Batal</a>
                        <button type="submit" class="btn btn-gradient-primary px-5"><i class="fas fa-save me-2"></i> Simpan Penilaian</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
