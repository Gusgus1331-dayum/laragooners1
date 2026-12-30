# Graph Report - laragooners1  (2026-12-30)

## Corpus Check
- 253 files · ~78,394 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 15, .css 3, .woff2 3)

## Summary
- 1287 nodes · 2351 edges · 172 communities (31 shown, 141 thin omitted)
- Extraction: 93% EXTRACTED · 7% INFERRED · 0% AMBIGUOUS · INFERRED: 175 edges (avg confidence: 0.88)
- Token cost: 692,778 input · 0 output

## Community Hubs (Navigation)
- Aturan Desain dan Contoh Halaman
- Pengelolaan Kegiatan
- Fitur Dokumen dan Pengawasan
- Unggah Poster dan Dokumentasi
- Paket Composer
- Helper Hak Akses Portal
- Konfigurasi Dasar Aplikasi
- Aturan Kerja dan Alur Git
- Riwayat Versi Portal
- Fitur Inti dan Role
- Pengaman Login Bertahap
- Fondasi Akun dan Login
- Struktur Tabel dan Migrasi
- Model Data Kegiatan
- Perangkat Tes Bersama
- Filter Role dan Keamanan
- Tes Kelola Akun
- Foto Kampus dan Tampilan
- Akun Mahasiswa v2.0
- Tes Log Aktivitas
- Akun Pengguna dan Staf
- Model Pendaftaran Kegiatan
- Tes Data Kampus
- Pencatat Aktivitas Controller
- Tes Migrasi Database
- Prinsip Keamanan Data
- Tes Pendaftaran dan Kuota
- Laporan dan Sertifikat PDF
- Login dan Profil
- Registrasi dan Favorit
- Pemindahan Akun ke Shield
- Rekap dan CSV
- Tes Hak Akses
- Controller Rekap
- Pengolah Gambar
- Sertifikat dan Penanganan Galat
- Jalur dan Bootstrap Aplikasi
- Tes Fondasi dan Akun Demo
- Panduan Pemasangan dan Tes
- Tes Data Kegiatan
- Tes Isi Acara
- Tes Keamanan
- Tes Sertifikat dan Kehadiran
- Konfigurasi Cache
- Kelola Akun Staf
- Alur Pendaftaran dan Kehadiran
- Migrasi Kelengkapan Kegiatan
- Keputusan Penyimpanan Gambar
- Tes Kesehatan Aplikasi
- Toolbar Debug
- Log Aktivitas
- Migrasi Tabel Kegiatan
- Seeder Kegiatan
- Seeder Mahasiswa
- Tes Daftar Publik
- Pembuat PDF
- Token Warna dan Font
- Tes Foto Profil
- Foto Profil
- Kelola Kategori
- Poster Contoh SVG
- Sesi dan Pesan Login
- Konfigurasi Validasi
- Skrip Halaman Galat
- Konfigurasi Kint
- Layanan dan Bantuan Akun Tes
- Konfigurasi Format
- Konfigurasi Logger
- Konfigurasi Mimes
- Migrasi CreateUsers
- Migrasi AddFotoToKegiatan
- Migrasi CreateLogAktivitas
- Migrasi AmankanKolomManual
- Migrasi CreateFavorit
- Migrasi SalinKolomManual
- Migrasi CreateSertifikat
- Migrasi CreateIsiAcara
- Migrasi TambahBukaDaftar
- Migrasi TambahDataPeserta
- Migrasi CreatePengajuanData
- Migrasi TambahFotoProfil
- Migrasi TambahBersertifikat
- Migrasi TambahAlamat
- Konfigurasi Auth
- Konfigurasi AuthGroups
- Konfigurasi Autoload
- Konfigurasi Cookie
- Konfigurasi ForeignCharacters
- Konfigurasi Modules
- Konfigurasi Publisher
- Konfigurasi Routing
- Konfigurasi Settings
- Poster Contoh Seminar
- Poster Contoh Workshop
- Konfigurasi DocTypes
- Konfigurasi Hostnames
- Konfigurasi Optimize
- Konfigurasi WorkerMode
- Poster Contoh Lomba
- Poster Contoh Pelatihan
- Poster Contoh Kunjungan

