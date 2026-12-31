# Status Kerja

Diperbarui: 31 Desember 2026

## Selesai
Fase 1 lengkap. v0.1 sampai v0.4 sudah ada di `main` (v0.4 digabung 28 Desember 2026 setelah "oke" jonjon).

| Versi | Branch | Isi |
|---|---|---|
| v0.1 | `persiapan-awal` | Persiapan (FR-P35: AC-P35.1 sampai AC-P35.3) |
| v0.2 | `fitur/tampilan` | Tampilan baru (FR-P34) |
| v0.3 | `fitur/akun` | Akun, login, hak akses, pencatat aktivitas (FR-P01, P02, P05, P06, P07) |
| v0.4 | `fitur/pengaman-login` | Kunci bertahap, batas IP, "Ingat saya" (FR-P03, P04) |

Fase 2 lengkap. v0.5 sampai v1.0.1 digabung ke `main` 28 Desember 2026 setelah "ok" jonjon:

| Versi | Branch | Isi |
|---|---|---|
| v0.5 | `fitur/data-kegiatan` | Data kegiatan, kategori, status, statistik (FR-P11 sampai P14, P33) |
| v0.6 | `fitur/poster` | Poster, daftar publik, detail (FR-P15 sampai P17) |
| v0.7 | `fitur/pendaftaran` | Daftar, batal, favorit, Kegiatan Saya, pendaftar (FR-P18 sampai P21, P29) |
| v1.0 | `fitur/akun-dashboard` | Akun staf, mahasiswa, profil, dashboard, polesan (FR-P08 sampai P10, P22) |

- AC-P34.3: daftar, detail, login, profil, dan dashboard sudah dicek di 360, 768, 1280 px pada dua mode.
- Migrasi sudah berhasil di Laragon jonjon. Unggah poster di sana belum dilaporkan hasilnya.
- v1.0.1 (branch yang sama): migrasi tahan terhadap kolom `kegiatan` yang ditambah manual. Ditemukan jonjon di Laragon.

Fase 3 lengkap. v1.1 sampai v1.4 digabung ke `main` 28 Desember 2026 setelah "oke" jonjon:

| Versi | Branch | Isi |
|---|---|---|
| v1.1 | `fitur/sertifikat` | Tandai hadir, sertifikat PDF (FR-P26, P27) |
| v1.2 | `fitur/dokumentasi` | Narasumber, galeri, catatan acara (FR-P23 sampai P25) |
| v1.3 | `fitur/laporan` | Laporan PDF, rekap, riwayat, CSV (FR-P28, P30) |
| v1.4 | `fitur/log-aktivitas` | Log aktivitas, pemeriksaan pemantau (FR-P31, P32) |

v1.5 `fitur/desain-baru`: tampilan baru, tempat poster 3:4, foto kampus, kotak statistik per hari (FR-P34, P33, P22, P15). Digabung ke `main` 28 Desember 2026 setelah "ok" jonjon. Dicek otomatis di Chromium pada 360, 768, 1280 px dan dua mode. Belum dicek di Firefox, Safari, dan HP sungguhan.

v1.6 `fitur/perlu-dikerjakan`: bagian "Perlu dikerjakan" di dashboard admin (FR-P22). Digabung jonjon ke `main` 28 Desember 2026.

v1.7 `claude/relaxed-carson-8hsomn`: hapus foto dan poster (FR-P15). Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon. Belum dicek di Firefox, Safari, dan HP sungguhan.
- Tombol "Hapus poster" di halaman Ganti poster, untuk admin dan superadmin.
- Browser tidak lagi menyimpan gambar unggahan setahun, jadi gambar yang dihapus tidak bisa dibuka lagi dari alamat lamanya (`public/uploads/.htaccess`). Salinan yang terlanjur tersimpan sebelum versi ini hilang setelah riwayat browser dibersihkan.
- Dicoba di Apache dan Chromium: poster, foto narasumber, dokumentasi, dan foto kampus hilang dari halaman, folder, dan alamat lamanya. Halaman poster dicek di 360, 768, 1280 px dan dua mode.

v1.8 `claude/relaxed-carson-8hsomn`: tanggal pendaftaran dibuka (FR-P11, FR-P12, FR-P18). Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon.
- Urutan wajib: pendaftaran dibuka, lalu ditutup (harus setelahnya), lalu acara mulai, lalu acara selesai. Dicek di form dan di server.
- Tanggal dibuka boleh kosong, artinya langsung dibuka setelah terbit. Kegiatan lama tidak berubah.
- Status baru "Segera": sudah terlihat mahasiswa, tetapi belum bisa didaftari.
- Perlu `php spark migrate` (kolom baru `buka_daftar`). Cadangkan database dulu.
- Dicek di Chromium pada 360, 768, 1280 px dan dua mode.

