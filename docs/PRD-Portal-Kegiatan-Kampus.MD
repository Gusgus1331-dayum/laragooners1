# PRD — Portal Kegiatan Kampus

| Item | Isi |
|---|---|
| Versi | 1.0 (draf untuk ditinjau) |
| Tanggal | 19 Desember 2026 |
| Proyek | Mata kuliah Pemrograman Framework, STMIK Palangka Raya |
| Tim | 4 orang (semua memakai Laragon dengan versi yang sama) |
| Pengambil keputusan | jonjon (seluruh keputusan K-01 s.d. K-24 pada Lampiran A berasal dari sesi tanya jawab 19 Desember 2026) |
| Status repo | Sudah ada di GitHub. Anggota lain akan ditambahkan sebagai kolaborator. |

## 0. Cara Membaca Dokumen

**Label.**
- **Fakta (kode)**: diperiksa langsung dari isi repo pada 19 Desember 2026.
- **Keputusan (K-xx)**: dipilih pengambil keputusan, tercatat di Lampiran A.
- **Asumsi (AP-xx)**: usulan penyusun yang belum terbukti atau belum disetujui. Daftar di Lampiran B. Semua asumsi dapat diubah.

**ID.** Dokumen Analisis Kebutuhan v1.0 tidak tersedia di sesi ini, jadi ID di PRD ini memakai akhiran `P` supaya tidak bertabrakan dengan ID yang sudah ada (FR, NFR, US, AC, A-xx, N-xx). Pemetaan ke ID lama dikerjakan di sesi tahap ngoding.

| ID | Arti |
|---|---|
| K-xx | Keputusan pengambil keputusan |
| AP-xx | Asumsi PRD |
| TK-xx | Temuan kode repo |
| US-Pxx | Cerita pengguna |
| FR-Pxx / NFR-Pxx | Kebutuhan fungsional / non-fungsional |
| AC-Pxx.n | Kriteria penerimaan milik FR-Pxx |

**Prioritas.** Must = wajib untuk demo. Should = dikerjakan jika waktu cukup. Could = opsional.

**Aturan traceability.** Setiap tiket, kode, dan tes wajib mencantumkan FR/NFR dan AC yang dipenuhi. Satu tiket = satu fitur utuh (database, controller, tampilan, tes).

**Privasi dokumen.** Tidak ada nama atau NIM individu di dokumen ini.

---

## 1. Ringkasan Eksekutif

Portal Kegiatan Kampus adalah aplikasi web berbasis CodeIgniter 4 untuk mengelola kegiatan kampus. Mahasiswa menjelajahi kegiatan lewat kartu poster, mendaftar, menyimpan favorit, dan mengunduh sertifikat. Admin mengelola kegiatan, pendaftar, kehadiran, dokumentasi, dan laporan. Superadmin mengelola akun staf dan melihat jejak aktivitas. Pemantau melihat rekap tanpa bisa mengubah apa pun.

**Fakta (kode)**: repo saat ini baru memiliki login/logout (sesi dan bcrypt), role `admin` dan `viewer`, CRUD kegiatan khusus admin, pencarian judul, statistik per kategori, upload satu foto per kegiatan, dan CSRF di setiap rute POST. Tampilan masih HTML polos tanpa CSS. Belum ada pendaftaran akun, pendaftaran kegiatan, kuota yang ditegakkan, favorit, profil, laporan, sertifikat, rekap, audit log, atau pembatasan percobaan login.

**Nilai utama.** Satu sumber data kegiatan yang diisi admin sekali, lalu dipakai ulang otomatis untuk halaman detail, laporan PDF, rekap, dan sertifikat. Data pribadi dijaga ketat dengan pembagian akses per role.

**Tujuan MVP.** Dalam kisaran 6 minggu (asumsi AP-13) tim 4 orang menghasilkan demo utuh Fase 1 dan Fase 2 (fondasi dan fungsi inti). Fase 3 (dokumen dan pengawasan) dikerjakan sesuai sisa waktu dan menjadi bagian yang dipotong lebih dulu bila waktu mepet (K-23).

---

## 2. Misi

**Pernyataan misi.** Memudahkan mahasiswa menemukan dan mengikuti kegiatan kampus, serta menghilangkan kerja ganda admin dalam mengelola pendaftaran, kehadiran, dokumentasi, laporan, dan sertifikat.

**Prinsip.**
1. **Isi sekali, pakai berkali-kali.** Data kegiatan menjadi sumber tunggal untuk detail, laporan, rekap, dan sertifikat.
2. **Privasi dulu.** Data pribadi hanya tampil kepada role yang berhak. Pemeriksaan dilakukan di sisi server (K-14).
3. **Keamanan wajib dari tiket pertama.** Ancaman utama (SQL injection, XSS, CSRF, brute force, path traversal, IDOR, race kuota) bukan fitur tambahan (K-19).
4. **Ringan di semua perangkat.** Poster dikecilkan di server, halaman daftar hanya memuat 6 kartu (K-21).
5. **Bertahap dan bisa dipotong.** Tiga fase dengan urutan berdasarkan ketergantungan teknis (K-23).

---

## 3. Pengguna Sasaran

Persona di bawah belum divalidasi lapangan (AP-01).

| Role | Siapa | Kemampuan teknis | Kebutuhan utama | Titik sakit |
|---|---|---|---|---|
| `mahasiswa` | Mahasiswa yang mencari dan mengikuti kegiatan | Umum, memakai HP dan laptop | Tahu kegiatan apa yang ada, daftar cepat, lihat riwayat dan sertifikat | Informasi kegiatan tersebar, tidak tahu sisa kuota, sertifikat sulit dilacak |
| `admin` | Pengelola kegiatan | Menengah | Kelola kegiatan, lihat pendaftar, tandai hadir, isi dokumentasi, ambil laporan | Mengisi data dua kali, membuat laporan dan sertifikat satu per satu |
| `superadmin` | Pengelola sistem | Menengah | Kelola akun staf, melihat jejak aktivitas | Tidak ada kontrol akun dan tidak ada jejak akses data |
| `pemantau` | Pihak yang memantau, setara panitia atau dosen | Dasar | Melihat dan mengambil rekap tanpa mengubah data | Tidak ada akses baca saja yang jelas |

Catatan: role `viewer` yang ada di kode sekarang diganti menjadi `mahasiswa` (K-01).

---

## 4. Lingkup MVP

### 4.1 Dalam lingkup (✅)

**Fungsi inti**
- ✅ Empat role: `mahasiswa`, `admin`, `superadmin`, `pemantau` (K-01, K-10)
- ✅ Registrasi mandiri mahasiswa dengan NIM, email, password (K-02)
- ✅ Kegiatan dengan deskripsi, lokasi, tanggal mulai dan selesai, batas daftar, status draft/terbit (K-11)
- ✅ Kategori dikelola admin (K-24)
- ✅ Pendaftaran satu kali per kegiatan, kuota, batal sebelum tanggal mulai (K-03)
- ✅ Daftar kegiatan 6 kartu per halaman dengan cari, filter kategori, status, favorit, urutan (K-21)
- ✅ Favorit dan halaman profil mahasiswa (riwayat, sertifikat) (K-21)
- ✅ Detail kegiatan dengan poster flyer, narasumber, dokumentasi, catatan acara (K-12)
- ✅ Kehadiran, sertifikat PDF otomatis (K-22), laporan PDF otomatis (K-13)
- ✅ Rekap tampil di layar dan ekspor CSV (K-16)
- ✅ Audit log yang hanya dilihat superadmin (K-15)

**Teknis dan keamanan**
- ✅ Pembatasan percobaan login dan registrasi (K-06)
- ✅ Kebijakan password, sesi, dan "ingat saya" khusus mahasiswa (K-08)
- ✅ Pengamanan upload dan akses berkas (K-09)
- ✅ Baseline keamanan dua tingkat: wajib selalu, dan siap hosting lewat `.env` (K-19)
- ✅ Tes otomatis untuk fitur kritis plus checklist manual untuk tampilan (K-20)
- ✅ Zona waktu WIB, antarmuka bahasa Indonesia (K-24)

**Desain**
- ✅ Palet navy, cream kusam, rose dengan proporsi 60/30/10 (K-17)
- ✅ Navbar atas untuk mahasiswa, sidebar kiri untuk staf (K-18)
- ✅ Responsif di laptop dan HP (K-05)

