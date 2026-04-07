document.addEventListener('DOMContentLoaded', function () {
    // 1. Remove Loader after page load
    setTimeout(() => {
        const loader = document.getElementById('loader-overlay');
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => loader.remove(), 500);
        }
    }, 300);

    // 2. Initialize AOS (Animate on Scroll)
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            once: true,
            offset: 50
        });
    }

    // 3. Sidebar Toggle
    const sidebarCollapse = document.getElementById('sidebarCollapse');
    const sidebar = document.getElementById('sidebar');
    if (sidebarCollapse && sidebar) {
        sidebarCollapse.addEventListener('click', function () {
            sidebar.classList.toggle('active');
        });
    }

    // 4. (Dark Mode Toggle removed for White & Gold Aesthetic)

    // 5. Initialize Bootstrap Toasts if present
    var toastElList = [].slice.call(document.querySelectorAll('.toast'));
    var toastList = toastElList.map(function (toastEl) {
        return new bootstrap.Toast(toastEl, { autohide: true, delay: 5000 });
    });
    toastList.forEach(toast => toast.show());

    // 6. Delete Confirmation using SweetAlert2
    const deleteForms = document.querySelectorAll('.form-delete');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                color: '#1e293b'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            })
        });
    });

    // 7. Calculate Confirmation 
    const formCalculate = document.getElementById('form-calculate');
    if (formCalculate) {
        formCalculate.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Mulai Perhitungan SAW?',
                text: "Pastikan semua data indikator penilaian mahasiswa sudah diinput.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#D4AF37',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hitung Sekarang!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                color: '#1e293b'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Mengkalkulasi matriks dan nilai preferensi SAW.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    });
                    this.submit();
                }
            });
        });
    }
});
