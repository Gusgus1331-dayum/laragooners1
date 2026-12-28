# Status Kerja

Diperbarui: 28 Desember 2026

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

## Sedang dikerjakan
v1.5 tampilan baru di branch `fitur/desain-baru`. Baru contoh dan catatan, **aplikasi belum diubah**.
- Acuan: `docs/desain/contoh-d.html`, buka di browser. D adalah arah yang dipilih. Halaman C hanya sumber ide grafik kotak.
- Halaman tenang (abu dingin, font Funnel Display dan Funnel Sans dari npm `@fontsource-variable`, disimpan lokal). Warna hanya dari poster.
- Kegiatan tanpa poster mendapat gambar yang dihitung dari judul dan kategori: Seminar medan aliran, Lomba ubin Truchet, Pelatihan quadtree, Kunjungan garis kontur. Judul sama harus selalu menghasilkan gambar sama. Kodenya ada di fungsi `gambar()`. Poster unggahan admin tetap dipakai.
- Belum dirancang: kategori buatan admin di luar empat itu, halaman staf, login, profil, Kegiatan Saya, dan warna PDF.
- Fitur, rute, dan data tidak berubah.

## Pertanyaan atau tugas untuk jonjon
- Apakah grafik kotak dari contoh C ditaruh di halaman Statistik? (saran: ya)

## Langkah berikutnya
- Terapkan desain D ke seluruh halaman, tes, lalu minta jonjon mengecek. Unggah foto dan unduh PDF sudah jalan di Laragon jonjon.
- Tag v1.1 sampai v1.4 di-push jonjon dari laptop, karena push tag dari sesi cloud ditolak (403).

## Keputusan jonjon, 28 Desember 2026
- NIM: huruf dan angka, 8 sampai 20 karakter, otomatis huruf besar. Email bebas, labelnya "Email".
- Role `admin` tetap. `viewer` menjadi `mahasiswa`. `superadmin` dibuat lewat seeder.
- Semua akun sekarang hanya percobaan. Kata sandi demo boleh diganti lewat `.env`.
- Gagal login selalu menampilkan: "Email atau kata sandi salah. Kalau sudah beberapa kali gagal, tunggu sebentar lalu coba lagi". Percobaan selama terkunci ditolak dan tidak menambah hukuman.
- Kotak "Ingat saya" terlihat semua orang dengan tulisan khusus mahasiswa. Untuk staf diabaikan server.
- Fase 1 dibagi menjadi v0.1 sampai v0.4. Target demo 30 Januari 2027.

## Keputusan Fase 2
- Kegiatan lama menjadi draft sampai dilengkapi admin. Pemantau tidak melihat draft.
- Mahasiswa yang batal boleh daftar lagi selama masih dibuka dan ada kuota.
- Admin mereset kata sandi mahasiswa, superadmin mereset kata sandi staf. Kata sandi sementara wajib diganti saat masuk.
- Semua dikerjakan di branch, satu per versi. Jonjon mengecek di akhir.

## Keputusan Fase 3
- Sertifikat format standar tanpa logo dan tanda tangan, tersedia otomatis setelah kegiatan selesai dan peserta hadir. Batal hadir mencabut sertifikat, hadir lagi memakai nomor yang sama.
- Laporan boleh diunduh sebelum selesai dengan tanda DRAF. CSV peserta tanpa email.

## Pilihan teknis
- Nomor sertifikat (`PKK/tahun/kegiatan/urut`) dibuat saat unduhan pertama. Kehadiran ditandai satu per satu.
- CSV dipisah titik koma supaya rapi di Excel berbahasa Indonesia.
- Catatan acara terlihat oleh semua yang sudah masuk. Kolom `urutan` narasumber tidak dibuat, urutannya menurut waktu ditambah.
- Ringkasan mahasiswa ada di Kegiatan Saya. Alamat `/dashboard` untuk mahasiswa diarahkan ke sana.
- Kata sandi superadmin tidak bisa direset dari Akun staf, dan akun superadmin hanya dibuat lewat seeder.
- Satu unggahan poster menghasilkan ukuran kartu (400 px) dan flyer (1200 px).
- Poster lama di `public/uploads/kegiatan/` tetap dibaca dan tidak dihapus, karena berkasnya ada di Git.
- Setelah daftar akun, mahasiswa diarahkan ke halaman login.
- Shield memakai tabel `akun`. Tabel `users` lama tetap utuh sebagai cadangan.
- `login_attempts` di PRD digantikan `auth_logins`, dan `remember_tokens` digantikan `auth_remember_tokens`, keduanya bawaan Shield.
- Catatan percobaan login disimpan 8 hari, bukan 24 jam seperti PRD, karena kunci bertahap perlu melihat kegagalan beberapa hari ke belakang.
- Role lama yang tidak dikenal menjadi `mahasiswa`, yaitu hak paling kecil.