**Deployment**
- ✅ Berjalan di localhost (Laragon). Pengaturan production disiapkan lewat `.env` tetapi tidak diaktifkan sebelum hosting diputuskan (K-19).

### 4.2 Di luar lingkup (❌)

- ❌ Login Google atau SSO (K-08, pengembangan lanjutan)
- ❌ Verifikasi email dan notifikasi email atau WhatsApp (K-02, K-24)
- ❌ CAPTCHA (K-06)
- ❌ PDF untuk rekap (rekap hanya layar dan CSV) (K-16)
- ❌ Persetujuan pendaftar oleh admin (K-03 opsi C ditolak)
- ❌ Alur persetujuan kegiatan oleh Kemahasiswaan di dalam sistem
- ❌ Absensi QR dan verifikasi sertifikat publik
- ❌ Impor mahasiswa lewat CSV
- ❌ Aplikasi native, multi-bahasa, pembayaran
- ❌ Hosting produksi (belum diputuskan)

---

## 5. Cerita Pengguna

| ID | Cerita | Contoh konkret | FR |
|---|---|---|---|
| US-P01 | Sebagai mahasiswa baru, saya ingin mendaftar akun sendiri, agar bisa mengikuti kegiatan tanpa menunggu admin. | Mengisi nama, NIM, email, password 8 karakter berisi huruf dan angka, lalu langsung bisa login sebagai `mahasiswa`. | FR-P01, FR-P06, FR-P03 |
| US-P02 | Sebagai mahasiswa, saya ingin login sekali dan diingat browser, agar tidak mengetik ulang tiap hari. | Mencentang "ingat saya", tetap masuk selama 7 hari di laptop pribadi. | FR-P02, FR-P04 |
| US-P03 | Sebagai pengunjung, saya ingin menjelajah kegiatan lewat kartu poster, agar cepat tahu mana yang menarik. | Membuka beranda di HP, melihat 6 kartu (2 kolom × 3 baris), memfilter kategori "Teknologi" dan status "Dibuka". | FR-P16, FR-P17 |
| US-P04 | Sebagai mahasiswa, saya ingin mendaftar kegiatan dengan satu klik, agar kursi saya terjamin. | Menekan "Daftar" pada kegiatan berkuota 30. Kuota tersisa turun dari 12 menjadi 11. | FR-P18, FR-P12 |
| US-P05 | Sebagai mahasiswa, saya ingin membatalkan pendaftaran, agar kuota bisa dipakai orang lain. | Menekan "Batal" sehari sebelum tanggal mulai. Tombol hilang setelah tanggal mulai tiba. | FR-P19 |
| US-P06 | Sebagai mahasiswa, saya ingin menyimpan favorit, agar mudah kembali ke kegiatan yang saya incar. | Menekan ikon hati lalu memakai filter "Favorit". | FR-P20 |
| US-P07 | Sebagai mahasiswa, saya ingin melihat riwayat kegiatan dan sertifikat saya di profil, agar bukti keikutsertaan tersimpan. | Membuka "Kegiatan Saya", tab "Sertifikat", lalu mengunduh PDF bernomor unik. | FR-P21, FR-P27 |
| US-P08 | Sebagai admin, saya ingin menambah dan mengubah kegiatan lengkap dengan poster dan kategori, agar informasi akurat. | Membuat kegiatan, mengunggah poster kartu dan flyer, memilih kategori, menyimpan sebagai draft, lalu menerbitkan. | FR-P11–FR-P15 |
| US-P09 | Sebagai admin, saya ingin melihat pendaftar dan menandai kehadiran, agar sertifikat terbit otomatis. | Setelah acara, mencentang 25 dari 28 pendaftar sebagai hadir. | FR-P29, FR-P26 |
| US-P10 | Sebagai admin, saya ingin mengisi narasumber, dokumentasi, dan catatan acara sekali, agar laporan jadi otomatis. | Mengunduh laporan PDF yang memuat data yang sudah diisi tanpa mengetik ulang. | FR-P23–FR-P25, FR-P28 |
| US-P11 | Sebagai superadmin, saya ingin mengelola akun staf dan melihat jejak aktivitas, agar akses data pribadi terkontrol. | Membuat akun `admin`, menonaktifkan akun yang tidak dipakai, melihat siapa mengekspor CSV. | FR-P08, FR-P32 |
| US-P12 | Sebagai pemantau, saya ingin melihat dan mengekspor rekap tanpa bisa mengubah data, agar pemantauan aman. | Membuka rekap pendaftar dan mengunduh CSV. Tombol ubah dan hapus tidak tersedia. | FR-P30, FR-P29 |
| US-P13 | Sebagai pengembang, saya ingin filter akses berbasis daftar role, agar penambahan role tidak membuka celah. | Rute baru otomatis ditolak untuk role yang tidak terdaftar. | FR-P07 |

---

## 6. Arsitektur dan Pola Inti

### 6.1 Pendekatan

Monolit MVC CodeIgniter 4 dengan rute eksplisit (**fakta**: `Routing::$autoRoute = false`). Server-rendered PHP, JavaScript seperlunya (menu hamburger, toggle favorit, konfirmasi). Konvensi repo yang dipertahankan: nama kelas dan metode berbahasa Indonesia (`KegiatanModel::semua()`, `cari()`), validasi lewat `validateData()`, pesan lewat `redirect()->with()`, tampilan memakai partial `header` dan `footer`, URL lewat `site_url()`, seluruh output lewat `esc()`.

### 6.2 Struktur direktori (rencana)

```
app/
  Controllers/  Auth, Registrasi, Kegiatan, PosterKegiatan, Pendaftaran, Favorit,
                Profil, KegiatanSaya, Narasumber, Dokumentasi, Kategori, Kehadiran,
                Rekap, Laporan, Sertifikat, AkunStaf, Mahasiswa, LogAktivitas, Dashboard
  Models/       UserModel, KegiatanModel, KategoriModel, PendaftaranModel, FavoritModel,
                NarasumberModel, DokumentasiModel, SertifikatModel, LoginAttemptModel,
                LogAktivitasModel, RememberTokenModel
  Filters/      AuthFilter, RoleFilter (menggantikan AdminFilter, menerima daftar role)
  Libraries/    ImageProcessor, LoginThrottle, AuditLogger, CsvExporter, PdfBuilder, StatusKegiatan
  Views/        layouts/{mahasiswa,staf,tamu}.php, partials/, komponen/ (kartu_kegiatan,
                badge_status, paginasi), auth/, kegiatan/, profil/, rekap/, ...
  Database/Migrations/, Database/Seeds/
public/
  css/app.css (token warna), js/app.js
  uploads/poster/{kartu,flyer}/, uploads/narasumber/   (publik, dikecilkan oleh server)
writable/
  uploads/dokumentasi/{id_kegiatan}/                     (non-publik, via controller)
tests/              Feature/ dan Unit/ untuk fitur kritis
```

### 6.3 Model data

Semua tabel memakai InnoDB (wajib untuk transaksi). Kolom waktu memakai zona WIB di sisi aplikasi (K-24).

| Tabel | Kolom (PK = `id`) | Kunci dan catatan |
|---|---|---|
| `users` | **ada**: id, nama, email, password, role(20). **tambah**: nim (null untuk staf), aktif (default 1), wajib_ganti_password (default 0), created_at, updated_at | unik: email, nim. Nilai `role`: mahasiswa, admin, superadmin, pemantau. Migrasi mengubah `viewer` menjadi `mahasiswa`. |
| `kategori` | id, nama(80) | unik: nama |
| `kegiatan` | **ada**: id, judul(150), kategori(80), kuota, foto. **ubah**: `kategori` → `kategori_id` (FK), `foto` → `poster_flyer`. **tambah**: poster_kartu, deskripsi, lokasi, tanggal_mulai, tanggal_selesai, batas_daftar, status(draft/terbit), catatan_acara, created_at, updated_at | indeks (status, tanggal_mulai). Baris lama jadi `draft` sampai dilengkapi (AP-10). |
| `pendaftaran` | id, user_id, kegiatan_id, status(terdaftar/batal), hadir(null/0/1), waktu_daftar, waktu_batal | unik (user_id, kegiatan_id). Indeks (kegiatan_id, status). |
| `favorit` | id, user_id, kegiatan_id, created_at | unik (user_id, kegiatan_id) |
| `narasumber` | id, kegiatan_id, nama (wajib), jabatan_info, foto (opsional), urutan | |
| `dokumentasi` | id, kegiatan_id, berkas, thumbnail, keterangan, created_at | berkas di `writable/` |
| `sertifikat` | id, pendaftaran_id, nomor, diterbitkan_pada, dicabut_pada(null) | unik: pendaftaran_id, nomor. PDF dibuat saat diunduh (AP-08). |
| `login_attempts` | id, jenis(login/daftar), email, ip, berhasil, waktu | indeks (jenis, email, waktu), (jenis, ip, waktu) |
| `remember_tokens` | id, user_id, selector, token_hash, expires_at, created_at | unik: selector. Hanya role mahasiswa. |
| `log_aktivitas` | id, user_id(null), aksi, target, ip, waktu | Hanya dibaca superadmin. Password dan isi sensitif tidak dicatat. |

