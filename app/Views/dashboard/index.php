<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4 mb-4" data-aos="fade-up">
    <!-- Card Statistik -->
    <div class="col-12 col-md-4">
        <div class="glass-card p-4 h-100 d-flex align-items-center justify-content-between">
            <div>
                <p class="text-uppercase small mb-1" style="font-weight: 700; letter-spacing: 0.1em; color: var(--text-secondary);">Total Mahasiswa</p>
                <h2 class="mb-0 brand-text" style="color: var(--text-primary);"><?= $totalMahasiswa ?></h2>
            </div>
            <div class="icon-box" style="font-size: 2.5rem; color: var(--primary-color);">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-4">
        <div class="glass-card p-4 h-100 d-flex align-items-center justify-content-between">
            <div>
                <p class="text-uppercase small mb-1" style="font-weight: 700; letter-spacing: 0.1em; color: var(--text-secondary);">Indikator Kriteria</p>
                <h2 class="mb-0 brand-text" style="color: var(--text-primary);"><?= $totalKriteria ?></h2>
            </div>
            <div class="icon-box" style="font-size: 2.5rem; color: var(--primary-color);">
                <i class="fas fa-list-check"></i>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="glass-card p-4 h-100 d-flex align-items-center justify-content-between">
            <div>
                <p class="text-uppercase small mb-1" style="font-weight: 700; letter-spacing: 0.1em; color: var(--text-secondary);">Rata-Rata Nilai. </p>
                <h2 class="mb-0 brand-text" style="color: var(--text-primary);"><?= number_format($rataRataNilai, 4) ?></h2>
            </div>
            <div class="icon-box" style="font-size: 2.5rem; color: var(--primary-color);">
                <i class="fas fa-chart-pie"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Chart Section -->
    <div class="col-12 col-lg-8" data-aos="fade-up" data-aos-delay="100">
        <div class="glass-card p-4 h-100">
            <h5 class="mb-4 brand-text d-flex align-items-center gap-2">
                <i class="fas fa-chart-bar" style="color: var(--gold);"></i> Distribusi Nilai Preferensi
            </h5>
            <div style="height: 300px; width: 100%;">
                <canvas id="preferensiChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Top Ranking -->
    <div class="col-12 col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="glass-card p-0 h-100 overflow-hidden">
            <div class="p-4" style="border-bottom: 1px solid var(--border-color);">
                <h5 class="mb-0 brand-text d-flex align-items-center gap-2">
                    <i class="fas fa-award" style="color: var(--gold);"></i> Top 5 Mahasiswa Ranking
                </h5>
            </div>
            
            <div class="list-group list-group-flush rounded-0">
                <?php if (empty($topRanking)): ?>
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-box-open fs-1 mb-2 opacity-25"></i>
                        <p class="mb-0">Belum ada hasil perhitungan.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($topRanking as $idx => $r): ?>
                        <div class="list-group-item bg-transparent p-3 d-flex align-items-center border-bottom" style="border-color: var(--border-color) !important;">
                            <div class="flex-shrink-0 d-flex justify-content-center align-items-center me-3" style="width: 40px; height: 40px; border: 1px solid var(--border-color); color: var(--text-primary); font-family: 'Playfair Display', serif;">
                                <span class="fw-bold"><?= $r['ranking'] ?></span>
                            </div>
                            <div class="flex-grow-1 min-width-0">
                                <h6 class="mb-0 text-uppercase" style="font-weight: 600; font-size: 0.85rem; letter-spacing: 0.05em; color: var(--text-primary)"><?= esc($r['nama']) ?></h6>
                                <p class="mb-0 small text-truncate" style="color: var(--text-secondary);"><?= esc($r['nim']) ?></p>
                            </div>
                            <div class="flex-shrink-0 ms-2 text-end">
                                <span class="px-2 py-1" style="font-family: 'Playfair Display', serif; font-size: 0.9rem; font-weight: 600; color: var(--primary-color); border: 1px solid var(--border-color);"><?= number_format($r['nilai_preferensi'], 4) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($topRanking)): ?>
            <div class="p-3 text-center border-top" style="border-color: var(--border-color) !important;">
                <a href="<?= base_url('hasil') ?>" class="text-decoration-none small fw-semibold text-primary">Lihat Semua Hasil <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Safe parse Chart Data
    const chartLabels = <?= json_encode(array_keys($chartData)) ?>;
    const chartValues = <?= json_encode(array_values($chartData)) ?>;

    let myChart = null;

    function renderCharts() {
        const isDark = false; // Forced Luxury Light Mode
        const ctx = document.getElementById('preferensiChart').getContext('2d');
        
        Chart.defaults.color = '#777777';
        Chart.defaults.font.family = "'Inter', sans-serif";
        
        if (myChart != null) {
            myChart.destroy();
        }

        const gradientGold = ctx.createLinearGradient(0, 0, 0, 300);
        gradientGold.addColorStop(0, 'rgba(184, 150, 78, 0.85)');
        gradientGold.addColorStop(1, 'rgba(184, 150, 78, 0.1)');

        myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Jumlah Mahasiswa',
                    data: chartValues,
                    backgroundColor: gradientGold,
                    borderColor: '#B8964E',
                    borderWidth: 1,
                    borderRadius: 0,
                    barPercentage: 0.25
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Initial render
    document.addEventListener('DOMContentLoaded', renderCharts);
</script>
<?= $this->endSection() ?>