v1.9 `claude/relaxed-carson-8hsomn`: masuk dengan NIM (FR-P02, FR-P03). Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon.
- Mahasiswa bisa masuk dengan NIM atau email. Staf tetap memakai email. Tidak perlu migrasi.
- NIM dan email dari akun yang sama berbagi hitungan gagal login, jadi kunci bertahap tidak bisa diakali.
- Akun lama tanpa NIM, termasuk Mahasiswa Demo, hanya bisa masuk dengan email.
- 3 poster lama di `public/uploads/kegiatan/` dihapus dari Git setelah disetujui jonjon.

v1.10 `claude/relaxed-carson-8hsomn`: akun pengunjung luar dan statistik batang (FR-P01, P09, P10, P16, P18, P26, P29, P33). Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon. Perlu `php spark migrate`.
- Dua jenis akun peserta. Mahasiswa: NIM dan prodi (TI, SI, MI). Pengunjung luar: asal, tanpa NIM. Nomor telepon diisi di profil dan boleh kosong.
- Role baru `pengunjung`, permintaan jonjon. Ini mengubah AC-P18.5: pengunjung boleh mendaftar, tetapi hanya di kegiatan untuk "Mahasiswa dan pengunjung luar". Admin wajib memilih peserta di form kegiatan. Semua kegiatan lama khusus mahasiswa sampai diubah.
- Saringan "Terbuka untuk umum" di daftar kegiatan, untuk semua orang termasuk yang belum login (FR-P16).
- Menu "Mahasiswa" untuk admin menjadi "Peserta", berisi kedua jenis akun. Nomor telepon hanya terlihat admin dan pemiliknya.
- Tombol "Tandai semua hadir", cari pendaftar, dan petunjuk lupa kata sandi. Yang sudah ditandai tidak hadir tidak ikut berubah.
- Statistik memakai grafik batang per bulan dan per kategori, mengganti kotak hijau dan jingga (permintaan jonjon, mengubah tampilan AC-P33.1). Tamu hanya melihat angka dan nama kategori.
- NIM tidak dicocokkan dengan data kampus, jadi orang luar masih bisa mengaku mahasiswa dengan NIM karangan. Admin bisa menonaktifkannya.
- Dicek di Chromium pada 360, 768, 1280 px dan dua mode.

v1.11 `claude/relaxed-carson-8hsomn`: ubah data peserta lewat persetujuan admin (FR-P09, FR-P10, FR-P22). Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon. Perlu `php spark migrate` (tabel baru `pengajuan_data`).
- Nama, NIM, dan prodi peserta terkunci setelah akun dibuat. Perubahannya diajukan dengan alasan, lalu disetujui atau ditolak admin. Permintaan jonjon, mengubah FR-P10.
- Peserta bebas mengubah telepon. Email bisa diganti sendiri dengan kata sandi. Pengunjung luar juga bebas mengubah asal, tetapi namanya terkunci. Staf tetap bisa mengubah namanya sendiri.
- Pengajuan yang menunggu tidak bisa ditimpa, hanya dibatalkan. Yang tersimpan hanya pengajuan terakhir tiap akun. Keputusan admin masuk log aktivitas.
- Akun lama tanpa NIM atau prodi mengisinya lewat pengajuan yang sama.
- Email baru tidak diverifikasi, karena portal tidak mengirim email.
- Dicek di Chromium pada 360, 768, 1280 px dan dua mode.

v1.12 `claude/relaxed-carson-8hsomn`: laporan PDF disusun ulang (FR-P28). Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon. Tidak perlu migrasi.
- Laporan PDF disusun ulang: kop, ringkasan, detail acara dengan poster, tema dan deskripsi, alur waktu, narasumber, kehadiran, catatan, dokumentasi. Ada nomor halaman dan keterangan foto.
- Foto di PDF tetap memakai versi kecil 400 px, dua per baris, maksimal 12. Contoh 12 foto dan poster: 4 halaman, sekitar 340 KB, jadi dalam 0,2 detik di server uji.
- Huruf PDF memakai Helvetica supaya ringan. Karakter yang tidak ada di sana memakai DejaVu Sans.
- "Alur waktu" berasal dari tanggal pendaftaran dan acara. Belum ada isian khusus untuk susunan acara.