### 6.4 Aturan bisnis

**Status turunan kegiatan** (tidak disimpan, dihitung dari tanggal dan kuota, K-11). Urutan prioritas dari atas:

| Status | Syarat |
|---|---|
| Selesai | sekarang > `tanggal_selesai` |
| Ditutup | sekarang > `batas_daftar` |
| Penuh | jumlah pendaftar berstatus `terdaftar` = `kuota` |
| Dibuka | selain di atas, dan `status` = terbit |

Kegiatan berstatus `draft` hanya terlihat oleh `admin` dan `superadmin`. Pemantau hanya melihat yang terbit (AP-09).

**Validasi tanggal.** `batas_daftar` ≤ `tanggal_mulai` ≤ `tanggal_selesai`.

**Pendaftaran** (K-03):
1. Hanya role `mahasiswa` aktif, kegiatan `terbit`, sekarang ≤ `batas_daftar`, dan kuota masih tersisa.
2. Satu pasangan (user, kegiatan) hanya satu baris. Mendaftar ulang setelah batal mengubah baris yang sama menjadi `terdaftar` selama syarat 1 terpenuhi (AP-18).
3. Seluruh proses dalam transaksi dengan penguncian baris: `BEGIN; SELECT ... FROM kegiatan WHERE id=? FOR UPDATE; hitung pendaftar; INSERT/UPDATE; COMMIT`.
4. Batal hanya boleh sebelum `tanggal_mulai`.
5. Admin tidak boleh menurunkan kuota di bawah jumlah pendaftar `terdaftar`.
6. Kegiatan yang sudah punya pendaftar tidak boleh dihapus permanen. Admin menyembunyikannya dengan status `draft` (K-24).

**Kehadiran dan sertifikat** (K-22):
- Admin dapat menandai `hadir` setelah `tanggal_mulai` tiba.
- Sertifikat tersedia bila `hadir` = 1 dan sekarang ≥ `tanggal_selesai`. Nomor dibuat saat pertama kali tersedia, format `PKK/{tahun}/{id_kegiatan}/{urut 4 digit}` (AP-08). Nomor tidak dipakai ulang.
- Jika `hadir` dibatalkan setelah nomor terbit, sertifikat dicabut dan tercatat di audit log.
- Isi sertifikat: nama mahasiswa, judul kegiatan, tanggal, nomor unik. Desain (logo, tanda tangan) disepakati belakangan.
- Mahasiswa hanya dapat mengunduh sertifikatnya sendiri.

**Laporan** (K-13): PDF otomatis berisi identitas kegiatan, deskripsi dan catatan acara, narasumber (nama dan jabatan), rekap peserta (kuota, jumlah terdaftar, jumlah batal, jumlah hadir), dan foto dokumentasi (maksimal 12 foto, versi thumbnail, AP-06). Diberi penanda "DRAF" jika kegiatan belum selesai (AP-07).

**Brute force** (K-06): jendela bergulir 15 menit. Login ditolak jika gagal ≥ 5 untuk satu email atau ≥ 20 untuk satu IP (AP-05). Registrasi ditolak jika ≥ 10 percobaan per IP. Pesan selalu generik. Keberhasilan login mereset hitungan email. Data lebih dari 24 jam dibersihkan.

**"Ingat saya"** (K-08): hanya `mahasiswa`. Token acak (selector + token), disimpan sebagai hash, cookie `httponly`, `samesite=Lax`, berlaku 7 hari, dirotasi saat dipakai, dihapus saat logout. `admin`, `superadmin`, `pemantau` tidak mendapat opsi ini.

**Akun staf** (K-07): superadmin pertama dibuat lewat seeder dengan password dari `.env`. Hanya superadmin yang membuat, menonaktifkan, dan mereset password `admin` dan `pemantau`. Tidak ada jalur daftar mandiri untuk role selain mahasiswa. Superadmin tidak dapat menghapus, menonaktifkan, atau menurunkan dirinya sendiri, dan minimal satu superadmin aktif harus ada. Password awal akun staf wajib diganti saat login pertama (AP-04).

### 6.5 Pola desain

- **Controller tipis, Model/Library menampung logika.** Aturan kuota, status turunan, dan throttle berada di Model/Library agar bisa dites tanpa HTTP.
- **Filter berbasis role**: `RoleFilter` menerima argumen, misalnya `['filter' => 'role:admin,superadmin']`. Default tolak.
- **Kepemilikan data dicek di server**: setiap akses berdasarkan ID (pendaftaran, sertifikat, favorit) diverifikasi terhadap `user_id` sesi.
- **Nama berkas dari database, bukan dari input pengguna** (anti path traversal).
- **Satu pencatat audit** (`AuditLogger`) dipanggil dari controller. Dibuat di Fase 1 agar login sudah tercatat sejak awal, tampilannya di Fase 3.

---

## 7. Fitur

### 7.1 Daftar kebutuhan fungsional

| ID | Kebutuhan | Prioritas | Fase |
|---|---|---|---|
| FR-P01 | Registrasi mahasiswa (nama, NIM, email, password, konfirmasi). Role otomatis `mahasiswa`. NIM dan email unik. | Must | 1 |
| FR-P02 | Login email dan password. Pesan error generik. Sesi diregenerasi saat login. | Must | 1 |
| FR-P03 | Pembatasan percobaan login dan registrasi sesuai 6.4. | Must | 1 |
| FR-P04 | "Ingat saya" 7 hari khusus `mahasiswa`. | Should | 1 |
| FR-P05 | Logout lewat POST dengan CSRF. Menghancurkan sesi dan token "ingat saya". | Must | 1 |
| FR-P06 | Kebijakan password: minimal 8 karakter, wajib huruf dan angka, disimpan dengan bcrypt. | Must | 1 |
| FR-P07 | Otorisasi berbasis role lewat `RoleFilter`, menggantikan `AdminFilter`. Default tolak. | Must | 1 |
| FR-P34 | Sistem desain dan layout: token warna, komponen, navbar mahasiswa, sidebar staf, responsif. | Must | 1 |
| FR-P35 | Pembersihan dan migrasi repo: rute `/`, penghapusan file latihan oleh pemiliknya, migrasi data lama, seeder berbasis `.env`, zona waktu WIB. | Must | 1 |
| FR-P08 | Superadmin mengelola akun staf (buat, aktif/nonaktif, reset password) dengan aturan diri sendiri. | Must | 2 |
| FR-P09 | Admin atau superadmin melihat daftar mahasiswa, mereset password (sementara, wajib diganti), dan menonaktifkan akun mahasiswa. | Should | 2 |
| FR-P10 | Profil: ubah nama, ganti password (verifikasi password lama). NIM tidak dapat diubah sendiri. | Must | 2 |
| FR-P11 | Data kegiatan lengkap dan validasi tanggal (6.3, 6.4). | Must | 2 |
| FR-P12 | Status draft/terbit dan status turunan (6.4). | Must | 2 |
| FR-P13 | CRUD kegiatan oleh `admin` dan `superadmin` dengan aturan kuota dan hapus (6.4). | Must | 2 |
| FR-P14 | Kelola kategori: tambah, ubah, hapus (hanya jika tidak dipakai), nama unik. | Must | 2 |
| FR-P15 | Poster kartu dan poster flyer: unggah, validasi, perkecil ke WebP, hapus berkas lama saat diganti atau kegiatan dihapus. | Must | 2 |
| FR-P16 | Daftar kegiatan publik: kartu poster, 6 per halaman, cari judul, filter kategori, status, favorit, urutan. Selesai dan draft disembunyikan secara bawaan. | Must | 2 |
| FR-P17 | Detail kegiatan publik: flyer, deskripsi, lokasi, tanggal, status, narasumber. Tombol daftar, batal, favorit sesuai role dan status. | Must | 2 |
| FR-P18 | Pendaftaran kegiatan sesuai 6.4. | Must | 2 |
| FR-P19 | Pembatalan pendaftaran sebelum tanggal mulai. | Must | 2 |
| FR-P20 | Favorit: tombol hati, menu "Favorit", filter favorit. Hanya `mahasiswa`. | Should | 2 |
| FR-P21 | "Kegiatan Saya": akan datang, riwayat, sertifikat, status hadir. | Must | 2 |
| FR-P22 | Dashboard: ringkasan staf (jumlah kegiatan terbit/draft/selesai, total pendaftar aktif, kegiatan yang perlu penandaan hadir) dan ringkasan mahasiswa. | Should | 2 |
| FR-P29 | Daftar pendaftar per kegiatan di layar (nama, NIM, email, waktu daftar, status). Untuk `admin`, `superadmin`, `pemantau`. | Must | 2 |
| FR-P33 | Statistik publik jumlah kegiatan per kategori tetap tersedia (hanya agregat). | Could | 2 |
| FR-P23 | Narasumber per kegiatan: nama wajib, jabatan/info dan foto opsional, banyak narasumber. | Should | 3 |
| FR-P24 | Dokumentasi: unggah banyak foto (maksimal 30 per kegiatan, AP-06), galeri khusus pengguna login, hapus. | Should | 3 |
| FR-P25 | Catatan acara: teks panjang diisi admin pada detail kegiatan. | Should | 3 |
| FR-P26 | Penandaan kehadiran peserta oleh admin. | Should | 3 |
| FR-P27 | Sertifikat PDF otomatis dengan nomor unik, diunduh dari profil. | Should | 3 |
| FR-P28 | Laporan PDF otomatis untuk `admin`, `superadmin`, `pemantau`. | Should | 3 |
| FR-P30 | Rekap statistik, riwayat per mahasiswa (`admin`, `superadmin` saja), dan ekspor CSV dengan pengaman CSV injection. | Should | 3 |
| FR-P31 | Role `pemantau`: akses baca rekap, pendaftar, laporan, tanpa aksi ubah. | Should | 3 |
| FR-P32 | Tampilan audit log untuk `superadmin` dengan filter pengguna, aksi, dan tanggal. | Should | 3 |

