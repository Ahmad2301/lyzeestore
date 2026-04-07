// adminlte-fix.js
document.addEventListener('DOMContentLoaded', function () {
  // Jika ada tombol dengan data-widget="pushmenu" manfaatkan API pushMenu AdminLTE jika tersedia
  var pushBtn = document.querySelector('[data-widget="pushmenu"]');
  if (pushBtn) {
    pushBtn.addEventListener('click', function (e) {
      e.preventDefault();
      var body = document.body;
      // Toggle class yang umum dipakai AdminLTE
      body.classList.toggle('sidebar-collapse');
      body.classList.toggle('sidebar-open');
      // Pastikan main-sidebar ditampilkan kalau ada toggle
      var sidebar = document.querySelector('.main-sidebar');
      if (sidebar) sidebar.style.display = sidebar.style.display === 'none' ? '' : 'block';
    });
  }

  // Jika AdminLTE pushMenu API ada (v3), coba pakai
  try {
    if (window.$ && typeof $.AdminLTE !== 'undefined' && $.AdminLTE.pushMenu) {
      // nothing to change; AdminLTE should handle it
    }
  } catch (err) {
    console.warn('AdminLTE pushMenu API unavailable, fallback toggle used.');
  }
});
