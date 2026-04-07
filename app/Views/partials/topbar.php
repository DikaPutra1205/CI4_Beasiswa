<nav class="topbar w-100 mb-4 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        <button type="button" id="sidebarCollapse" class="btn btn-outline-dark shadow-none me-3" style="width: 38px; height: 38px; padding: 0; border-radius: 0;">
            <i class="fas fa-bars"></i>
        </button>
        <h5 class="mb-0 text-uppercase tracking-wider d-none d-md-block" style="font-family: 'Playfair Display', serif; font-weight: 600; letter-spacing: 0.1em; font-size: 1.1rem; color: #111;"><?= $title ?? 'SISTEM KEPUTUSAN' ?></h5>
    </div>

    <div class="d-flex align-items-center">
        <!-- User Dropdown -->
        <div class="dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center gap-3 text-decoration-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="color: #111;">
                <div class="d-none d-md-flex flex-column text-end lh-1">
                    <span class="text-uppercase" style="font-size: 0.75rem; font-weight: 700; letter-spacing: 0.1em; color: #111;"><?= session()->get('nama') ?? 'Administrator' ?></span>
                    <span class="mt-1" style="font-size: 0.65rem; color: #888; letter-spacing: 0.05em; text-transform: uppercase;">Akses Global</span>
                </div>
                <!-- Luxury Avatar: Simple initials or completely monochrome -->
                <div class="d-flex justify-content-center align-items-center fw-bold" style="width: 38px; height: 38px; background-color: #111; color: #C5A880; font-size: 0.85rem;">
                    <?= strtoupper(substr(session()->get('nama') ?? 'A', 0, 1)) ?>
                </div>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2 rounded-0 border-0" style="background-color: #fff; box-shadow: 0 10px 40px rgba(0,0,0,0.05) !important;">
                <li><a class="dropdown-item py-2 text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.05em; font-weight: 600; color: #444;" href="#"><i class="fas fa-user me-2"></i> Profil Anda</a></li>
                <li><hr class="dropdown-divider bg-light"></li>
                <li><a class="dropdown-item py-2 text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.05em; color: #D00000;" href="<?= base_url('logout') ?>"><i class="fas fa-sign-out-alt me-2"></i> Keluar</a></li>
            </ul>
        </div>
    </div>
</nav>