**Hitungan**: 35 FR = 21 Must, 13 Should, 1 Could. Fase 1 = 9 FR, Fase 2 = 17 FR, Fase 3 = 9 FR.

### 7.2 Kriteria penerimaan

| FR | Kriteria penerimaan |
|---|---|
| FR-P01 | AC-P01.1 Registrasi valid membuat baris `users` dengan role `mahasiswa` dan password ter-hash. AC-P01.2 Email atau NIM yang sudah ada ditolak. AC-P01.3 Parameter `role` yang dikirim dari form tidak berpengaruh. |
| FR-P02 | AC-P02.1 Kredensial benar masuk ke beranda sesuai role. AC-P02.2 Email tidak ada dan password salah menghasilkan pesan yang sama. AC-P02.3 Akun nonaktif ditolak dengan pesan yang sama. AC-P02.4 ID sesi berbeda sebelum dan sesudah login. |
| FR-P03 | AC-P03.1 Percobaan gagal ke-5 dalam 15 menit pada satu email membuat percobaan ke-6 ditolak walau password benar. AC-P03.2 Setelah jendela 15 menit lewat, login bisa lagi. AC-P03.3 Setiap percobaan tercatat di `login_attempts`. AC-P03.4 Registrasi ke-11 dari satu IP dalam 15 menit ditolak. |
| FR-P04 | AC-P04.1 Mahasiswa dengan centang tetap login setelah sesi 2 jam berakhir. AC-P04.2 Akun staf tidak menerima cookie "ingat saya". AC-P04.3 Token yang sudah dipakai tidak dapat dipakai ulang. AC-P04.4 Logout menghapus token. |
| FR-P05 | AC-P05.1 GET ke `/logout` ditolak. AC-P05.2 POST tanpa token CSRF ditolak. |
| FR-P06 | AC-P06.1 Password kurang dari 8 karakter atau tanpa huruf atau tanpa angka ditolak. AC-P06.2 Kolom password di database bukan teks asli. |
| FR-P07 | AC-P07.1 Setiap rute terdaftar dengan daftar role. AC-P07.2 Role di luar daftar menerima 403. AC-P07.3 Belum login diarahkan ke `/login`. AC-P07.4 Mahasiswa tidak dapat membuka rute staf. |
| FR-P34 | AC-P34.1 Token warna di `app.css` sesuai K-17. AC-P34.2 Tidak ada warna putih murni pada area latar. AC-P34.3 Lima halaman utama (daftar, detail, login, profil, dashboard staf) lolos checklist di 360, 768, 1280 px. |
| FR-P35 | AC-P35.1 `GET /` mengarah ke `/kegiatan`. AC-P35.2 `appTimezone` = `Asia/Jakarta`. AC-P35.3 Seeder tidak berisi password di kode. AC-P35.4 Migrasi mengubah `viewer` menjadi `mahasiswa` dan memindahkan kategori lama ke tabel `kategori` tanpa kehilangan baris. |
| FR-P08 | AC-P08.1 Admin tidak dapat membuka halaman akun staf. AC-P08.2 Superadmin membuat akun `admin` dan `pemantau`. AC-P08.3 Akun nonaktif tidak dapat login. AC-P08.4 Superadmin tidak dapat menonaktifkan atau menurunkan diri sendiri. AC-P08.5 Superadmin aktif terakhir tidak dapat dinonaktifkan. AC-P08.6 Akun staf baru diminta mengganti password di login pertama. |
| FR-P09 | AC-P09.1 Reset password menghasilkan password sementara dan mengaktifkan `wajib_ganti_password`. AC-P09.2 Aksi tercatat di audit log. AC-P09.3 Pemantau tidak dapat mengakses fitur ini. |
| FR-P10 | AC-P10.1 Ganti password gagal bila password lama salah. AC-P10.2 Mahasiswa tidak dapat mengubah NIM. |
| FR-P11 | AC-P11.1 Tanggal yang melanggar urutan ditolak. AC-P11.2 Judul, kategori, kuota, dan tanggal wajib. AC-P11.3 Kuota harus bilangan bulat 0 sampai 1000 (mempertahankan aturan yang sudah ada). |
| FR-P12 | AC-P12.1 Draft tidak muncul bagi tamu dan mahasiswa. AC-P12.2 Status turunan mengikuti tabel prioritas pada setiap kombinasi tanggal dan kuota. |
| FR-P13 | AC-P13.1 Hanya `admin` dan `superadmin` dapat membuat, mengubah, menghapus. AC-P13.2 Kuota di bawah jumlah pendaftar ditolak. AC-P13.3 Kegiatan berpendaftar tidak dapat dihapus. AC-P13.4 Hapus kegiatan tanpa pendaftar juga menghapus berkas posternya. |
| FR-P14 | AC-P14.1 Nama kategori duplikat ditolak. AC-P14.2 Kategori yang dipakai kegiatan tidak dapat dihapus. AC-P14.3 Dropdown kategori di form mengikuti tabel `kategori` dan dikeluarkan lewat `esc()`. |
| FR-P15 | AC-P15.1 Berkas bukan JPG/PNG/WebP atau lebih dari 2 MB ditolak. AC-P15.2 Poster flyer tersimpan maksimal 1200 px lebar, poster kartu 400 px lebar, keduanya WebP (jika tidak didukung, JPEG, AP-14). AC-P15.3 Nama berkas di disk acak. AC-P15.4 Mengganti poster menghapus berkas lama hanya setelah berkas baru dan database berhasil. Jika gagal, berkas lama tetap. AC-P15.5 Gambar dire-encode sehingga data tertanam tidak ikut tersimpan. |
| FR-P16 | AC-P16.1 Halaman memuat paling banyak 6 kartu. AC-P16.2 Grid 2 kolom di bawah 640 px dan 3 kolom di atasnya. AC-P16.3 Cari judul memakai query terparameter dan tidak menimbulkan error pada karakter `%`, `_`, `'`. AC-P16.4 Filter favorit hanya muncul untuk mahasiswa login. AC-P16.5 Total ukuran gambar satu halaman ≤ 300 KB pada data uji (AP-12). |
| FR-P17 | AC-P17.1 Tamu melihat flyer, deskripsi, narasumber, tanpa galeri dokumentasi. AC-P17.2 Tombol "Daftar" hanya untuk mahasiswa pada status Dibuka. AC-P17.3 HTML valid: tidak ada konten setelah penutup `</html>` (memperbaiki TK-02). |
| FR-P18 | AC-P18.1 Pendaftaran sukses menambah satu baris `terdaftar`. AC-P18.2 Klik ganda atau dua permintaan bersamaan tetap menghasilkan satu baris. AC-P18.3 Dua permintaan bersamaan pada sisa kuota 1: tepat satu berhasil. AC-P18.4 Kegiatan Penuh, Ditutup, Selesai, atau draft ditolak. AC-P18.5 Role selain mahasiswa ditolak. |
| FR-P19 | AC-P19.1 Batal sebelum `tanggal_mulai` mengubah status menjadi `batal` dan memulihkan kuota. AC-P19.2 Batal pada atau setelah `tanggal_mulai` ditolak. AC-P19.3 Mahasiswa tidak dapat membatalkan pendaftaran orang lain dengan mengubah ID. |
| FR-P20 | AC-P20.1 Toggle menambah atau menghapus satu baris `favorit` (unik). AC-P20.2 Tamu yang menekan hati diarahkan ke login. AC-P20.3 Menu Favorit hanya menampilkan favorit pengguna itu sendiri. |
| FR-P21 | AC-P21.1 Daftar hanya berisi pendaftaran milik pengguna. AC-P21.2 Menampilkan status terdaftar, batal, hadir. AC-P21.3 Tab Sertifikat hanya berisi sertifikat yang berlaku. |
| FR-P22 | AC-P22.1 Angka ringkasan staf sama dengan hasil hitung langsung dari tabel pada data uji. |
| FR-P29 | AC-P29.1 `admin`, `superadmin`, `pemantau` dapat membuka. Mahasiswa menerima 403. AC-P29.2 Pemantau tidak melihat tombol ubah atau hapus. |
| FR-P33 | AC-P33.1 Halaman statistik hanya memuat kategori dan jumlah, tanpa data pribadi. |
| FR-P23 | AC-P23.1 Nama narasumber wajib. AC-P23.2 Foto opsional dengan batas 2 MB dan diperkecil. AC-P23.3 Hapus narasumber menghapus berkas fotonya. |
| FR-P24 | AC-P24.1 Berkas tersimpan di `writable/`, tidak dapat diakses lewat URL langsung. AC-P24.2 Tamu yang membuka galeri diarahkan ke login. AC-P24.3 Unggahan ke-31 pada satu kegiatan ditolak. AC-P24.4 Parameter berisi `../` tidak dapat membaca berkas di luar folder dokumentasi. |
| FR-P25 | AC-P25.1 Teks tampil dengan `esc()` dan `nl2br`. Tag HTML yang diketik tampil sebagai teks. |
| FR-P26 | AC-P26.1 Penandaan sebelum `tanggal_mulai` ditolak. AC-P26.2 Hanya `admin` dan `superadmin`. AC-P26.3 Perubahan tercatat di audit log. |
| FR-P27 | AC-P27.1 Sertifikat hanya tersedia bila hadir = 1 dan kegiatan selesai. AC-P27.2 Nomor unik dan tidak berubah antar unduhan. AC-P27.3 Mahasiswa lain yang mengganti ID mendapat 403 atau 404. AC-P27.4 Pembatalan hadir mencabut sertifikat. |
| FR-P28 | AC-P28.1 Hanya `admin`, `superadmin`, `pemantau`. AC-P28.2 Berisi bagian sesuai 6.4. AC-P28.3 Memuat paling banyak 12 foto. AC-P28.4 Berpenanda DRAF jika belum selesai. AC-P28.5 Unduhan tercatat di audit log. |
| FR-P30 | AC-P30.1 Sel CSV yang diawali `=`, `+`, `-`, `@` diberi awalan pengaman. AC-P30.2 CSV berkode UTF-8 dengan BOM dan terbuka benar di Excel. AC-P30.3 Riwayat per mahasiswa tidak dapat dibuka pemantau. AC-P30.4 Ekspor tercatat di audit log. |
| FR-P31 | AC-P31.1 Setiap rute POST/ubah menolak role `pemantau`. AC-P31.2 Antarmuka tidak menampilkan tombol ubah untuk pemantau. |
| FR-P32 | AC-P32.1 Hanya `superadmin` dapat membuka. AC-P32.2 Tidak ada kolom atau isi password pada log. AC-P32.3 Aksi yang disebut K-15 semuanya tercatat. |

