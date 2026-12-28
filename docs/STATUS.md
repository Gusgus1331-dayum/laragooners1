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

Fase 2 menunggu dicek, branch bertumpuk berurutan dan belum masuk `main`:

| Versi | Branch | Isi |
|---|---|---|
| v0.5 | `fitur/data-kegiatan` | Data kegiatan, kategori, status, statistik (FR-P11 sampai P14, P33) |
| v0.6 | `fitur/poster` | Poster, daftar publik, detail (FR-P15 sampai P17) |
| v0.7 | `fitur/pendaftaran` | Daftar, batal, favorit, Kegiatan Saya, pendaftar (FR-P18 sampai P21, P29) |
| v1.0 | `fitur/akun-dashboard` | Akun staf, mahasiswa, profil, dashboard, polesan (FR-P08 sampai P10, P22) |

- AC-P34.3: daftar, detail, login, profil, dan dashboard sudah dicek di 360, 768, 1280 px pada dua mode.
- Belum dicek: Laragon di Windows, termasuk dukungan WebP (jika tidak ada, poster disimpan sebagai JPEG).
- v1.0.1 (branch yang sama): migrasi tahan terhadap kolom `kegiatan` yang ditambah manual. Ditemukan jonjon di Laragon.

## Sedang dikerjakan
- Tidak ada. Menunggu jonjon mencoba Fase 2 dan menulis "oke".

## Pertanyaan atau tugas untuk jonjon
- Coba Fase 2 dari branch `fitur/akun-dashboard`, karena branch itu berisi semua versi.
- Tag `v0.1` sampai `v0.4` belum ada di GitHub: push tag dari sesi cloud ditolak (403), jadi perlu di-push jonjon. Commit-nya: `938c4b8`, `7c68235`, `33eb8e5`, `eaa2f80`.

## Langkah berikutnya
- Setelah "oke": gabungkan ke `main`, buat tag v0.5 sampai v1.0. Fase 3 menunggu jonjon.

## Keputusan jonjon, 28 Desember 2026
- NIM: huruf dan angka, 8 sampai 20 karakter, otomatis huruf besar. Email bebas, labelnya "Email".
- Role `admin` tetap. `viewer` menjadi `mahasiswa`. `superadmin` dibuat lewat seeder.
- Semua akun sekarang hanya percobaan. Kata sandi demo boleh diganti lewat `.env`.
- Gagal login selalu menampilkan: "Email atau kata sandi salah. Kalau sudah beberapa kali gagal, tunggu sebentar lalu coba lagi". Percobaan selama terkunci ditolak dan tidak menambah hukuman.
- Kotak "Ingat saya" terlihat semua orang dengan tulisan khusus mahasiswa. Untuk staf diabaikan server.
- Ditunda ke Fase 2: pemindahan kategori (sebagian AC-P35.4), serta cek halaman profil dan dashboard (sebagian AC-P34.3). Selama Fase 1 semua role masuk ke `/kegiatan`.
- Fase 1 dibagi menjadi v0.1 sampai v0.4. Target demo 30 Januari 2027.

## Keputusan Fase 2
- Kegiatan lama menjadi draft sampai dilengkapi admin. Pemantau tidak melihat draft.
- Mahasiswa yang batal boleh daftar lagi selama masih dibuka dan ada kuota.
- Admin mereset kata sandi mahasiswa, superadmin mereset kata sandi staf. Kata sandi sementara wajib diganti saat masuk.
- Semua dikerjakan di branch, satu per versi. Jonjon mengecek di akhir.

## Pilihan teknis
- Ringkasan mahasiswa ada di Kegiatan Saya. Alamat `/dashboard` untuk mahasiswa diarahkan ke sana.
- Kata sandi superadmin tidak bisa direset dari Akun staf, dan akun superadmin hanya dibuat lewat seeder.
- Satu unggahan poster menghasilkan ukuran kartu (400 px) dan flyer (1200 px).
- Poster lama di `public/uploads/kegiatan/` tetap dibaca dan tidak dihapus, karena berkasnya ada di Git.
- Setelah daftar akun, mahasiswa diarahkan ke halaman login.
- Shield memakai tabel `akun`. Tabel `users` lama tetap utuh sebagai cadangan.
- `login_attempts` di PRD digantikan `auth_logins`, dan `remember_tokens` digantikan `auth_remember_tokens`, keduanya bawaan Shield.
- Catatan percobaan login disimpan 8 hari, bukan 24 jam seperti PRD, karena kunci bertahap perlu melihat kegagalan beberapa hari ke belakang.
- Role lama yang tidak dikenal menjadi `mahasiswa`, yaitu hak paling kecil.