## God Nodes (most connected - your core abstractions)
1. `KegiatanModel` - 41 edges
2. `BuatAkun` - 39 edges
3. `BuatKegiatan` - 36 edges
4. `UserModel` - 29 edges
5. `Catatan Versi (CHANGELOG)` - 28 edges
6. `PengolahGambar` - 26 edges
7. `KelolaAkunTest` - 25 edges
8. `v2.0: akun mahasiswa dari kampus, keamanan, tata ulang` - 25 edges
9. `LoginThrottle` - 24 edges
10. `Auth` - 23 edges

## Surprising Connections (you probably didn't know these)
- `v2.0: akun mahasiswa dari kampus, keamanan, tata ulang` --references--> `DemoUsersSeeder`  [EXTRACTED]
  CHANGELOG.md → app/Database/Seeds/DemoUsersSeeder.php
- `Memasang pertama kali di Laragon` --references--> `DemoUsersSeeder`  [EXTRACTED]
  README.md → app/Database/Seeds/DemoUsersSeeder.php
- `v0.5: data kegiatan, kategori, status` --references--> `KegiatanSeeder`  [EXTRACTED]
  CHANGELOG.md → app/Database/Seeds/KegiatanSeeder.php
- `Memasang pertama kali di Laragon` --references--> `KegiatanSeeder`  [EXTRACTED]
  README.md → app/Database/Seeds/KegiatanSeeder.php
- `v2.0: akun mahasiswa dari kampus, keamanan, tata ulang` --references--> `MahasiswaSeeder`  [EXTRACTED]
  CHANGELOG.md → app/Database/Seeds/MahasiswaSeeder.php

## Import Cycles
- None detected.

## Hyperedges (group relationships)
- **Alur login dan pengamanan akun** — docs_prd_portal_kegiatan_kampus_fr_p01, docs_prd_portal_kegiatan_kampus_fr_p02, docs_prd_portal_kegiatan_kampus_fr_p03, docs_prd_portal_kegiatan_kampus_fr_p04, docs_prd_portal_kegiatan_kampus_fr_p06, claude_login_shield, claude_kunci_bertahap, claude_akun_data_kampus [INFERRED 0.85]
- **Pendaftaran, kehadiran, dan sertifikat** — docs_prd_portal_kegiatan_kampus_fr_p18, docs_prd_portal_kegiatan_kampus_transaksi_kuota, docs_prd_portal_kegiatan_kampus_fr_p26, docs_prd_portal_kegiatan_kampus_fr_p27, docs_prd_portal_kegiatan_kampus_tabel_pendaftaran, docs_prd_portal_kegiatan_kampus_tabel_sertifikat [INFERRED 0.95]
- **Sistem desain v1.5** — claude_token_warna, claude_portal_css, claude_font_funnel, claude_warna_kategori, claude_tiga_ukuran, claude_larangan_desain [INFERRED 0.95]
- **Halaman staf dengan sidebar kiri** — docs_desain_staf_dashboard, docs_desain_staf_kegiatan, docs_desain_staf_kegiatan_form, docs_desain_staf_pendaftar [EXTRACTED 1.00]
- **Halaman mahasiswa dengan navbar atas** — docs_desain_kegiatan, docs_desain_kegiatan_detail, docs_desain_kegiatan_saya, docs_desain_login, docs_desain_daftar [EXTRACTED 1.00]
- **Alur pembuatan poster dari judul** — docs_desain_contoh_d_gambar, docs_desain_contoh_d_acak, docs_desain_contoh_d_derau, docs_desain_contoh_d_lukis [EXTRACTED 1.00]
- **Geometric 3:4 Event Poster Set** — docs_desain_assets_poster_p1_seminar_bar_and_circle_poster, docs_desain_assets_poster_p2_lomba_diagonal_stripes_poster, docs_desain_assets_poster_p3_workshop_concentric_rings_poster, docs_desain_assets_poster_p4_pelatihan_dot_grid_poster, docs_desain_assets_poster_p5_kunjungan_mountain_and_sun_poster, docs_desain_assets_poster_placeholder_open_book_poster [INFERRED 0.95]