### 7.3 Desain antarmuka (K-04, K-05, K-17, K-18, K-21)

**Palet 60/30/10.** Rose hanya sebagai penanda elemen yang dapat diklik.

| Peran | Porsi | Hex | Pemakaian |
|---|---|---|---|
| Cream kusam | 60% | `#EDE4D3` | Latar halaman. Tidak terlalu terang agar tidak menyilaukan. |
| Cream kartu | bagian 60% | `#F3EBDC` | Permukaan kartu dan panel, sedikit lebih terang dari latar. |
| Navy | 30% | `#1B2A49` | Header, sidebar, teks judul dan isi. |
| Rose | 10% | `#B83B5E` | Tombol, tautan aksi, hover, fokus. |

Kontras (hitung manual, dicek ulang saat implementasi): navy di atas cream kusam ≈ 11,3:1. Teks cream kartu di atas rose ≈ 4,6:1. Rose sebagai teks kecil di atas cream ≈ 4,3:1 sehingga **dilarang**. Dilarang `#FFFFFF` untuk area besar. Status dibaca lewat teks, bukan hanya warna.

**Navigasi.**

| Role | Pola | Menu |
|---|---|---|
| Tamu | Navbar atas | Beranda, Statistik, Masuk, Daftar |
| `mahasiswa` | Navbar atas, hamburger di HP | Beranda, Favorit, Kegiatan Saya, Profil, Keluar |
| `admin` | Sidebar kiri, laci geser di HP | Dashboard, Kegiatan, Kategori, Mahasiswa, Rekap, Profil |
| `superadmin` | Sidebar kiri | Menu admin plus Akun Staf, Log Aktivitas |
| `pemantau` | Sidebar kiri | Dashboard, Kegiatan (lihat), Rekap, Profil |

**Tampilan data.** Mahasiswa melihat kartu poster (rasio 3:4). Staf melihat tabel ringkas untuk data banyak. Komponen warna dan kartu dipakai bersama di kedua layout.

**Responsif.** Kolom grid: 2 di bawah 640 px, 3 di 640 px ke atas. Uji di 360, 768, 1280 px. Efek miring ala rak buku saat disorot hanya untuk perangkat dengan hover dan dimatikan oleh `prefers-reduced-motion` (Could).

**Performa gambar.** Server membuat dua versi: kartu 400 px dan flyer 1200 px, format WebP. Gambar memakai `loading="lazy"`, `width` dan `height` atau `aspect-ratio` agar layout tidak loncat. Kegiatan tanpa poster memakai placeholder berwarna palet. Anggaran: gambar satu halaman daftar ≤ 300 KB dan flyer detail ≤ 250 KB (AP-12, harus diukur).

---

## 8. Teknologi

| Komponen | Pilihan | Sumber |
|---|---|---|
| Bahasa | PHP ^8.2 | **Fakta**: `composer.json`, `spark` |
| Framework | CodeIgniter 4.7.4 | **Fakta**: `composer.lock` |
| Database | MySQL atau MariaDB lewat driver MySQLi, nama DB `db_portal_kampus`, InnoDB | **Fakta**: `Database.php`. Versi server mengikuti Laragon tim. |
| Server lokal | Laragon (Apache, AP-17) | Dari tim |
| Ekstensi PHP | `intl`, `mbstring`, `gd` (WebP perlu dicek, AP-14), `fileinfo` | **Fakta**: kebutuhan framework. Penanganan gambar default `gd`. |
| Pengujian | PHPUnit 10.5.66 | **Fakta**: `composer.lock` |
| Pembuat PDF | dompdf (versi ditetapkan saat tiket Fase 3, AP-15) | Asumsi |
| Frontend | HTML, CSS dengan custom properties, JavaScript vanilla, font sistem, tanpa framework CSS (AP-11) | Asumsi |
| Versi kontrol | Git dan GitHub, satu branch per tiket, digabung lewat pull request | K-24 |

---

## 9. Keamanan dan Konfigurasi

