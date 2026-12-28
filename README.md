# Portal Kegiatan Kampus

Portal kegiatan kampus STMIK Palangka Raya. Dibuat dengan CodeIgniter 4.7, PHP 8.2+, dan MySQL. Berjalan di komputer sendiri lewat Laragon.

Semua perintah di bawah diketik di **Terminal Laragon**, di dalam folder proyek.

## Memasang pertama kali

1. Buka Laragon, klik **Start All**.
2. Ambil proyek:

   ```bash
   cd C:\laragon\www
   git clone https://github.com/Gusgus1331-dayum/laragooners1.git
   cd laragooners1
   composer install
   ```

3. Buat file pengaturan:

   ```bash
   copy .env.example .env
   ```

4. Buka `.env` dengan Notepad, lalu isi:
   - `database.default.username` dan `database.tests.username`: di Laragon biasanya `root`.
   - Kedua `password` database: di Laragon biasanya dikosongkan.
   - `seed.demo.password`: pilih sendiri kata sandi untuk akun demo.
5. Siapkan database dan akun demo:

   ```bash
   php spark db:create db_portal_kampus
   php spark db:create db_portal_test
   php spark migrate
   php spark db:seed DemoUsersSeeder
   php spark db:seed KegiatanSeeder
   ```

   Jalankan `KegiatanSeeder` sekali saja. Kalau diulang, contoh kegiatannya jadi dobel.
6. Jalankan portal, lalu buka <http://localhost:8080>:

   ```bash
   php spark serve
   ```

Akun demo: `admin@kelas.test` (admin) dan `viewer@kelas.test` (mahasiswa). Kata sandinya yang kamu isi di `.env`.

## Memperbarui ke versi terbaru

1. Baca `CHANGELOG.md` di GitHub. Di sana tertulis kalau ada langkah tambahan.
2. Jalankan:

   ```bash
   git pull
   composer install
   ```

3. Jalankan `php spark migrate` hanya jika CHANGELOG memintanya. Cadangkan database dulu.

## Mengetes otomatis

```bash
composer test
```

Tes memakai `db_portal_test`, yang isinya dihapus setiap kali tes berjalan. Jangan menyimpan data penting di sana.

## Melaporkan bug

Kirim ke jonjon dengan isi berikut:

- **Versi**: angka paling atas di `CHANGELOG.md`.
- **Halaman**: alamat yang dibuka.
- **Akun**: admin, mahasiswa, atau tanpa login.
- **Langkah**: apa yang diklik, berurutan.
- **Yang terjadi** dan **yang seharusnya terjadi**.
- **Tangkapan layar**, plus ukuran layar (HP atau laptop) dan mode terang atau gelap.

Jangan mengirim kata sandi atau isi file `.env`.

## Dokumen

- `docs/STATUS.md`: posisi kerja terakhir
- `docs/PRD-Portal-Kegiatan-Kampus.MD`: fitur dan aturan
- `docs/desain/desain.md`: aturan tampilan
