/**
 * SPK BEASISWA — LUXURY EDITORIAL THEME
 * app.js — Interactions, Animations & UX Polish
 */

;(function () {
  'use strict';

  // ─── AOS Init ───────────────────────────────────────────
  AOS.init({
    duration: 480,
    easing: 'ease-out',
    once: true,
    offset: 32,
    delay: 0,
  });

  // ─── Page Loader ────────────────────────────────────────
  const loader = document.getElementById('loader-overlay');
  if (loader) {
    window.addEventListener('load', () => {
      setTimeout(() => loader.classList.add('loaded'), 200);
    });
    // Fallback safety
    setTimeout(() => loader.classList.add('loaded'), 2800);
  }

  // ─── Bootstrap Toasts ───────────────────────────────────
  document.querySelectorAll('.toast').forEach(el => {
    new bootstrap.Toast(el, { autohide: true, delay: 5000 }).show();
  });

  // ─── Sidebar Toggle ─────────────────────────────────────
  const sidebar      = document.getElementById('sidebar');
  const content      = document.getElementById('content');
  const toggleBtn    = document.getElementById('sidebarCollapse');
  const COLLAPSED_KEY = 'spk_sidebar_collapsed';

  function isMobile() { return window.innerWidth < 992; }

  // Backdrop for mobile
  let backdrop = document.querySelector('.sidebar-backdrop');
  if (!backdrop) {
    backdrop = document.createElement('div');
    backdrop.className = 'sidebar-backdrop';
    document.body.appendChild(backdrop);
  }

  function openSidebar() {
    if (!sidebar) return;
    if (isMobile()) {
      sidebar.classList.add('show');
      backdrop.classList.add('show');
      document.body.style.overflow = 'hidden';
    } else {
      sidebar.classList.remove('collapsed');
      sessionStorage.setItem(COLLAPSED_KEY, '0');
    }
  }

  function closeSidebar() {
    if (!sidebar) return;
    if (isMobile()) {
      sidebar.classList.remove('show');
      backdrop.classList.remove('show');
      document.body.style.overflow = '';
    } else {
      sidebar.classList.add('collapsed');
      sessionStorage.setItem(COLLAPSED_KEY, '1');
    }
  }

  if (toggleBtn && sidebar) {
    // Restore collapsed state on desktop
    if (!isMobile() && sessionStorage.getItem(COLLAPSED_KEY) === '1') {
      sidebar.classList.add('collapsed');
    }

    toggleBtn.addEventListener('click', () => {
      if (isMobile()) {
        if (sidebar.classList.contains('show')) {
          closeSidebar();
        } else {
          openSidebar();
        }
      } else {
        if (sidebar.classList.contains('collapsed')) {
          openSidebar();
        } else {
          closeSidebar();
        }
      }
    });

    // Close on backdrop click
    backdrop.addEventListener('click', closeSidebar);

    // Handle resize
    window.addEventListener('resize', () => {
      if (!isMobile()) {
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
        document.body.style.overflow = '';
        const isCollapsed = sessionStorage.getItem(COLLAPSED_KEY) === '1';
        sidebar.classList.toggle('collapsed', isCollapsed);
      }
    });
  }

  // ─── Delete Confirmation ────────────────────────────────
  document.querySelectorAll('.form-delete').forEach(form => {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      const formRef = this;

      Swal.fire({
        title: 'Konfirmasi Hapus',
        text: 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        customClass: {
          popup:          'swal-luxury',
          title:          'swal-luxury-title',
          htmlContainer:  'swal-luxury-body',
          confirmButton:  'swal-btn-confirm',
          cancelButton:   'swal-btn-cancel',
          actions:        'swal-actions',
        },
        buttonsStyling: false,
        reverseButtons: true,
        focusCancel: true,
      }).then(res => {
        if (res.isConfirmed) formRef.submit();
      });
    });
  });

  // ─── SAW Calculate Confirmation ─────────────────────────
  const calcForm = document.getElementById('form-calculate');
  if (calcForm) {
    calcForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const formRef = this;

      Swal.fire({
        title: 'Jalankan Perhitungan SAW?',
        html: `<p style="color:var(--text-secondary);font-size:13.5px;line-height:1.7;margin:0">
                 Proses akan menormalisasi matriks, menghitung nilai preferensi,
                 dan memperbarui seluruh data ranking secara otomatis.
               </p>`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Hitung Sekarang',
        cancelButtonText: 'Batal',
        customClass: {
          popup:         'swal-luxury',
          title:         'swal-luxury-title',
          htmlContainer: 'swal-luxury-body',
          confirmButton: 'swal-btn-confirm',
          cancelButton:  'swal-btn-cancel',
          actions:       'swal-actions',
        },
        buttonsStyling: false,
        reverseButtons: true,
      }).then(res => {
        if (res.isConfirmed) {
          // Show loading state on button
          const btn = calcForm.querySelector('button[type="submit"]');
          if (btn) {
            btn.disabled = true;
            btn.innerHTML = `<span class="spinner-saw" style="width:16px;height:16px;margin-right:8px;display:inline-block"></span> Menghitung...`;
          }
          formRef.submit();
        }
      });
    });
  }

  // ─── SweetAlert2 Luxury Styles (injected) ───────────────
  const swalStyle = document.createElement('style');
  swalStyle.textContent = `
    .swal-luxury {
      border-radius: 8px !important;
      padding: 36px 32px 28px !important;
      font-family: 'DM Sans', sans-serif !important;
      border: 1px solid #E8E4DC !important;
      box-shadow: 0 20px 60px rgba(0,0,0,0.12) !important;
      background: #FDFCF9 !important;
      max-width: 440px !important;
    }
    .swal-luxury-title {
      font-family: 'Cormorant Garamond', serif !important;
      font-size: 1.4rem !important;
      font-weight: 600 !important;
      color: #1A1A1A !important;
      letter-spacing: -0.01em !important;
      padding: 0 0 12px !important;
    }
    .swal-luxury-body {
      color: #6A6560 !important;
      font-size: 13.5px !important;
      line-height: 1.7 !important;
      padding-bottom: 4px !important;
    }
    .swal2-icon.swal2-warning {
      border-color: #C5900A !important;
      color: #C5900A !important;
    }
    .swal2-icon.swal2-question {
      border-color: #B8964E !important;
      color: #B8964E !important;
    }
    .swal-actions {
      gap: 8px !important;
      margin-top: 24px !important;
      justify-content: flex-end !important;
    }
    .swal-btn-confirm {
      background: #111111 !important;
      color: #D4B67A !important;
      border: 1px solid transparent !important;
      font-family: 'DM Sans', sans-serif !important;
      font-size: 13px !important;
      font-weight: 500 !important;
      padding: 9px 20px !important;
      border-radius: 4px !important;
      cursor: pointer !important;
      transition: background 0.15s ease !important;
      letter-spacing: 0.02em !important;
    }
    .swal-btn-confirm:hover {
      background: #222 !important;
      color: #B8964E !important;
    }
    .swal-btn-cancel {
      background: transparent !important;
      color: #6A6560 !important;
      border: 1px solid #D5CEBF !important;
      font-family: 'DM Sans', sans-serif !important;
      font-size: 13px !important;
      font-weight: 400 !important;
      padding: 9px 20px !important;
      border-radius: 4px !important;
      cursor: pointer !important;
      transition: all 0.15s ease !important;
    }
    .swal-btn-cancel:hover {
      border-color: #B8B0A0 !important;
      color: #1A1A1A !important;
    }
  `;
  document.head.appendChild(swalStyle);

  // ─── Topbar scroll shadow ────────────────────────────────
  const topbar = document.querySelector('.topbar');
  if (topbar) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 4) {
        topbar.style.boxShadow = '0 2px 16px rgba(0,0,0,0.07)';
      } else {
        topbar.style.boxShadow = '0 1px 0 #E8E4DC';
      }
    }, { passive: true });
  }

  // ─── Number counter animation for stat cards ─────────────
  function animateCounter(el, target, decimals = 0) {
    const duration = 800;
    const start    = performance.now();

    function update(now) {
      const elapsed = Math.min((now - start) / duration, 1);
      const eased   = 1 - Math.pow(1 - elapsed, 3); // ease-out cubic
      const value   = eased * target;
      el.textContent = decimals > 0
        ? value.toFixed(decimals)
        : Math.round(value).toLocaleString('id-ID');
      if (elapsed < 1) requestAnimationFrame(update);
    }

    requestAnimationFrame(update);
  }

  // Observe stat values and animate on first view
  const statObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      const el  = entry.target;
      const raw = el.dataset.statValue;
      if (!raw) return;
      const target   = parseFloat(raw);
      const decimals = raw.includes('.') ? raw.split('.')[1].length : 0;
      animateCounter(el, target, decimals);
      statObserver.unobserve(el);
    });
  }, { threshold: 0.3 });

  document.querySelectorAll('[data-stat-value]').forEach(el => statObserver.observe(el));

  // ─── Auto-close sidebar when nav link clicked (mobile) ──
  document.querySelectorAll('#sidebar ul li a').forEach(link => {
    link.addEventListener('click', () => {
      if (isMobile()) closeSidebar();
    });
  });

  // ─── Form – Input focus label raise ─────────────────────
  document.querySelectorAll('.form-control, .form-select').forEach(input => {
    // Add subtle ring on focus
    input.addEventListener('focus', function () {
      this.closest('.mb-3, .col-md-6, .col-md-4, .col-md-8')
        ?.querySelector('.form-label')
        ?.style.setProperty('color', 'var(--gold-deep)');
    });
    input.addEventListener('blur', function () {
      this.closest('.mb-3, .col-md-6, .col-md-4, .col-md-8')
        ?.querySelector('.form-label')
        ?.style.removeProperty('color');
    });
  });

  // ─── Table row click ripple (subtle) ─────────────────────
  document.querySelectorAll('.table-glass tbody tr').forEach(row => {
    row.style.cursor = 'default';
  });

  // ─── Smooth page transition on nav links ─────────────────
  document.querySelectorAll('a[href]:not([href^="#"]):not([href^="javascript"]):not([download]):not([target])').forEach(link => {
    if (link.hostname === location.hostname) {
      link.addEventListener('click', function (e) {
        // Don't intercept form actions or external
        if (this.closest('form')) return;
        if (loader) loader.classList.remove('loaded');
      });
    }
  });

  // ─── Bootstrap modal accessibility ───────────────────────
  document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('shown.bs.modal', () => {
      modal.querySelector('input, select, textarea')?.focus();
    });
  });

})();