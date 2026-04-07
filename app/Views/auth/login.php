<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Admin Portal</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body class="auth-bg d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                
                <?= $this->include('partials/toast') ?>

                <div class="glass-card p-5" data-aos="fade-up" data-aos-duration="800">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center mb-3 text-primary" style="width: 50px; height: 50px; background-color: var(--bg-body); border-radius: 12px; font-size: 1.5rem; border: 1px solid var(--border-color);">
                            <i class="fas fa-cube"></i>
                        </div>
                        <h4 class="fw-bold mb-1" style="color: var(--text-primary); letter-spacing: -0.025em;">Sistem SAW</h4>
                        <p class="small mb-0" style="color: var(--text-secondary);">Seleksi Penerima Beasiswa</p>
                    </div>

                    <form action="<?= base_url('login') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label small fw-semibold" style="color: var(--text-secondary);">Username</label>
                            <input type="text" name="username" class="form-control form-control-glass focus-ring-primary" placeholder="Enter username" required value="<?= old('username') ?>">
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-semibold" style="color: var(--text-secondary);">Password</label>
                            <input type="password" name="password" class="form-control form-control-glass focus-ring-primary" placeholder="••••••••" required>
                        </div>

                        <button type="submit" class="btn btn-gradient-primary w-100 py-2 fw-semibold mb-3 border-0 shadow-sm">
                            Masuk <i class="fas fa-arrow-right ms-1"></i>
                        </button>
                        
                        <div class="text-center small mt-3" style="color: var(--text-secondary);">
                            Default: <strong>admin / admin123</strong>
                        </div>
                    </form>
                </div>
                
                <div class="text-center mt-4 small shadow-none text-muted" style="color: var(--text-secondary) !important;">
                    &copy; <?= date('Y') ?> SPK Beasiswa. All rights reserved.
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        var toastElList = [].slice.call(document.querySelectorAll('.toast'));
        var toastList = toastElList.map(function (toastEl) {
            return new bootstrap.Toast(toastEl, { autohide: true, delay: 5000 });
        });
        toastList.forEach(toast => toast.show());
    </script>
</body>
</html>
