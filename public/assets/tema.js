/* Dipasang di <head> tanpa defer, supaya warna yang dipilih sudah terpasang sebelum halaman tampil. */
try { const t = localStorage.getItem('portal-tema'); if (t) document.documentElement.dataset.theme = t; } catch (_) {}