### 9.1 Kebutuhan non-fungsional

| ID | Kebutuhan | Tingkat |
|---|---|---|
| NFR-P01 | **SQL injection**: seluruh akses data lewat Query Builder atau bind parameter. Dilarang menyusun SQL dari input pengguna. | Wajib |
| NFR-P02 | **XSS**: semua output lewat `esc()`. Teks panjang lewat `esc()` plus `nl2br`. Tidak ada HTML bebas dari pengguna. Nilai dari database (kategori) di-esc pada form. | Wajib |
| NFR-P03 | **CSRF**: setiap rute POST memakai filter `csrf`. Opsi mengaktifkannya global dievaluasi pada tiket Fondasi. Dibuktikan lewat tes. | Wajib |
| NFR-P04 | **Upload dan path traversal**: validasi `is_image`, `mime_in`, `ext_in`, `max_size` 2 MB, re-encode lewat GD, nama berkas acak, nama untuk baca atau hapus selalu dari database, `realpath` harus berada di folder basis. Berkas `.htaccess` di `public/uploads` menolak eksekusi skrip. Dokumentasi di `writable/` hanya lewat controller dengan pemeriksaan role. | Wajib |
| NFR-P05 | **Otorisasi dan IDOR**: semua pemeriksaan role dan kepemilikan di server. Antarmuka yang menyembunyikan tombol tidak dihitung sebagai pengamanan. | Wajib |
| NFR-P06 | **Race kuota**: transaksi dengan penguncian baris (6.4). | Wajib |
| NFR-P07 | **Brute force**: sesuai FR-P03. | Wajib |
| NFR-P08 | **Kredensial**: tidak ada kredensial di kode. Database, kunci enkripsi, dan password seeder dari `.env` yang tidak masuk Git. | Wajib |
| NFR-P09 | **Sesi dan cookie**: `httponly`, `samesite=Lax`, sesi diregenerasi saat login, dihancurkan saat logout. `matchIP` tetap mati karena jaringan kampus berbagi IP. | Wajib |
| NFR-P10 | **Privasi**: poster, deskripsi, narasumber publik. Galeri dokumentasi wajib login. Laporan hanya `admin`, `superadmin`, `pemantau`. Riwayat per mahasiswa hanya `admin`, `superadmin`. Data minimum di CSV dan sertifikat. | Wajib |
| NFR-P11 | **Jejak audit** sesuai K-15. | Wajib untuk pencatatan, tampilan Fase 3 |
| NFR-P12 | **Header keamanan, HTTPS paksa, cookie `secure`, mode production**: disiapkan lewat `.env`. Aktif hanya jika dihosting. Localhost tetap HTTP. | Siap hosting |
| NFR-P13 | **Performa**: anggaran gambar AP-12, paginasi 6 kartu, lazy load. | Wajib |
| NFR-P14 | **Responsif**: berfungsi pada 360 sampai 1440 px tanpa scroll horizontal. | Wajib |
| NFR-P15 | **Aksesibilitas**: kontras minimal WCAG AA, label pada seluruh input, fokus terlihat, teks alternatif pada gambar bermakna. | Wajib |
| NFR-P16 | **Konvensi dan keterujian**: ikuti konvensi repo (6.1). Logika inti dapat dites tanpa HTTP. | Wajib |
| NFR-P17 | **Zona waktu dan bahasa**: WIB, antarmuka bahasa Indonesia. | Wajib |

### 9.2 Pengujian (K-20)

Tes otomatis PHPUnit wajib untuk: login dan pembatasan percobaan, hak akses per role (matriks di 10), pendaftaran dan kuota (termasuk tes pendaftaran bersamaan), upload dan hapus berkas poster, CSV injection, kepemilikan sertifikat. Tampilan dan responsif diuji lewat checklist manual di laptop dan HP. Setiap tes menyebut FR/NFR dan AC yang dibuktikan.

### 9.3 Konfigurasi `.env` (rencana)

```
CI_ENVIRONMENT = development          # production hanya saat dihosting
app.baseURL = http://localhost:8080/
app.forceGlobalSecureRequests = false # true saat HTTPS tersedia
cookie.secure = false                 # true saat HTTPS tersedia
database.default.hostname = localhost
database.default.database = db_portal_kampus
database.default.username = ...
database.default.password = ...
encryption.key = ...
seed.superadmin.password = ...        # tidak pernah ditulis di kode
seed.demo.password = ...
```

### 9.4 Di luar lingkup keamanan

Uji penetrasi profesional, WAF, autentikasi dua faktor, CAPTCHA, enkripsi data tersimpan, verifikasi email, login Google.

---

## 10. Spesifikasi Rute

Metode POST selalu memakai `csrf`. "Login" = filter `auth`. Peta role di bawah menjadi dasar tes hak akses. Rute yang sudah ada dipertahankan jika tidak ada perubahan.

| Metode dan path | Role | Fungsi | FR |
|---|---|---|---|
| GET `/` | semua | Arahkan ke `/kegiatan` | FR-P35 |
| GET `/login`, POST `/login` | tamu | Masuk | FR-P02 |
| GET/POST `/daftar` | tamu | Registrasi mahasiswa | FR-P01 |
| POST `/logout` | login | Keluar | FR-P05 |
| GET `/kegiatan` | semua | Daftar, cari, filter | FR-P16 |
| GET `/kegiatan/statistik` | semua | Statistik kategori | FR-P33 |
| GET `/kegiatan/{id}` | semua (draft: admin, superadmin) | Detail | FR-P17 |
| POST `/kegiatan/{id}/daftar` | mahasiswa | Daftar | FR-P18 |
| POST `/kegiatan/{id}/batal` | mahasiswa | Batal | FR-P19 |
| POST `/kegiatan/{id}/favorit` | mahasiswa | Toggle favorit | FR-P20 |
| GET `/favorit`, GET `/kegiatan-saya` | mahasiswa | Favorit, riwayat | FR-P20, FR-P21 |
| GET `/profil`, POST `/profil`, POST `/profil/password` | login | Profil | FR-P10 |
| GET `/dokumentasi/{id}/{thumb\|full}` | login | Galeri (via controller) | FR-P24 |
| GET `/sertifikat/{pendaftaran_id}` | pemilik | Unduh sertifikat | FR-P27 |
| GET `/dashboard` | admin, superadmin, pemantau, mahasiswa | Dashboard sesuai role | FR-P22 |
| GET `/kegiatan/tambah`, POST `/kegiatan/simpan` | admin, superadmin | Buat | FR-P13 |
| GET `/kegiatan/{id}/edit`, POST `/kegiatan/{id}/update`, POST `/kegiatan/{id}/hapus` | admin, superadmin | Ubah, hapus | FR-P13 |
| GET/POST `/kegiatan/{id}/poster` | admin, superadmin | Poster kartu dan flyer (mengganti `/foto`) | FR-P15 |
| GET/POST `/kegiatan/{id}/narasumber`, POST `/narasumber/{id}/hapus` | admin, superadmin | Narasumber | FR-P23 |
| GET/POST `/kegiatan/{id}/dokumentasi`, POST `/dokumentasi/{id}/hapus` | admin, superadmin | Dokumentasi | FR-P24 |
| POST `/kegiatan/{id}/catatan` | admin, superadmin | Catatan acara | FR-P25 |
| GET `/kegiatan/{id}/pendaftar` | admin, superadmin, pemantau | Pendaftar | FR-P29 |
| POST `/pendaftaran/{id}/hadir` | admin, superadmin | Tandai hadir | FR-P26 |
| GET `/kegiatan/{id}/laporan` | admin, superadmin, pemantau | Laporan PDF | FR-P28 |
| GET/POST `/kategori`, POST `/kategori/{id}/hapus` | admin, superadmin | Kategori | FR-P14 |
| GET `/mahasiswa`, GET `/mahasiswa/{id}` | admin, superadmin | Daftar dan riwayat | FR-P09, FR-P30 |
| POST `/mahasiswa/{id}/reset-password`, `/mahasiswa/{id}/status` | admin, superadmin | Reset, aktif/nonaktif | FR-P09 |
| GET `/rekap`, GET `/rekap/{jenis}.csv` | admin, superadmin, pemantau | Rekap dan CSV | FR-P30 |
| GET/POST `/akun-staf`, POST `/akun-staf/{id}/status`, `/akun-staf/{id}/reset-password` | superadmin | Akun staf | FR-P08 |
| GET `/log` | superadmin | Audit log | FR-P32 |

