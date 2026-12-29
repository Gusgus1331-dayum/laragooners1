# Aturan Desain, Portal Kegiatan Kampus

Berlaku sejak v1.5. Sumber kebenaran: `public/assets/portal.css`. `contoh-d.html` adalah titik awalnya, tetapi gambar dari kode sudah tidak dipakai.

Halaman contoh lain di folder ini (`index.html`, `kegiatan.html`, `portal.css`, dan seterusnya) adalah desain rak buku sebelum v1.5. Simpan sebagai arsip, jangan disalin.

## Prinsip

1. Latar abu dingin dan teks gelap. Tidak ada bayangan atau gradasi.
2. Warna kuat dipakai di tempat yang berarti: tombol, kategori kegiatan, sidebar staf, status, dan grafik statistik.
3. Satu kategori satu warna. `warna_kategori()` memberi kelas `.warna-*` yang berisi `--pekat` (bidang), `--terang` (teks), dan `--sorot` (tombol).
4. Judul besar dengan Funnel Display, isi dengan Funnel Sans. Hanya huruf latin, lisensi OFL ada di folder font.

## Token

| Token | Terang | Gelap | Untuk |
|---|---|---|---|
| `--latar` | `#E3E6EB` | `#10152A` | Halaman |
| `--muka` | `#F3F5F8` | `#1A2140` | Input, dialog, menu geser |
| `--tinta` | `#1C212B` | `#E9ECF7` | Teks |
| `--redup` | `#4C5361` | `#AAB3D0` | Teks sekunder |
| `--aksi` | `#2A45D0` | `#8FA8FF` | Tombol utama, pilihan aktif, angka penting |
| `--sisi` | `#17256B` | `#0A0E1F` | Sidebar staf |
| `--kepala` | `#17256B` | `#2A3768` | Kepala tabel |
| `--pilih` | `#F9FAFB` | `#2A3768` | Menu aktif di sidebar, teksnya `--di-pilih` |
| `--di-aksi` | `#F9FAFB` | `#0D1226` | Teks di atas tombol berisi |
| `--garis` | tinta 12% | tinta 15% | Garis pemisah |
| `--batas` | `#6F7684` | `#7E88AC` | Tepi input dan tombol, minimal 3:1 |
| `--ok`, `--warn`, `--bad` | | | Lencana, pesan, tombol hapus |
| `--grafik` | `#257A49` | `#3F9665` | Batang di halaman Statistik saja |

Nilai gelap ditulis dua kali di `portal.css` (ikut sistem dan dipaksa tombol). Keduanya harus sama. Warna PDF ada di `app/Views/pdf/_warna.php`.

## Poster dan foto

- Portal tidak membuat gambar sendiri. Tampilkan poster lewat `gambar_kegiatan($item, $alt, kecil: true)`. Tanpa poster, helper memberi tempat kosong `.slot` berukuran 3:4.
- Poster dan foto unggahan tidak pernah dipotong. Di daftar, poster utuh di dalam bingkai 3:4.
- Foto profil lewat `foto_profil()`. Selalu bulat. Pemiliknya mengatur sendiri bagian yang tampil lewat dialog "Atur foto" (`input[data-potong]`), jadi foto ini boleh terpotong. Tanpa foto memakai huruf awal nama. Hanya terlihat pemilik dan admin.
- Foto kampus tampil di panel samping halaman masuk dan buat akun, di atas daftar kegiatan yang masih dibuka. Tepinya boleh terpotong di sana saja. Tidak tampil di dashboard (v2.0).
- Foto kampus lewat `foto_kampus($alt)`. Satu berkas di `public/uploads/kampus/`, lebar maksimal 2560 px, sekitar 1 MB, supaya tajam saat memenuhi layar. Unggahannya maksimal 5 MB.
- Di daftar, poster hanya hiasan karena judulnya sudah tertulis. Di detail wajib ada `$alt`.

## Komponen

| Komponen | Kelas | Catatan |
|---|---|---|
| Keluar | `partials/keluar`, `.keluar` | Selalu tombol berikon, bukan teks menu. Menempel di bawah menu staf. Di HP juga ada di halaman Profil |
| Kegiatan utama | `.utama` | Bidang warna kategori, satu tombol besar |
| Panel pendaftaran | `.panel` di `kegiatan/detail.php` | Angka kursi, batang terisi, batas daftar, tombol |
| Baris kegiatan | `.jalur` di `kegiatan/_kartu.php` | Blok tanggal berwarna kategori, isi, gambar. Seluruh baris bisa diklik, tombol di dalamnya tetap terpisah |
| Pencarian | `.alat` | Kategori berupa tautan yang membawa saringan lain |
| Tombol | `.btn`, `.btn-tenang`, `.btn-bahaya`, `.btn-kecil` | Satu tombol utama per bagian. Tombol kedua memakai warna muda. Hapus, batal, dan nonaktif merah, selalu lewat dialog. Ikon dari `ikon()`, selalu dengan tulisan |
| Status | `.badge-*` | Titik berbeda bentuk dan teks, bukan warna saja |
| Panel samping masuk | `auth/_samping`, `.samping`, `.agenda` | Foto kampus dan tiga kegiatan yang masih dibuka. Di HP pindah ke bawah form |
| Tutup | `partials/tutup`, `[data-tutup]` | Di kanan atas halaman turunan. Kembali ke halaman sebelumnya, atau ke induknya |
| Lembar laporan | `.lembar`, `.lembar-bagian` | Judul bagian di kiri, isi di kanan. Dipakai di detail kegiatan dan Profil |
| Lihat besar | `[data-lihat]`, `[data-galeri]` | Foto dibuka utuh di dialog. Dalam galeri ada tombol sebelumnya dan berikutnya |
| Tab halaman | `.tablist` berisi tautan | Kegiatan saya dan Profil. Tiap tab punya alamat sendiri |
| Tombol tema | `partials/tombol_tema` | Menulis mode tujuan, bukan mode sekarang |
| Tabel staf | `.tabel-bungkus > table` | Kepala biru tua, baris berselang warna. Setiap `td` wajib punya `data-label`, karena di layar sempit berubah jadi baris bertumpuk |
| Angka | `.statistik > .stat` | Rata tengah, kotak sama lebar |
| Form | `.field`, `.galat`, `data-validasi` | Label selalu terlihat, galat menyebut cara memperbaiki |
| Grafik batang | `.batang`, `.batang-datar` | Angka selalu tertulis di setiap batang |

## Cek sebelum selesai

- 360, 768, 1280 px, terang dan gelap, tanpa geser samping.
- Kontras teks minimal 4,5:1. Fokus keyboard terlihat.
- `prefers-reduced-motion` mematikan animasi.
