# Status Kerja

Diperbarui: 28 Desember 2026

## Selesai
- v0.1 Persiapan (FR-P35) di branch `persiapan-awal`. Menunggu "oke" jonjon.
- AC-P35.1, AC-P35.2, dan AC-P35.3 terpenuhi dan dites. AC-P35.4 ditunda (lihat di bawah).

## Sedang dikerjakan
- Tidak ada.

## Pertanyaan atau tugas untuk jonjon
- Tag `v0.0-awal` belum ada di GitHub: push tag dari sesi cloud ditolak (403). Perlu dibuat jonjon di commit `46cc63e` sebelum ada yang digabung ke `main`.

## Langkah berikutnya
1. v0.2 Tampilan baru (FR-P34)
2. v0.3 Akun dan hak akses dengan Shield (FR-P01, P02, P05, P06, P07), termasuk `viewer` menjadi `mahasiswa` dan pencatat aktivitas
3. v0.4 Pengaman login (FR-P03, P04)

## Keputusan jonjon, 28 Desember 2026
- NIM: huruf dan angka, 8 sampai 20 karakter, otomatis huruf besar. Email bebas, labelnya "Email".
- Role `admin` tetap. `viewer` menjadi `mahasiswa`. `superadmin` dibuat lewat seeder.
- Semua akun sekarang hanya percobaan. Kata sandi demo boleh diganti lewat `.env`.
- Gagal login selalu menampilkan: "Email atau kata sandi salah. Kalau sudah beberapa kali gagal, tunggu sebentar lalu coba lagi". Percobaan selama terkunci ditolak dan tidak menambah hukuman.
- Kotak "Ingat saya" terlihat semua orang dengan tulisan khusus mahasiswa. Untuk staf diabaikan server.
- Ditunda ke Fase 2: pemindahan kategori (sebagian AC-P35.4), serta cek halaman profil dan dashboard (sebagian AC-P34.3). Selama Fase 1 semua role masuk ke `/kegiatan`.
- Fase 1 dibagi menjadi v0.1 sampai v0.4. Target demo 30 Januari 2027.

## Pilihan teknis
- Setelah daftar akun, mahasiswa diarahkan ke halaman login.
- Shield memakai tabel dengan nama lain. Tabel `users` lama tetap utuh sebagai cadangan.
