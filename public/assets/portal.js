/* portal.js | JS minimal. Semua halaman tetap terbaca tanpa skrip,
   skrip hanya menambah: drawer menu, toggle favorit, tab, dialog hapus, galat form. */
(() => {
  'use strict';

  /* 0. Tema terang/gelap. Awal: pilihan tersimpan, atau pengaturan sistem. Tombol: [data-tema] dengan aria-pressed. */
  const akar = document.documentElement;
  const mqGelap = matchMedia('(prefers-color-scheme: dark)');
  const gelap = () => (akar.dataset.theme || (mqGelap.matches ? 'dark' : 'light')) === 'dark';
  const sinkron = () => document.querySelectorAll('[data-tema]').forEach(b => b.setAttribute('aria-pressed', String(gelap())));
  document.querySelectorAll('[data-tema]').forEach(b => b.addEventListener('click', () => {
    const baru = gelap() ? 'light' : 'dark';
    akar.dataset.theme = baru;
    try { localStorage.setItem('portal-tema', baru); } catch (_) {}
    sinkron();
  }));
  mqGelap.addEventListener('change', sinkron);
  sinkron();

  /* 1. Drawer menu HP. Isi dikloning dari <nav data-nav>. Memakai <dialog> modal. */
  const navSumber = document.querySelector('[data-nav]');
  const pembuka = document.querySelectorAll('[data-drawer-open]');
  if (navSumber && pembuka.length) {
    const dlg = document.createElement('dialog');
    dlg.className = 'drawer';
    dlg.setAttribute('aria-label', 'Menu utama');
    dlg.innerHTML = '<div class="drawer-sheet"><button type="button" class="hamburger drawer-tutup" aria-label="Tutup menu" autofocus>' +
      '<svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg></button></div>';
    const sheet = dlg.firstElementChild;
    const salinan = navSumber.cloneNode(true);
    salinan.removeAttribute('data-nav');
    salinan.classList.remove('nav-links', 'sidebar');
    salinan.querySelectorAll('.nav-links').forEach(u => u.classList.remove('nav-links'));   // daftar tampil di drawer
    salinan.style.display = 'block';
    sheet.append(salinan);
    document.body.append(dlg);
    const tutup = () => dlg.close();
    pembuka.forEach(b => {
      b.setAttribute('aria-controls', 'drawer-menu');
      b.setAttribute('aria-expanded', 'false');
      b.addEventListener('click', () => { dlg.showModal(); b.setAttribute('aria-expanded', 'true'); });
    });
    dlg.id = 'drawer-menu';
    dlg.addEventListener('close', () => pembuka.forEach(b => b.setAttribute('aria-expanded', 'false')));
    sheet.querySelector('.drawer-tutup').addEventListener('click', tutup);
    dlg.addEventListener('click', e => { if (e.target === dlg) tutup(); });   // klik area gelap
    // Layar dilebarkan: drawer tidak perlu lagi
    matchMedia('(min-width: 900px)').addEventListener('change', e => { if (e.matches && dlg.open) tutup(); });
  }

  /* 2. Toggle favorit (aria-pressed). Di aplikasi nyata ini mengirim POST lalu mengubah state. */
  document.addEventListener('click', e => {
    const f = e.target.closest('.fav');
    if (!f || f.form) return; // Di dalam form, server yang mengubah keadaannya.
    const on = f.getAttribute('aria-pressed') !== 'true';
    f.setAttribute('aria-pressed', String(on));
    const t = f.querySelector('[data-teks]');
    if (t) t.textContent = on ? 'Tersimpan' : 'Simpan';
  });

  /* 3. Tab. Pilihan mengikuti fokus, panah kiri/kanan, Home/End. */
  document.querySelectorAll('[data-tabs]').forEach(grup => {
    const tabs = [...grup.querySelectorAll('[role="tab"]')];
    const panel = t => document.getElementById(t.dataset.panel);
    const pilih = (tab, fokus) => {
      tabs.forEach(t => {
        const aktif = t === tab;
        t.setAttribute('aria-selected', String(aktif));
        t.tabIndex = aktif ? 0 : -1;
        const p = panel(t);
        if (p) { p.hidden = !aktif; }
      });
      if (fokus) tab.focus();
    };
    tabs.forEach((t, i) => {
      t.addEventListener('click', () => pilih(t));
      t.addEventListener('keydown', e => {
        const k = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 }[e.key];
        if (k === undefined) return;
        e.preventDefault();
        pilih(tabs[(k + tabs.length) % tabs.length], true);
      });
    });
  });

  /* 4. Dialog konfirmasi hapus: tombol [data-dialog="id"] membuka dialog modal. */
  document.querySelectorAll('[data-dialog]').forEach(b => {
    b.addEventListener('click', () => {
      const d = document.getElementById(b.dataset.dialog);
      if (!d) return;
      const sasaran = d.querySelector('[data-sasaran]');
      if (sasaran && b.dataset.nama) sasaran.textContent = b.dataset.nama;
      if (b.dataset.aksi) d.querySelector('form').action = b.dataset.aksi;
      d.showModal();
    });
  });
  document.querySelectorAll('dialog.dialog').forEach(d => {
    d.addEventListener('click', e => { if (e.target === d) d.close(); });
  });

  /* Atur foto profil: input[data-potong] membuka dialog untuk menggeser dan memperbesar, lalu isinya diganti hasil potongan.
     Tanpa skrip, foto tetap terkirim apa adanya. */
  document.querySelectorAll('input[data-potong]').forEach(input => {
    const d = document.createElement('dialog');
    d.className = 'dialog potong';
    d.setAttribute('aria-labelledby', 'potong-j');
    d.innerHTML = '<h2 id="potong-j">Atur foto</h2><p id="potong-p">Geser fotonya sampai wajahmu pas di lingkaran.</p>' +
      '<button type="button" class="potong-bidang" aria-label="Posisi foto. Geser dengan tombol panah." autofocus><img alt="" draggable="false"></button>' +
      '<label for="potong-z">Perbesar</label><input id="potong-z" type="range" min="1" max="4" step="0.01">' +
      '<div class="dialog-aksi"><button type="button" class="btn btn-tenang">Batal</button><button type="button" class="btn">' + input.dataset.potong + '</button></div>';
    document.body.append(d);
    const bidang = d.querySelector('.potong-bidang');
    const img = d.querySelector('img');
    const zum = d.querySelector('input');
    const [batal, pakai] = d.querySelectorAll('.dialog-aksi button');
    let x, y, awal, siap = false;                       // x, y: titik foto yang ada di tengah lingkaran
    const skala = () => bidang.clientWidth / Math.min(img.naturalWidth, img.naturalHeight) * zum.value;
    const gambar = () => {
      const k = skala(), t = bidang.clientWidth / 2;
      const jepit = (v, maks) => Math.max(t / k, Math.min(v, maks - t / k));   // foto selalu menutup lingkaran
      x = jepit(x, img.naturalWidth);
      y = jepit(y, img.naturalHeight);
      img.style.width = img.naturalWidth * k + 'px';
      img.style.translate = `${t - x * k}px ${t - y * k}px`;
    };
    const geser = (dx, dy) => { x -= dx / skala(); y -= dy / skala(); gambar(); };
    const teruskan = () => { siap = true; input.dispatchEvent(new Event('change', { bubbles: true })); siap = false; };

    // Terdaftar sebelum pemeriksaan ukuran, jadi foto HP di atas 2 MB masih bisa dipilih lalu dikecilkan di sini.
    input.addEventListener('change', e => {
      if (siap) return;
      input.parentElement.querySelector('.potong-hasil')?.remove();
      if (!input.files[0]) return;
      e.stopImmediatePropagation();
      URL.revokeObjectURL(img.src);
      img.src = URL.createObjectURL(input.files[0]);
      img.decode().then(() => {
        d.returnValue = '';
        d.showModal();
        zum.value = 1;
        x = img.naturalWidth / 2;
        y = img.naturalHeight / 2;
        gambar();
      }, teruskan);                                     // bukan gambar: server dan pemeriksaan biasa yang menolak
    });
    bidang.addEventListener('pointerdown', e => { if (e.button === 0) { bidang.setPointerCapture(e.pointerId); awal = [e.clientX, e.clientY]; } });
    bidang.addEventListener('pointermove', e => {
      if (!e.isPrimary || !bidang.hasPointerCapture(e.pointerId)) return;
      geser(e.clientX - awal[0], e.clientY - awal[1]);
      awal = [e.clientX, e.clientY];
    });
    bidang.addEventListener('keydown', e => {
      const arah = { ArrowLeft: [-15, 0], ArrowRight: [15, 0], ArrowUp: [0, -15], ArrowDown: [0, 15] }[e.key];
      if (arah) { e.preventDefault(); geser(...arah); }
    });
    bidang.addEventListener('wheel', e => { e.preventDefault(); zum.value = +zum.value - Math.sign(e.deltaY) * .1; gambar(); }, { passive: false });
    zum.addEventListener('input', gambar);
    addEventListener('resize', () => { if (d.open) gambar(); });
    batal.addEventListener('click', () => d.close());
    d.addEventListener('close', () => { if (!d.returnValue) { input.value = ''; teruskan(); } });
    pakai.addEventListener('click', () => {
      const sisi = bidang.clientWidth / skala();
      const kanvas = Object.assign(document.createElement('canvas'), { width: 800, height: 800 });
      const c = kanvas.getContext('2d');
      c.fillStyle = '#F3F5F8';                          // bagian transparan, sama dengan PengolahGambar
      c.fillRect(0, 0, 800, 800);
      c.drawImage(img, x - sisi / 2, y - sisi / 2, sisi, sisi, 0, 0, 800, 800);
      kanvas.toBlob(isi => {
        const berkas = new DataTransfer();
        berkas.items.add(new File([isi], 'foto-profil.jpg', { type: 'image/jpeg' }));
        input.files = berkas.files;
        d.close('pakai');
        teruskan();
        if ('kirim' in input.dataset) { input.form.requestSubmit(); return; }
        input.insertAdjacentHTML('beforebegin', '<img class="avatar avatar-besar potong-hasil" alt="Foto yang akan dipakai">');
        input.previousElementSibling.src = kanvas.toDataURL('image/jpeg');
      }, 'image/jpeg', .9);
    });
  });

  /* Batas unggah dicek sebelum dikirim, karena server PHP membuang kiriman yang terlalu besar tanpa pesan. */
  document.querySelectorAll('input[data-maks-satu]').forEach(el => {
    el.addEventListener('change', () => {
      const { maksSatu, maksJumlah, maksTotal } = el.dataset;
      const ukuran = [...el.files].map(f => f.size);
      const total = ukuran.reduce((a, b) => a + b, 0);
      el.setCustomValidity(
        ukuran.some(u => u > maksSatu) ? `Ada foto yang lebih dari ${maksSatu / 1048576} MB. Pilih foto yang lebih kecil.`
          : maksJumlah && ukuran.length > maksJumlah ? `Pilih paling banyak ${maksJumlah} foto.`
          : +maksTotal && total > maksTotal * .95 ? 'Ukuran semua foto terlalu besar. Unggah sebagian dulu.' : '');
      el.reportValidity();
    });
  });

  /* 5. Galat form: aria-invalid selaras dengan :user-invalid, satu live region sopan. */
  const live = document.createElement('div');
  live.setAttribute('role', 'status');
  live.className = 'sr-only';
  document.body.append(live);
  document.querySelectorAll('form[data-validasi]').forEach(form => {
    form.noValidate = true;
    const campur = (el, pesan) => {
      const id = el.dataset.error;
      const invalid = el.matches(':user-invalid');
      el.setAttribute('aria-invalid', String(invalid));
      if (id) {
        const lama = (el.getAttribute('aria-describedby') || '').split(' ').filter(x => x && x !== id);
        if (invalid) lama.push(id);
        lama.length ? el.setAttribute('aria-describedby', lama.join(' ')) : el.removeAttribute('aria-describedby');
      }
      if (invalid && pesan) setTimeout(() => { live.textContent = pesan; }, 300);
    };
    const pesanDari = el => { const e = document.getElementById(el.dataset.error); return e ? e.textContent.trim() : ''; };
    form.querySelectorAll('input, select, textarea').forEach(el => {
      el.setAttribute('aria-invalid', 'false');
      ['blur', 'change', 'input', 'invalid'].forEach(ev => el.addEventListener(ev, () => campur(el, ev === 'blur' ? pesanDari(el) : '')));
    });
    // Tanggal yang harus berurutan: [data-setelah="id"] tidak menerima waktu sebelum isian itu.
    form.querySelectorAll('[data-setelah]').forEach(el => {
      const awal = document.getElementById(el.dataset.setelah);
      const batasi = () => { el.min = awal.value; };
      awal.addEventListener('input', batasi);
      batasi();
    });
    form.addEventListener('submit', e => {
      if (form.checkValidity()) return;
      e.preventDefault();
      form.querySelectorAll(':invalid').forEach(el => { el.dispatchEvent(new Event('blur')); });
      // Setelah submit gagal, :user-invalid belum tentu aktif; tandai manual
      const pertama = form.querySelector(':invalid');
      form.querySelectorAll(':invalid').forEach(el => {
        el.setAttribute('aria-invalid', 'true');
        el.classList.add('sudah-dicoba');
        const id = el.dataset.error; if (id) el.setAttribute('aria-describedby', id);
      });
      pertama && pertama.focus();
    });
  });
})();
