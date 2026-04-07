<nav id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-cube me-2"></i> SPK <b>SAW</b></h3>
    </div>

    <ul class="list-unstyled components mt-2">
        <p>Menu Utama</p>
        <li class="<?= url_is('dashboard') ? 'active' : '' ?>">
            <a href="<?= base_url('dashboard') ?>">
                <i class="fas fa-chart-pie fa-fw"></i> Dashboard
            </a>
        </li>
        
        <p>Master Data</p>
        <li class="<?= url_is('mahasiswa*') ? 'active' : '' ?>">
            <a href="<?= base_url('mahasiswa') ?>">
                <i class="fas fa-users fa-fw"></i> Data Mahasiswa
            </a>
        </li>
        <li class="<?= url_is('kriteria*') ? 'active' : '' ?>">
            <a href="<?= base_url('kriteria') ?>">
                <i class="fas fa-sliders-h fa-fw"></i> Indikator Kriteria
            </a>
        </li>

        <p>Proses & Hasil</p>
        <li class="<?= url_is('penilaian*') ? 'active' : '' ?>">
            <a href="<?= base_url('penilaian') ?>">
                <i class="fas fa-table fa-fw"></i> Matriks Penilaian
            </a>
        </li>
        <li class="<?= url_is('hasil*') ? 'active' : '' ?>">
            <a href="<?= base_url('hasil') ?>">
                <i class="fas fa-trophy fa-fw"></i> Hasil Ranking SAW
            </a>
        </li>
    </ul>

    <div class="mt-auto p-4 mb-2">
        <div class="p-3 text-center rounded-0" style="background-color: var(--bg-body); border: 1px solid var(--border-color);">
            <div class="small text-uppercase mb-1" style="font-weight: 700; letter-spacing: 0.1em; color: var(--primary-color);">Corporate Plan</div>
            <div class="small fw-semibold" style="font-size: 0.65rem; color: var(--text-secondary); letter-spacing: 0.05em; text-transform: uppercase;">v1.0.2 Stable</div>
        </div>
    </div>
</nav>
