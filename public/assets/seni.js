/* seni.js | Gambar kegiatan yang dihitung dari judul dan kategori. Judul dan kategori sama selalu menghasilkan gambar sama.
   Dipakai <canvas class="seni" data-judul data-kategori data-rasio="4/3">. Asalnya docs/desain/contoh-d.html. */
(() => {
  'use strict';

  /* Satu algoritma dan satu palet per kategori. */
  const BAWAAN = {
    seminar:   ['aliran',   ['#17256B', '#3F63E0', '#9DBBFF', '#F4EAD5', '#FF6B4A']],
    lomba:     ['truchet',  ['#E8481F', '#FFB99D', '#2B1230', '#FFE3D4', '#8A1F4E']],
    pelatihan: ['quadtree', ['#0D473F', '#2FA37F', '#BFE8CA', '#F3D24A', '#0A2A2C']],
    kunjungan: ['kontur',   ['#35254F', '#B48ADB', '#F0BE4C', '#EBDDF5', '#D5588A']],
  };
  /* Kategori buatan admin memilih algoritma dan salah satu palet ini dari namanya, jadi tetap sama setiap kali. */
  const PALET_LAIN = [
    ['#0F3D4C', '#2C8FA8', '#A9DDE3', '#F6E7C8', '#F0803C'],
    ['#4A1530', '#C93F6B', '#F6B3BF', '#F7E6D2', '#E9A62B'],
    ['#2C3A14', '#7C9A2E', '#D3E08F', '#F5EFD9', '#D9552B'],
    ['#3B2412', '#B5692B', '#F0C48A', '#F8EAD6', '#2E8C86'],
  ];

  const hash = s => {
    let h = 2166136261;
    for (let i = 0; i < s.length; i++) h = Math.imul(h ^ s.charCodeAt(i), 16777619);
    return h >>> 0;
  };

  /* Angka acak berbibit (mulberry32): bibit sama, urutan angka sama. */
  const acak = teks => {
    let h = hash(teks);
    return () => {
      h = h + 0x6D2B79F5 | 0;
      let t = Math.imul(h ^ h >>> 15, 1 | h);
      t = t + Math.imul(t ^ t >>> 7, 61 | t) ^ t;
      return ((t ^ t >>> 14) >>> 0) / 4294967296;
    };
  };

  /* Derau halus dua dimensi, nilainya 0 sampai 1. */
  const buatDerau = R => {
    const kisi = Array.from({ length: 4096 }, R);
    const titik = (x, y) => kisi[(x & 63) + (y & 63) * 64];
    const halus = t => t * t * (3 - 2 * t);
    return (x, y) => {
      const a = Math.floor(x), b = Math.floor(y), u = halus(x - a), w = halus(y - b);
      return (titik(a, b) * (1 - u) + titik(a + 1, b) * u) * (1 - w) + (titik(a, b + 1) * (1 - u) + titik(a + 1, b + 1) * u) * w;
    };
  };

  const LUKIS = {
    /* Garis mengikuti medan aliran, tidak boleh bertabrakan. */
    aliran(x, W, H, U, R, derau, p) {
      x.fillStyle = p[0];
      x.fillRect(0, 0, W, H);
      x.lineCap = 'round';
      const z = 1.6 + R() * 1.6, putar = R() * 6.28, geser = R() * 40;
      const lebar = Math.ceil(W / 8), tinggi = Math.ceil(H / 8), isi = new Uint16Array(lebar * tinggi);
      for (let i = 1; i <= 2600; i++) {
        let X = R() * W, Y = R() * H;
        const tebal = 6 + R() * R() * 26, jejak = [];
        for (let s = 0; s < 90; s++) {
          if (X < 0 || Y < 0 || X >= W || Y >= H || isi[(X >> 3) + (Y >> 3) * lebar]) break;
          jejak.push([X, Y]);
          const arah = putar + derau(geser + X / U * z, Y / U * z) * 7;
          X += Math.cos(arah) * 7;
          Y += Math.sin(arah) * 7;
        }
        if (jejak.length < 9) continue;
        const m = tebal / 8 / 1.55 + 1 | 0;
        for (const [X, Y] of jejak) for (let dy = -m; dy <= m; dy++) for (let dx = -m; dx <= m; dx++) {
          const gx = (X >> 3) + dx, gy = (Y >> 3) + dy;
          if (gx >= 0 && gy >= 0 && gx < lebar && gy < tinggi) isi[gx + gy * lebar] = i;
        }
        x.strokeStyle = R() < .1 ? p[4] : p[1 + (R() * 3 | 0)];
        x.lineWidth = tebal;
        x.beginPath();
        jejak.forEach(([X, Y], n) => n ? x.lineTo(X, Y) : x.moveTo(X, Y));
        x.stroke();
      }
    },

    /* Ubin Truchet: busur di dua pojok ubin, diputar acak. */
    truchet(x, W, H, U, R, derau, p) {
      const s = Math.ceil(U / (5 + (R() * 3 | 0)));
      const warna = [p[2], p[3], p[4], p[1]];
      x.fillStyle = p[0];
      x.fillRect(0, 0, W, H);
      for (let i = 0; i < W / s; i++) for (let l = 0; l < H / s; l++) {
        x.save();
        x.beginPath();
        x.rect(i * s, l * s, s, s);
        x.clip();
        x.translate(i * s + s / 2, l * s + s / 2);
        x.rotate((R() * 4 | 0) * Math.PI / 2);
        for (const c of [-s / 2, s / 2]) [.84, .67, .5, .33].forEach((e, n) => {
          x.fillStyle = warna[n];
          x.beginPath();
          x.arc(c, c, e * s, 0, 7);
          x.fill();
        });
        x.restore();
      }
    },

    /* Quadtree: kotak dibagi empat berulang, tiap kotak diisi bentuk sederhana. */
    quadtree(x, W, H, U, R, derau, p) {
      const bagi = (X, Y, w, h, d) => {
        if (d > 0 && (d > 3 || R() < .72)) {
          w /= 2; h /= 2;
          bagi(X, Y, w, h, d - 1); bagi(X + w, Y, w, h, d - 1);
          bagi(X, Y + h, w, h, d - 1); bagi(X + w, Y + h, w, h, d - 1);
          return;
        }
        const u = [...p];
        for (let i = 4; i; i--) { const m = R() * (i + 1) | 0; [u[i], u[m]] = [u[m], u[i]]; }
        const jenis = R() * 5 | 0, q = R() * 4 | 0, cx = X + (q & 1) * w, cy = Y + (q >> 1) * h;
        x.save();
        x.beginPath();
        x.rect(X, Y, w + .6, h + .6);
        x.clip();
        x.fillStyle = u[0];
        x.fillRect(X, Y, w + 1, h + 1);
        x.fillStyle = u[1];
        if (jenis < 2) {
          x.beginPath(); x.ellipse(cx, cy, w, h, 0, 0, 7); x.fill();
          x.fillStyle = u[2];
          x.beginPath(); x.ellipse(cx, cy, w * .5, h * .5, 0, 0, 7); x.fill();
        } else if (jenis === 2) {
          for (let i = 0; i < 4; i++) x.fillRect(X, Y + h * i / 4, w + 1, h / 8);
        } else if (jenis === 3) {
          x.beginPath(); x.moveTo(X, Y); x.lineTo(X + w, Y + (q & 1 ? h : 0)); x.lineTo(X + (q & 1 ? 0 : w), Y + h); x.fill();
        }
        x.restore();
      };
      const s = Math.min(W, H);
      for (let i = 0; i < W / s; i++) for (let l = 0; l < H / s; l++) bagi(i * s, l * s, s, s, 3);
    },

    /* Garis kontur: ketinggian derau dibagi menjadi pita warna. */
    kontur(x, W, H, U, R, derau, p) {
      const data = x.createImageData(W, H), z = 2.4 + R() * 1.6;
      const rgb = p.map(c => [1, 3, 5].map(i => parseInt(c.slice(i, i + 2), 16)));
      const pita = [0, 0, 1, 4, 1, 3, 2, 3, 1, 4, 0, 0];
      for (let Y = 0; Y < H; Y++) for (let X = 0; X < W; X++) {
        const v = derau(X / U * z, Y / U * z) * .75 + derau(9 + X / U * z * 2, Y / U * z * 2) * .25;
        const [r, g, b] = rgb[pita[(v * 22 | 0) % 12]], n = (X + Y * W) * 4;
        data.data[n] = r; data.data[n + 1] = g; data.data[n + 2] = b; data.data[n + 3] = 255;
      }
      x.putImageData(data, 0, 0);
    },
  };

  const lukis = c => {
    const kategori = c.dataset.kategori.trim().toLowerCase();
    const h = hash(kategori), jenis = Object.keys(LUKIS);
    const [algoritma, palet] = Object.hasOwn(BAWAAN, kategori) ? BAWAAN[kategori] : [jenis[h % 4], PALET_LAIN[(h >>> 8) % 4]];
    const [a, b] = c.dataset.rasio.split('/');
    const W = c.width = 1000, H = c.height = Math.round(W * b / a);
    // Bibitnya sama dengan contoh-d.html, termasuk awalan huruf besar pada nama kategori.
    const R = acak(c.dataset.judul.trim().toLowerCase() + kategori.charAt(0).toUpperCase() + kategori.slice(1));
    const derau = buatDerau(R);
    LUKIS[algoritma](c.getContext('2d'), W, H, Math.sqrt(W * H), R, derau, palet);
  };

  document.querySelectorAll('canvas.seni').forEach(lukis);

  /* Form kegiatan: gambar ikut berubah saat judul atau kategori diganti. */
  const contoh = document.querySelector('canvas[data-pratinjau]');
  if (contoh) {
    const judul = document.getElementById('judul'), kategori = document.getElementById('kategori_id');
    let tunggu;
    const segarkan = () => {
      contoh.dataset.judul = judul.value;
      contoh.dataset.kategori = kategori.value ? kategori.selectedOptions[0].text : '';
      lukis(contoh);
    };
    judul.addEventListener('input', () => { clearTimeout(tunggu); tunggu = setTimeout(segarkan, 150); });
    kategori.addEventListener('change', segarkan);
    segarkan();
  }
})();