---

## 11. Kriteria Keberhasilan

**Definisi keberhasilan MVP.** Fase 1 dan Fase 2 selesai dan dapat didemokan penuh di localhost. Fase 3 diselesaikan sebanyak waktu mengizinkan tanpa merusak Fase 1 dan 2.

**Fungsional**
- [ ] 9/9 FR Fase 1 lulus seluruh AC
- [ ] 17/17 FR Fase 2 lulus seluruh AC
- [ ] 9/9 FR Fase 3 lulus seluruh AC (target; boleh dipotong sesuai K-23)
- [ ] Alur demo utuh berjalan: registrasi → login → lihat kegiatan → daftar → batal → favorit → admin tandai hadir → sertifikat (hanya bila Fase 3 selesai)

**Kualitas**
- [ ] 100% tes otomatis kritis (9.2) lulus
- [ ] 17/17 NFR-P wajib terpenuhi atau terdokumentasi pengecualiannya
- [ ] Tidak ada kredensial di repo (diperiksa sebelum setiap penggabungan ke cabang utama)
- [ ] Gambar halaman daftar ≤ 300 KB dan flyer ≤ 250 KB pada data uji

**Pengalaman pengguna**
- [ ] 5/5 halaman utama lolos checklist responsif di 360, 768, 1280 px
- [ ] Kontras teks utama lolos AA
- [ ] Mahasiswa dapat mendaftar kegiatan dalam ≤ 3 langkah dari beranda (dibuka detail, tekan daftar, konfirmasi)

---

## 12. Fase Implementasi

Perkiraan waktu mengikuti durasi sekitar 1 bulan 2 minggu, kemungkinan lebih (dari tim). Pembagian per fase masing-masing sekitar 2 minggu bersifat asumsi (AP-13). Pembagian tugas 4 anggota dan pembuatan tiket ditetapkan di dokumen rencana pengembangan.

### Fase 1 — Fondasi (±minggu 1–2)

**Tujuan.** Semua fitur lain dapat dibangun di atas fondasi aman dan konsisten.

**Deliverables**
- [ ] FR-P35 repo bersih, `.env`, migrasi `users` dan data lama, seeder aman, WIB
- [ ] FR-P07 `RoleFilter` dan matriks akses
- [ ] FR-P01, FR-P02, FR-P05, FR-P06 registrasi, login, logout, password
- [ ] FR-P03 pembatasan percobaan, FR-P04 "ingat saya"
- [ ] `AuditLogger` dasar
- [ ] FR-P34 palet, layout mahasiswa dan staf, komponen dasar

**Validasi.** AC-P01 sampai AC-P07 dan AC-P34, AC-P35 lulus. Tes hak akses dan brute force hijau. Akses tiga role bergantian ke rute yang sama menghasilkan respons sesuai matriks.

### Fase 2 — Inti (±minggu 3–4)

**Tujuan.** Fungsi utama portal berjalan dan siap didemokan.

**Deliverables**
- [ ] Migrasi `kategori`, `kegiatan` lengkap, `pendaftaran`, `favorit`
- [ ] FR-P11 sampai FR-P15 kegiatan, kategori, poster
- [ ] FR-P16, FR-P17 daftar dan detail
- [ ] FR-P18, FR-P19, FR-P21 daftar, batal, Kegiatan Saya
- [ ] FR-P20 favorit, FR-P22 dashboard
- [ ] FR-P29 pendaftar per kegiatan, FR-P33 statistik publik
- [ ] FR-P08, FR-P09, FR-P10 akun staf, reset password mahasiswa, profil

**Validasi.** AC Fase 2 lulus. Tes pendaftaran bersamaan hijau. Anggaran gambar terukur. Checklist responsif lolos. Demo utuh Fase 1 + 2 berjalan di dua laptop tim.

### Fase 3 — Dokumen dan pengawasan (±minggu 5–6, dapat dipotong)

**Tujuan.** Menghilangkan kerja ganda admin dan menambah pengawasan. Dikerjakan berurutan dari bagian yang paling murah.

**Urutan usulan (paling murah dulu):** FR-P23/P25 narasumber dan catatan → FR-P24 dokumentasi → FR-P31 pemantau → FR-P32 tampilan log → FR-P30 rekap dan CSV → FR-P26 kehadiran → FR-P27 sertifikat → FR-P28 laporan PDF.

**Deliverables**
- [ ] Narasumber, catatan acara, dokumentasi
- [ ] Role pemantau, tampilan audit log
- [ ] Rekap dan CSV aman
- [ ] Kehadiran, sertifikat, laporan PDF

**Validasi.** AC Fase 3 lulus. Uji PDF dengan 12 foto tidak melebihi batas memori server. Uji CSV di Excel.

---

## 13. Pertimbangan Masa Depan

- Login Google (butuh akun developer dan domain)
- Verifikasi email, notifikasi email atau WhatsApp (butuh SMTP)
- Alur persetujuan kegiatan oleh Kemahasiswaan dalam sistem
- Absensi QR dan verifikasi sertifikat publik
- Persetujuan pendaftar oleh admin
- Impor mahasiswa lewat CSV
- PDF untuk rekap
- Hosting produksi dengan HTTPS (aktifkan NFR-P12)
- Format laporan dan sertifikat resmi dari kampus (jika ditetapkan)

---

## 14. Risiko dan Mitigasi

| ID | Risiko | Dampak | Mitigasi |
|---|---|---|---|
| R-01 | Jadwal sekitar 6 minggu tidak cukup untuk 35 FR | Fase 3 tidak selesai | Prioritas Must/Should, Fase 3 bisa dipotong (K-23), tiket kecil, demo Fase 1+2 harus utuh lebih dulu |
| R-02 | dompdf memakan banyak memori atau tidak membaca WebP | Laporan dan sertifikat gagal | Batas 12 foto dan thumbnail, versi JPEG untuk PDF, uji di awal Fase 3 (AP-14, AP-15) |
| R-03 | Ekstensi GD di Laragon tidak mendukung WebP | Gambar tidak diperkecil | Cek di tiket pertama poster. Cadangan JPEG |
| R-04 | Penguncian per IP menghalangi mahasiswa di jaringan kampus yang berbagi IP | Pengguna sah terkunci | Ambang IP lebih longgar dari ambang email (AP-05), dapat disetel, tercatat di log |
| R-05 | Konflik Git dan perubahan pada file milik anggota lain | Pekerjaan tertimpa | Satu branch per tiket, pull request dengan satu peninjau, file anggota lain tidak diubah tanpa pemberitahuan |
| R-06 | Foto narasumber dan dokumentasi memuat wajah tanpa persetujuan | Isu privasi | Galeri dokumentasi di balik login, foto narasumber opsional, admin memastikan persetujuan sebagai aturan operasional |
| R-07 | Format resmi laporan dan sertifikat belum disepakati kampus | Rework | Pakai format standar di 6.4 dan jadikan template terpisah mudah diubah |
| R-08 | Migrasi data lama gagal atau menghilangkan baris | Kehilangan data | Migrasi dengan verifikasi jumlah baris, cadangkan database sebelum migrasi, AC-P35.4 |
| R-09 | Tim belum terbiasa menulis kode sendiri dan sebagian pekerjaan dibantu AI | Kualitas tidak merata | Definisi selesai (Lampiran D), tes otomatis, peninjauan manusia sebelum penggabungan |

---

## Lampiran A — Daftar Keputusan (K-xx)