## Communities (172 total, 141 thin omitted)

### Community 0 - "Aturan Desain dan Contoh Halaman"
Cohesion: 0.06
Nodes (48): foto_kampus(), warna_kategori(), Contoh desain C dan D, gambar(), Desain C: kotak kontribusi, lukis(), lukisD(), Desain D: poster dari kode (+40 more)

### Community 1 - "Pengelolaan Kegiatan"
Cohesion: 0.10
Nodes (3): Dashboard, Kegiatan, KegiatanModel

### Community 2 - "Fitur Dokumen dan Pengawasan"
Cohesion: 0.09
Nodes (26): Sertifikat menjadi pilihan per kegiatan, Tombol Tandai semua hadir, v1.1: tanda hadir dan sertifikat, v1.2: narasumber, galeri, catatan acara, v1.3: laporan, rekap, CSV, AuditLogger, Fase 3 Dokumen dan pengawasan, FR-P17 Detail kegiatan publik (+18 more)

### Community 3 - "Unggah Poster dan Dokumentasi"
Cohesion: 0.12
Nodes (4): Dokumentasi, Narasumber, PosterKegiatan, PosterTest

### Community 4 - "Paket Composer"
Cohesion: 0.06
Nodes (32): autoload, autoload-dev, psr-4, exclude-from-classmap, psr-4, config, optimize-autoloader, preferred-install (+24 more)

### Community 5 - "Helper Hak Akses Portal"
Cohesion: 0.09
Nodes (18): adalah_peserta(), adalah_staf(), asal_peserta(), beranda(), boleh_kelola(), foto_profil(), gambar_kegiatan(), ikon() (+10 more)

### Community 6 - "Konfigurasi Dasar Aplikasi"
Cohesion: 0.09
Nodes (14): ContentSecurityPolicy, Cors, CURLRequest, Email, Encryption, Feature, Generators, Honeypot (+6 more)

### Community 7 - "Aturan Kerja dan Alur Git"
Cohesion: 0.09
Nodes (25): CLAUDE.md Project Instructions, Alur Git, graphify Trigger Instructions (.claude/CLAUDE.md), Definisi selesai, Aturan graphify query dan update, Tunggu jonjon menulis oke sebelum main, jonjon (pengambil keputusan), Mode malam (+17 more)

### Community 8 - "Riwayat Versi Portal"
Cohesion: 0.13
Nodes (28): Catatan Versi (CHANGELOG), Bagian Perlu dikerjakan, Status Segera (pendaftaran belum dibuka), v0.5: data kegiatan, kategori, status, v0.6: poster dan daftar publik, v1.0: akun staf, profil, dashboard, v1.0.1: migrasi tahan kolom ganda, v1.10: akun pengunjung luar dan statistik batang (+20 more)

### Community 9 - "Fitur Inti dan Role"
Cohesion: 0.10
Nodes (23): Akun pengunjung luar, Pilihan siapa yang boleh mendaftar, v0.7: pendaftaran, favorit, Kegiatan Saya, Fase 2 Inti, FR-P08 Kelola akun staf, FR-P13 CRUD kegiatan, FR-P16 Daftar kegiatan publik, FR-P18 Pendaftaran kegiatan (+15 more)

### Community 11 - "Fondasi Akun dan Login"
Cohesion: 0.10
Nodes (20): v0.2: tampilan baru, AdminLTE dicopot, v0.3: akun, role, Shield, v0.4: pengaman login, Ingat saya 7 hari, hanya mahasiswa, Kunci login per akun, bertahap, Larangan desain (framework CSS, CDN, gradasi, putih murni, emoji), Fase 1 Fondasi, FR-P02 Login email dan password (+12 more)