v1.13 `claude/jolly-einstein-4f2yto` (FR-P01, P08, P09, P10, P30, P34). Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon. Perlu `php spark migrate` (kolom baru `akun.foto`).
- Foto profil untuk semua role, boleh kosong, bisa diisi saat daftar atau di Profil. Setelah memilih foto, posisinya bisa digeser dan diperbesar supaya pas di lingkaran. Berkas di `writable/uploads/profil/`, hanya terlihat pemilik, admin, dan superadmin. Pemantau tidak.
- Akun staf: superadmin mengetik kata sandinya. Staf tetap wajib menggantinya saat pertama masuk (AC-P08.6). Tombol Reset sandi tetap memakai kata sandi acak.
- Foto kampus menjadi latar halaman masuk dan buat akun, dan punya menu sendiri. Tepinya boleh terpotong di sana saja.
- CSV: keterangan di atas tabel, nomor, tanggal berbahasa Indonesia, lokasi, persentase kehadiran, dan baris total. NIM yang mirip angka tetap utuh di Excel.
- Warna mode gelap diganti ke biru malam, di commit terpisah supaya mudah dibatalkan.
- Tes tidak lagi menghapus `public/uploads` yang asli kalau database tes bermasalah.
- Dicek di Chromium pada 360, 768, 1280 px dan dua mode. Belum dicek di Excel, Firefox, Safari, dan HP sungguhan.

v1.13.1 `claude/jolly-einstein-4f2yto`: foto kampus tidak buram lagi. Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon. Tidak perlu migrasi.
- Unggahan foto kampus maksimal 5 MB, atau mengikuti batas `php.ini` jika lebih kecil. Unggahan lain tetap 2 MB.
- Disimpan selebar 2560 px, dulu 1400 px dan 250 KB. Foto lama harus diunggah ulang.

v1.13.2 `claude/jolly-einstein-4f2yto`: Keluar menjadi tombol berikon di semua menu, menempel di bawah menu staf, dan ada di halaman Profil pada HP. Digabung ke `main` 28 Desember 2026 setelah "oke" jonjon. Tidak perlu migrasi.

v2.0 `claude/blissful-maxwell-ydxr9x`: keamanan dan penataan ulang (FR-P03, P05, P10, P17, P20, P21, P22, P24, P27, P34). Digabung ke `main` 29 Desember 2026 setelah "ok" jonjon. Perlu `composer install` dan `php spark migrate` (kolom baru `kegiatan.bersertifikat` dan `akun.alamat`), lalu `php spark db:seed MahasiswaSeeder`.
- Akun (FR-P01, P02, P10, P22, permintaan jonjon): mahasiswa berasal dari data kampus dan masuk dengan NIM. Form daftar hanya untuk pengunjung luar. Pengajuan ubah data v1.11 dicopot. Tabel `pengajuan_data` tidak dihapus.
- Mahasiswa tanpa email: kolom email Shield diisi NIM huruf kecil. Tampilkan email lewat `email_akun()`.
- Keamanan: toolbar debug mati, halaman error tidak menampilkan `.env`, `.htaccess` menutup folder proyek, sesi lain keluar setelah ganti sandi, tebakan sandi di Profil dibatasi, ada header CSP. Karena CSP, skrip di dalam halaman tidak jalan; semua JavaScript harus di berkas `public/assets/`.
- Tampilan: halaman masuk, Profil tiga bagian (Data diri, Kontak, Kata sandi), detail seperti laporan, dashboard, menu samping berkelompok, tombol Tutup, foto membesar, Favorit di Kegiatan saya.
- Sertifikat menjadi pilihan per kegiatan. Kegiatan lama: tidak ada, kecuali yang sertifikatnya sudah pernah diterbitkan.
- Semua tes lulus. `.htaccess` dicoba di Apache Linux. Tampilan dicek di Chromium pada 360, 768, 1280 px dan dua mode. Belum dicek di Laragon, Firefox, Safari, dan HP sungguhan.

v2.0.1 `alat/graphify`: peta proyek graphify untuk membantu Claude mencari kode. Digabung ke `main` 30 Desember 2026 setelah "oke" jonjon. Fitur portal tidak berubah, tidak perlu migrasi.

v2.0.2 `alat/graphify-hemat`: graphify hanya dipakai untuk logika, tidak untuk tampilan, dan pengingat otomatisnya dicabut. Digabung ke `main` 30 Desember 2026 setelah "oke" jonjon. Tidak perlu migrasi.

## Sedang dikerjakan
v2.0.3 `claude/great-cannon-7dddxy`: graphify dicopot dan file yang tidak dipakai dihapus untuk pengumpulan ke dosen. Menunggu "oke" jonjon. Fitur portal tidak berubah, tidak perlu migrasi.

