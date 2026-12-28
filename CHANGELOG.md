# Catatan Versi

## Calon v0.1 (belum dirilis)

Persiapan proyek. Tampilan belum berubah.

**Yang perlu dilakukan tim:** isi pengaturan database di `.env` (lihat README), karena sekarang tidak lagi tertulis di kode. Buat `db_portal_test` jika ingin menjalankan tes. Tidak perlu `php spark migrate`.

### Ditambah
- Panduan memasang, memperbarui, dan melaporkan bug di README.
- Contoh pengaturan di `.env.example`.
- Dokumen PRD, desain, dan status kerja di folder `docs/`.
- Tes otomatis untuk fondasi, dengan database terpisah.

### Diubah
- Alamat utama portal langsung membuka daftar kegiatan.
- Jam portal memakai WIB.
- Kata sandi akun demo diambil dari `.env`. Menjalankan `php spark db:seed DemoUsersSeeder` mengganti kata sandi akun demo yang sudah ada.

### Diperbaiki
- Tes tidak bisa lagi memakai database kerja karena salah pengaturan.
- `composer test` tidak lagi dianggap gagal di komputer tanpa alat pengukur cakupan kode.

### Dihapus
- File latihan (Profile, Sapa, Praktikum OOP, Produk) dan halaman sambutan bawaan CodeIgniter.