| ID | Keputusan | Sumber | FR terkait |
|---|---|---|---|
| K-01 | Role: `mahasiswa`, `admin`, `superadmin` (`viewer` diganti `mahasiswa`) | P1 | FR-P07, FR-P08 |
| K-02 | Mahasiswa mendaftar sendiri. Verifikasi email di luar lingkup. | P2 | FR-P01 |
| K-03 | Daftar sekali per kegiatan, kuota ditegakkan, batal sebelum tanggal mulai | P3 | FR-P18, FR-P19 |
| K-04 | Layout dasar sama, isi dan menu berbeda per role | P4 | FR-P22, FR-P34 |
| K-05 | Mahasiswa kartu poster, staf tabel ringkas. Trik performa gambar. Responsif laptop dan HP. | P4 lanjutan | FR-P15, FR-P16, FR-P34 |
| K-06 | Brute force: 5 gagal per 15 menit dikunci 15 menit, dicatat, pesan generik | P5 | FR-P03 |
| K-07 | Superadmin dari seeder. Admin dikelola superadmin. Tidak ada daftar mandiri admin. | P6 | FR-P08 |
| K-08 | Password minimal 8 huruf dan angka, sesi 2 jam, "ingat saya" 7 hari hanya mahasiswa | P7 | FR-P04, FR-P06 |
| K-09 | Poster publik, dokumentasi di `writable/` lewat controller. Berkas lama ikut terhapus. Ukuran diatur penyusun. | P8 | FR-P15, FR-P24, NFR-P04 |
| K-10 | Role keempat `pemantau` read-only | P9 | FR-P31 |
| K-11 | Data kegiatan: deskripsi, lokasi, tanggal mulai dan selesai, batas daftar, status draft/terbit. Status turunan dihitung. | P10 | FR-P11, FR-P12 |
| K-12 | Detail kegiatan: poster flyer terpisah dari poster kartu, deskripsi, narasumber, dokumentasi, catatan acara | P10 lanjutan | FR-P17, FR-P23–FR-P25 |
| K-13 | Laporan PDF otomatis dari data detail kegiatan | P11 | FR-P28 |
| K-14 | Akses: poster, deskripsi, narasumber publik. Galeri wajib login. Laporan hanya staf dan pemantau. | P12 | FR-P17, FR-P24, FR-P28, NFR-P10 |
| K-15 | Audit log, hanya dilihat superadmin | P13 | FR-P32, NFR-P11 |
| K-16 | Rekap di layar dan CSV aman. Riwayat per mahasiswa tidak untuk pemantau. | P14 | FR-P29, FR-P30 |
| K-17 | Palet 60/30/10 dengan cream kusam, navy, rose | P15 | FR-P34 |
| K-18 | Navbar atas mahasiswa, sidebar kiri staf | P16 | FR-P34 |
| K-19 | Keamanan dua tingkat: wajib selalu dan siap hosting lewat `.env` | P17 | NFR-P01–NFR-P12 |
| K-20 | Tes otomatis fitur kritis plus checklist manual | P18 | Bagian 9.2 |
| K-21 | Cari, filter kategori dan status, 6 kartu per halaman, favorit, profil riwayat dan sertifikat | P19 | FR-P16, FR-P20, FR-P21 |
| K-22 | Kehadiran ditandai admin, sertifikat PDF otomatis | P20 | FR-P26, FR-P27 |
| K-23 | Tiga fase, Fase 3 dapat dipotong | P21 | Bagian 12 |
| K-24 | Notifikasi hanya di layar. Kegiatan berpendaftar tidak dihapus permanen. WIB. Seeder satu akun per role dari `.env`. Satu tiket satu fitur utuh. Bahasa Indonesia. **Kategori dikelola admin.** | P22 | FR-P14, FR-P35, FR-P13 |

---

## Lampiran B — Asumsi PRD (AP-xx)

| ID | Asumsi | Cara memvalidasi |
|---|---|---|
| AP-01 | Persona belum divalidasi lapangan | Tanya calon pengguna |
| AP-02 | NIM berbentuk alfanumerik 8 sampai 20 karakter | Cocokkan dengan format NIM kampus |
| AP-03 | Reset password mahasiswa dilakukan admin atau superadmin (tidak ada email) | Persetujuan pengambil keputusan |
| AP-04 | Akun staf wajib ganti password saat login pertama | Persetujuan |
| AP-05 | Ambang IP: 20 percobaan login dan 10 registrasi per 15 menit | Uji di jaringan kampus |
| AP-06 | Maksimal 30 foto dokumentasi per kegiatan dan 12 foto per laporan | Uji beban PDF |
| AP-07 | Laporan boleh diunduh sebelum kegiatan selesai dengan penanda DRAF | Persetujuan |
| AP-08 | Sertifikat dibuat saat diunduh. Nomor `PKK/{tahun}/{id_kegiatan}/{urut 4 digit}`. Isi: nama, judul, tanggal, nomor. | Sepakati format dengan kampus |
| AP-09 | Pemantau tidak melihat kegiatan draft | Persetujuan |
| AP-10 | Kegiatan lama menjadi draft setelah migrasi | Persetujuan |
| AP-11 | CSS dan JS vanilla, font sistem, tanpa framework CSS | Disepakati tim |
| AP-12 | Anggaran gambar: daftar 6 kartu ≤ 300 KB, flyer ≤ 250 KB | Ukur pada data uji |
| AP-13 | Tiga fase masing-masing sekitar 2 minggu dari durasi sekitar 6 minggu | Sesuaikan jadwal nyata |
| AP-14 | GD di Laragon mendukung WebP, cadangan JPEG | Cek `gd_info()` |
| AP-15 | dompdf sebagai pembuat PDF | Uji di awal Fase 3 |
| AP-16 | Statistik publik hanya agregat tanpa data pribadi | Persetujuan |
| AP-17 | Server lokal Apache sehingga `.htaccess` berlaku | Cek konfigurasi Laragon tim |
| AP-18 | Mahasiswa yang batal boleh mendaftar lagi selama syarat daftar terpenuhi | Persetujuan |

---

## Lampiran C — Temuan Kode Repo (fakta, 19 Desember 2026)

| ID | Temuan | Tindak lanjut |
|---|---|---|
| TK-01 | `AdminFilter` hanya mengenal role `admin`. | FR-P07 |
| TK-02 | `kegiatan/detail.php` menampilkan foto dan tautan unggah setelah partial `footer` (setelah `</html>`). | AC-P17.3 |
| TK-03 | `FotoKegiatan::simpan` hanya menimpa kolom `foto`, berkas lama tidak dihapus. | FR-P15, AC-P15.4 |
| TK-04 | `Kegiatan::hapus` menghapus baris tanpa menghapus berkas poster. | AC-P13.4 |
| TK-05 | `Kegiatan::perbarui` tidak memakai pesan validasi kustom, berbeda dari `simpan`. | Satukan pada tiket kegiatan |
| TK-06 | Form kegiatan memakai daftar kategori tetap dan `echo` tanpa `esc()`. Aman hanya selama daftar berupa konstanta. | FR-P14, AC-P14.3 |
| TK-07 | `Database.php` berisi user `root` tanpa password di dalam kode. | NFR-P08 |
| TK-08 | `DemoUsersSeeder` menulis password demo di dalam kode. | FR-P35, AC-P35.3 |
| TK-09 | `App::$appTimezone` = `UTC`. | AC-P35.2 |
| TK-10 | Tidak ada rute `/`. | AC-P35.1 |
| TK-11 | Filter `csrf` dipasang per rute POST, bukan global. | NFR-P03 |
| TK-12 | `secureheaders` dan `forceGlobalSecureRequests` belum aktif. | NFR-P12 |
| TK-13 | Daftar kegiatan memuat semua baris tanpa paginasi. | FR-P16 |
| TK-14 | File latihan: `Profile`, `Sapa`, `PraktikumOop`, `Libraries/Produk`, dan view terkait. | FR-P35, dihapus oleh pemilik file |
| TK-15 | `Routing::$autoRoute = false`, rute eksplisit. | Dipertahankan |
| TK-16 | Login sudah meregenerasi sesi dan memakai `password_verify` dengan bcrypt. | Dipertahankan |

---

## Lampiran D — Definisi Selesai (setiap tiket)

- [ ] Tiket menyebut FR/NFR dan AC yang dipenuhi
- [ ] Fitur utuh: migrasi, controller, tampilan, tes
- [ ] Tes otomatis untuk bagian kritis lulus, termasuk kasus akses role yang tidak berhak
- [ ] Semua output memakai `esc()`, semua POST memakai `csrf`, tidak ada query dari input mentah
- [ ] Tidak ada kredensial di kode atau di riwayat commit
- [ ] Tampilan dicek di 360, 768, 1280 px
- [ ] Berkas milik anggota lain tidak diubah tanpa pemberitahuan
- [ ] Pull request ditinjau minimal satu anggota lain

---

## Lampiran E — Pertanyaan Terbuka

1. Format resmi laporan dan sertifikat dari kampus (jika ada).
2. Keputusan hosting online atau hanya demo localhost.
3. Persetujuan atas asumsi AP-03, AP-04, AP-07, AP-08, AP-09, AP-10, AP-18.
4. Apakah NIM memiliki format baku yang harus divalidasi (AP-02).
5. Pembagian tugas 4 anggota dan pembuatan tiket (dokumen rencana pengembangan).
