<nav id="sidebar">
    <div class="sidebar-header">
        <h3>AEQUI<b>TAS</b></h3>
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

    <div class="sidebar-footer">
    <div class="version-pill">
        <div>
            <div class="version-text">Corporate Plan</div>
            <div class="version-sub">v1.0.2 · Stable</div>
        </div>
    </div>
</div>
</nav>