## Pertanyaan atau tugas untuk jonjon
- Kata sandi admin lama di riwayat Git sudah tidak dipakai akun mana pun di laptop jonjon (dicek 30 Desember 2026). Komputer lain yang memasang portal ini perlu mengganti `seed.demo.password` sendiri.
- Sebelum portal dipasang di internet: `CI_ENVIRONMENT = production` dan HTTPS. Email pengunjung luar belum diverifikasi.
- Kata sandi awal semua mahasiswa sama. Yang tahu kata sandi itu bisa masuk ke akun yang belum pernah dipakai, jadi sebelum memakai data asli perlu kata sandi awal yang berbeda tiap orang.
- Akun mahasiswa hasil daftar sendiri sebelum v2.0 tetap ada. Nonaktifkan yang tidak dikenal lewat menu Peserta.
- Belum ada role dosen. Dosen memakai akun staf atau pengunjung luar. Kalau perlu role sendiri, tentukan dulu haknya.
- CSV tidak bisa menyimpan warna atau lebar kolom. Kalau mau, rekap bisa dibuat juga sebagai berkas Excel (.xlsx).

## Langkah berikutnya
- Menunggu laporan tim setelah mencoba v2.0. Saran: berhenti menambah fitur dan fokus tes sampai demo.
- Tag v1.10 dan seterusnya dibuat dan didorong dari laptop jonjon, karena dari sesi cloud ditolak (403).

## Keputusan jonjon, 28 Desember 2026
- NIM: huruf dan angka, 8 sampai 20 karakter, otomatis huruf besar. Email bebas, labelnya "Email".
- Role `admin` tetap. `viewer` menjadi `mahasiswa`. `superadmin` dibuat lewat seeder.
- Semua akun sekarang hanya percobaan. Kata sandi demo boleh diganti lewat `.env`.
- Gagal login selalu menampilkan: "NIM, email, atau kata sandi salah. Kalau sudah beberapa kali gagal, tunggu sebentar lalu coba lagi". Percobaan selama terkunci ditolak dan tidak menambah hukuman.
- Kotak "Ingat saya" terlihat semua orang dengan tulisan khusus mahasiswa. Untuk staf diabaikan server.
- Fase 1 dibagi menjadi v0.1 sampai v0.4. Target demo 30 Januari 2027.

## Keputusan Fase 2
- Kegiatan lama menjadi draft sampai dilengkapi admin. Pemantau tidak melihat draft.
- Mahasiswa yang batal boleh daftar lagi selama masih dibuka dan ada kuota.
- Admin mereset kata sandi mahasiswa, superadmin mereset kata sandi staf. Kata sandi sementara wajib diganti saat masuk.
- Semua dikerjakan di branch, satu per versi. Jonjon mengecek di akhir.

## Keputusan Fase 3
- Sertifikat format standar tanpa logo dan tanda tangan. Sejak v2.0 hanya untuk kegiatan yang memilih "Ada", dan tersedia setelah kegiatan selesai dan peserta hadir. Batal hadir mencabut sertifikat, hadir lagi memakai nomor yang sama.
- Laporan boleh diunduh sebelum selesai dengan tanda DRAF. CSV peserta tanpa email.

## Pilihan teknis
- Nomor sertifikat (`PKK/tahun/kegiatan/urut`) dibuat saat unduhan pertama. Kehadiran ditandai satu per satu atau sekaligus.
- CSV dipisah titik koma supaya rapi di Excel berbahasa Indonesia.
- Catatan acara terlihat oleh semua yang sudah masuk. Kolom `urutan` narasumber tidak dibuat, urutannya menurut waktu ditambah.
- Ringkasan mahasiswa ada di Kegiatan Saya. Alamat `/dashboard` untuk mahasiswa diarahkan ke sana.
- Kata sandi superadmin tidak bisa direset dari Akun staf, dan akun superadmin hanya dibuat lewat seeder.
- Satu unggahan poster menghasilkan ukuran kartu (400 px) dan flyer (1200 px).
- Setelah daftar akun, mahasiswa diarahkan ke halaman login.
- Shield memakai tabel `akun`. Tabel `users` lama tetap utuh sebagai cadangan.
- `login_attempts` di PRD digantikan `auth_logins`, dan `remember_tokens` digantikan `auth_remember_tokens`, keduanya bawaan Shield.
- Catatan percobaan login disimpan 8 hari, bukan 24 jam seperti PRD, karena kunci bertahap perlu melihat kegagalan beberapa hari ke belakang.
- Role lama yang tidak dikenal menjadi `mahasiswa`, yaitu hak paling kecil.
