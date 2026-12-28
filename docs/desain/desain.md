# Aturan Desain, Portal Kegiatan Kampus

Berlaku sejak v1.5. Acuan visual: `contoh-d.html` halaman D (C hanya untuk kotak statistik). Sumber kebenaran: `public/assets/portal.css` dan `public/assets/seni.js`.

Halaman contoh lain di folder ini (`index.html`, `kegiatan.html`, `portal.css`, dan seterusnya) adalah desain rak buku sebelum v1.5. Simpan sebagai arsip, jangan disalin.

## Prinsip

1. Halaman tenang: abu dingin, teks gelap, garis tipis. Tidak ada kotak kartu, bayangan, atau gradasi.
2. Warna datang dari gambar kegiatan. Warna lain hanya untuk status dan kotak statistik.
3. Judul besar dengan Funnel Display, isi dengan Funnel Sans. Hanya huruf latin, lisensi OFL ada di folder font.

## Token

| Token | Terang | Gelap | Untuk |
|---|---|---|---|
| `--latar` | `#EEF0F3` | `#1A1D24` | Halaman |
| `--muka` | `#F9FAFB` | `#242831` | Input, dialog, menu geser |
| `--tinta` | `#15181F` | `#ECEEF3` | Teks, tombol utama, garis aktif |
| `--redup` | `#565D6B` | `#A9B0BE` | Teks sekunder |
| `--garis` | tinta 12% | tinta 15% | Garis pemisah |
| `--batas` | `#7A808D` | `#868D9B` | Tepi input dan tombol, minimal 3:1 |
| `--ok`, `--warn`, `--bad` | | | Lencana, pesan, tombol hapus |
| `--k0` sampai `--k4`, `--akan` | | | Kotak statistik saja |

Nilai gelap ditulis dua kali di `portal.css` (ikut sistem dan dipaksa tombol). Keduanya harus sama. Warna PDF ada di `app/Views/pdf/_warna.php`.

## Gambar kegiatan

- Tampilkan lewat helper `gambar_kegiatan($item, $rasio, $alt, kecil: true)`. Helper memilih poster unggahan dulu, baru canvas.
- Seminar: medan aliran. Lomba: ubin Truchet. Pelatihan: quadtree. Kunjungan: garis kontur. Kategori lain memakai salah satu algoritma itu dengan palet lain, dipilih dari namanya.
- Poster dan foto unggahan tidak pernah dipotong. Di daftar, tingginya dibatasi dan rasionya mengikuti berkas asli.
- Rasio gambar dari judul: beranda 4/3, detail 4/5, baris daftar 15/4, form dan login 1/1.
- Di daftar gambar hanya hiasan (`aria-hidden`), karena judulnya sudah tertulis. Di detail wajib ada `$alt`.

## Komponen

| Komponen | Kelas | Catatan |
|---|---|---|
| Baris kegiatan | `.jalur` di `kegiatan/_kartu.php` | Tanggal, isi, gambar. Seluruh baris bisa diklik, tombol di dalamnya tetap terpisah |
| Pencarian | `.alat` | Kategori berupa tautan yang membawa saringan lain |
| Tombol | `.btn`, `.btn-tenang`, `.btn-bahaya`, `.btn-kecil` | Hapus selalu lewat dialog |
| Status | `.badge-*` | Titik berbeda bentuk dan teks, bukan warna saja |
| Tabel staf | `.tabel-bungkus > table` | Setiap `td` wajib punya `data-label`, karena di layar sempit berubah jadi baris bertumpuk |
| Angka | `.statistik > .stat` | |
| Form | `.field`, `.galat`, `data-validasi` | Label selalu terlihat, galat menyebut cara memperbaiki |
| Kotak per hari | `.graf` | Selalu ditemani tabel berisi data yang sama |

## Cek sebelum selesai

- 360, 768, 1280 px, terang dan gelap, tanpa geser samping.
- Kontras teks minimal 4,5:1. Fokus keyboard terlihat.
- Efek gambar melebar hanya di perangkat yang punya hover. `prefers-reduced-motion` mematikan animasi.