### Community 12 - "Struktur Tabel dan Migrasi"
Cohesion: 0.09
Nodes (23): Foto profil semua akun, v0.1: persiapan proyek, File latihan boleh dihapus, Pindahkan akun lama tanpa kehilangan baris, FR-P14 Kelola kategori, FR-P35 Pembersihan dan migrasi repo, NFR-P17 Zona waktu dan bahasa, R-08 Risiko: Migrasi data lama gagal (+15 more)

### Community 13 - "Model Data Kegiatan"
Cohesion: 0.11
Nodes (5): DokumentasiModel, FavoritModel, KategoriModel, {closure#1}(), NarasumberModel

### Community 14 - "Perangkat Tes Bersama"
Cohesion: 0.13
Nodes (3): ExampleSessionTest, BuatAkun, UnggahGambar

### Community 15 - "Filter Role dan Keamanan"
Cohesion: 0.13
Nodes (4): Filters, HeaderAmanFilter, RoleFilter, TertutupFilter

### Community 17 - "Foto Kampus dan Tampilan"
Cohesion: 0.15
Nodes (3): FotoKampus, berkas_foto_kampus(), TampilanTest

### Community 18 - "Akun Mahasiswa v2.0"
Cohesion: 0.14
Nodes (17): Mahasiswa masuk dengan NIM dan sandi awal, wajib ganti, Browser menolak skrip luar (CSP) dan bingkai situs lain, Alat pengembang tidak menyimpan kata sandi, writable/mahasiswa.csv data kampus asli, Pengajuan ubah data lewat persetujuan admin, v2.0: akun mahasiswa dari kampus, keamanan, tata ulang, Akun mahasiswa berasal dari data kampus, FR-P01 Registrasi mahasiswa (+9 more)

### Community 21 - "Model Pendaftaran Kegiatan"
Cohesion: 0.18
Nodes (3): {closure#1}(), {closure#2}(), PendaftaranModel

### Community 24 - "Tes Migrasi Database"
Cohesion: 0.21
Nodes (3): ExampleDatabaseTest, MigrasiKolomManualTest, ExampleModel

### Community 25 - "Prinsip Keamanan Data"
Cohesion: 0.15
Nodes (14): Ganti sandi mengeluarkan semua perangkat lain, Aturan kode, Role dan kepemilikan dicek di server, rute baru tertutup, Kredensial hanya di .env, Pendaftaran memakai transaksi dan penguncian baris, NFR-P01 SQL injection, NFR-P05 Otorisasi dan IDOR, NFR-P06 Race kuota (+6 more)

### Community 27 - "Laporan dan Sertifikat PDF"
Cohesion: 0.18
Nodes (3): View, Mahasiswa, Sertifikat

### Community 29 - "Registrasi dan Favorit"
Cohesion: 0.18
Nodes (3): BaseController, Favorit, Registrasi

### Community 33 - "Controller Rekap"
Cohesion: 0.24
Nodes (3): Rekap, tanggal(), {closure#2}()

### Community 38 - "Panduan Pemasangan dan Tes"
Cohesion: 0.25
Nodes (11): Database kerja db_portal_kampus, Database tes db_portal_test, Perubahan struktur selalu lewat migrasi baru, composer test, Memasang pertama kali di Laragon, Running Application Tests, CodeIgniter\Test\CIUnitTestCase, Code coverage dengan XDebug (+3 more)

### Community 47 - "Keputusan Penyimpanan Gambar"
Cohesion: 0.20
Nodes (6): Poster di public/uploads/poster, dokumentasi di writable, FR-P15 Poster kartu dan flyer, NFR-P04 Upload dan path traversal, R-02 Risiko: dompdf memori atau WebP, R-03 Risiko: GD tanpa WebP, TK-03 Poster lama tidak dihapus saat diganti

### Community 48 - "Tes Kesehatan Aplikasi"
Cohesion: 0.33
Nodes (3): App, ConfigReader, HealthTest

### Community 56 - "Token Warna dan Font"
Cohesion: 0.25
Nodes (7): Funnel Display dan Funnel Sans, file lokal, Foto kampus lewat /foto-kampus, Token warna terang dan gelap, warna_kategori() per kategori, Funnel Font License (OFL 1.1), The Funnel Project Authors, SIL Open Font License 1.1

### Community 61 - "Poster Contoh SVG"
Cohesion: 0.29
Nodes (7): Seminar Poster (rising bars over red circle), Navy, Crimson and Cream Poster Palette (#1B2A49, #B83B5E, #EDE4D3), Lomba Poster (alternating diagonal stripes), Workshop Poster (concentric rings under navy band), Pelatihan Poster (dot grid of varying sizes), Kunjungan Poster (two peaks and a sun), Placeholder Poster (open book outline over red band)

### Community 65 - "Skrip Halaman Galat"
Cohesion: 0.53
Nodes (4): getFirstChildWithTagName(), getHash(), init(), showTab()

### Community 94 - "Poster Contoh Seminar"
Cohesion: 0.67
Nodes (3): Abstract Geometric Poster (crimson circle above six cream bars on navy, no text), Circle and Vertical Bars Motif, Flat Navy, Crimson and Cream Palette

### Community 95 - "Poster Contoh Workshop"
Cohesion: 0.67
Nodes (3): Abstract Concentric Rings Poster (3:4, no text), Concentric Rings Motif, Navy, Crimson and Cream Flat Palette

## Knowledge Gaps
- **58 isolated node(s):** `graphify Trigger Instructions (.claude/CLAUDE.md)`, `NFR-P01 SQL injection`, `NFR-P15 Aksesibilitas`, `R-01 Risiko: Jadwal tidak cukup`, `R-04 Risiko: Penguncian IP kampus bersama` (+53 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 417 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **141 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `v2.0: akun mahasiswa dari kampus, keamanan, tata ulang` connect `Akun Mahasiswa v2.0` to `Fitur Dokumen dan Pengawasan`, `Tes Fondasi dan Akun Demo`, `Riwayat Versi Portal`, `Fitur Inti dan Role`, `Fondasi Akun dan Login`, `Seeder Mahasiswa`, `Prinsip Keamanan Data`?**
  _High betweenness centrality (0.109) - this node is a cross-community bridge._
- **What connects `graphify Trigger Instructions (.claude/CLAUDE.md)`, `NFR-P01 SQL injection`, `NFR-P15 Aksesibilitas` to the rest of the system?**
  _58 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Aturan Desain dan Contoh Halaman` be split into smaller, more focused modules?**
  _Cohesion score 0.05974025974025974 - nodes in this community are weakly interconnected._
- **Why does `KegiatanModel` connect `Pengelolaan Kegiatan` to `Pengaman Login Bertahap`, `Model Data Kegiatan`, `Perangkat Tes Bersama`, `Akun Pengguna dan Staf`, `Pembuat PDF`, `Seeder Kegiatan`, `Pencatat Aktivitas Controller`, `Laporan dan Sertifikat PDF`, `Registrasi dan Favorit`, `Rekap dan CSV`?**
  _High betweenness centrality (0.103) - this node is a cross-community bridge._
- **Should `Pengelolaan Kegiatan` be split into smaller, more focused modules?**
  _Cohesion score 0.09988385598141696 - nodes in this community are weakly interconnected._
- **Why does `KegiatanSeeder` connect `Seeder Kegiatan` to `Riwayat Versi Portal`, `Panduan Pemasangan dan Tes`, `Perangkat Tes Bersama`?**
  _High betweenness centrality (0.099) - this node is a cross-community bridge._
- **Should `Fitur Dokumen dan Pengawasan` be split into smaller, more focused modules?**
  _Cohesion score 0.09309309309309309 - nodes in this community are weakly interconnected._