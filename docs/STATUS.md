# Status Kerja

Diperbarui: 28 Desember 2026

## Selesai
Semua ada di branch masing-masing dan bertumpuk berurutan. Belum ada yang masuk `main`. Menunggu jonjon mengecek.

| Versi | Branch | Isi |
|---|---|---|
| v0.1 | `persiapan-awal` | Persiapan (FR-P35: AC-P35.1 sampai AC-P35.3) |
| v0.2 | `fitur/tampilan` | Tampilan baru (FR-P34) |
| v0.3 | `fitur/akun` | Akun, login, hak akses, pencatat aktivitas (FR-P01, P02, P05, P06, P07) |

- AC-P34.3: daftar, detail, dan login sudah dicek di 360, 768, 1280 px pada dua mode. Profil dan dashboard di Fase 2.

## Sedang dikerjakan
- v0.4 Pengaman login (FR-P03, P04)

## Pertanyaan atau tugas untuk jonjon
- Tag belum ada di GitHub: push tag dari sesi cloud ditolak (403). Perlu di-push jonjon. `v0.0-awal` ada di commit `46cc63e`.

## Langkah berikutnya
- Fase 1 selesai setelah v0.4. Fase 2 menunggu jonjon.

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
- Shield memakai tabel `akun`. Tabel `users` lama tetap utuh sebagai cadangan.
- `login_attempts` di PRD digantikan `auth_logins`, dan `remember_tokens` digantikan `auth_remember_tokens`, keduanya bawaan Shield.
- Role lama yang tidak dikenal menjadi `mahasiswa`, yaitu hak paling kecil.
