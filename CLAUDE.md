# Portal Kegiatan Kampus

Portal kegiatan kampus STMIK Palangka Raya. CodeIgniter 4.7, PHP 8.2+, MySQL, Laragon di Windows. Berjalan di localhost.

## Peran

- **jonjon**: pengambil keputusan. Tidak menulis kode. Jelaskan dengan bahasa Indonesia sederhana dan ringkas.
- **Kamu**: mengerjakan seluruh kode, tes, Git, dan catatan versi.
- **Tim**: quality control. Mereka mencoba hasil dan melapor lewat jonjon.

## Baca dulu

1. `docs/STATUS.md`: posisi kerja terakhir. Baca di awal setiap sesi.
2. `docs/PRD-Portal-Kegiatan-Kampus.MD`: fitur, aturan bisnis, rute, dan kriteria penerimaan (AC). Baca bagian yang terkait fitur yang sedang dikerjakan.
3. `docs/desain/desain.md`: aturan tampilan. Baca sebelum menyentuh view atau CSS.

Jika sumber bertentangan, urutannya: perintah terbaru jonjon, file ini, PRD, lalu desain.md.

## Keputusan yang mengubah PRD

- **Login memakai CodeIgniter Shield.** Ikuti dokumentasi resminya dan cek kecocokan versinya. Manfaatkan fitur bawaannya sebelum menulis kode sendiri.
- **Tabel `users` lama bisa bentrok dengan milik Shield.** Pindahkan akun lama tanpa kehilangan baris.
- **Kunci login per akun, bertahap.** Gagal ke-5: 30 detik. Ke-6: 2 menit. Ke-7: 5 menit. Ke-8 dan seterusnya: 15 menit. Hitungan reset setelah login berhasil atau 24 jam tanpa gagal. Batas per IP dan pesan generik tetap mengikuti PRD. Ini mengganti AC-P03.1 dan AC-P03.2.
- **"Ingat saya" 7 hari, hanya untuk mahasiswa.** Staf tidak mendapat opsi ini.
- **Akun mahasiswa berasal dari data kampus** (`MahasiswaSeeder`), masuk dengan NIM. Nama, NIM, dan prodi tidak bisa diubah pemiliknya. Pendaftaran hanya untuk pengunjung luar. Ini mengganti FR-P01 untuk mahasiswa.
- **Tidak ada tiket, pembagian 4 orang, atau peninjau pull request.** Gantinya adalah alur Git di bawah.
- **AdminLTE dan Bootstrap dicopot**, diganti `portal.css`. Nama `app.css` di PRD berarti `portal.css`. Keputusan ini sudah final, walau desain.md masih menulis perlu persetujuan.
- **Poster disimpan di `public/uploads/poster/`** sesuai PRD, bukan `writable/` seperti di desain.md. Dokumentasi acara tetap di `writable/`.
- **File latihan boleh dihapus**: Profile, Sapa, PraktikumOop, Libraries/Produk, dan view terkait. Cek dulu tidak ada fitur kegiatan yang memakainya.

## Desain

Tampilan v1.5. Aturannya `docs/desain/desain.md`. Jangan merancang ulang. Palet, rak buku, dan font di PRD (K-17, AC-P34.1, AC-P16.2) sudah tidak berlaku.

| Token | Terang | Gelap | Untuk |
|---|---|---|---|
| `--latar` | `#E3E6EB` | `#10152A` | Halaman |
| `--muka` | `#F3F5F8` | `#1A2140` | Input, dialog, menu geser |
| `--tinta` | `#1C212B` | `#E9ECF7` | Teks |
| `--redup` | `#4C5361` | `#AAB3D0` | Teks sekunder |
| `--aksi` | `#2A45D0` | `#8FA8FF` | Tombol utama, pilihan aktif, angka penting |
| `--sisi` | `#17256B` | `#0A0E1F` | Sidebar staf |
| `--kepala` | `#17256B` | `#2A3768` | Kepala tabel |

- Latar halaman tetap abu. Tombol utama biru dan selalu berisi penuh. Tiap kategori punya warna sendiri (`warna_kategori()`), dipakai di blok tanggal, tabel, kegiatan utama, dan panel pendaftaran. Hijau dan jingga hanya untuk kotak Statistik. Hijau, kuning, dan merah status hanya untuk pesan dan lencana.
- Jangan membuat gambar atau poster lewat kode (keputusan jonjon). Kegiatan tanpa poster menampilkan tempat kosong 3:4. Poster dan foto unggahan tidak pernah dipotong.
- Foto kampus diunggah admin lewat `/foto-kampus`, tampil di halaman masuk dan halaman buat akun, tidak di dashboard.
- Selalu pakai token, bukan hex langsung. Judul memakai Funnel Display, isi memakai Funnel Sans, keduanya file lokal.
- Mahasiswa: menu atas dan daftar kegiatan per bulan. Staf: sidebar kiri dan tabel.
- Wajib benar di 360, 768, dan 1280 px, pada mode terang dan gelap.
- Dilarang: framework CSS, CDN, gradasi, latar putih murni, ikon emoji.

## Aturan kode

- Ikuti gaya repo: nama kelas dan metode berbahasa Indonesia, `validateData()`, rute eksplisit.
- Controller tipis. Aturan bisnis ada di Model atau Library supaya bisa dites.
- Query lewat Query Builder atau bind parameter. Output lewat `esc()`. Setiap POST memakai CSRF.
- Role dan kepemilikan data selalu dicek di server. Rute baru tertutup kecuali role-nya didaftarkan.
- Pendaftaran kegiatan memakai transaksi dan penguncian baris supaya kuota tidak jebol.
- Kredensial hanya di `.env`. Tambahkan contoh tanpa nilai asli di `.env.example`.

## Database

- Database kerja: `db_portal_kampus`. Ekspor cadangannya ke `writable/backup/` sebelum migrasi, dan pastikan folder itu diabaikan Git.
- Tes memakai database terpisah, `db_portal_test`. Tes tidak boleh menyentuh database kerja.
- Jangan menjalankan `migrate:refresh`, `migrate:rollback`, `DROP`, atau `TRUNCATE` di database kerja tanpa izin jonjon.
- Perubahan struktur selalu lewat migrasi baru, bukan mengedit migrasi lama.

## Alur Git

1. Cek `git status`. Jika ada perubahan yang bukan buatanmu, tanya jonjon dulu.
2. Sebelum perubahan pertama proyek, buat dan push tag `v0.0-awal` dari `main`.
3. Buat branch dari `main`, misalnya `fitur/login`. Satu fitur utuh menjadi satu commit atau lebih dengan pesan jelas dan ID FR.
4. Jalankan `composer test`. Push branch, lalu beri jonjon langkah mengetes di browser.
5. **Berhenti. Tunggu jonjon menulis "oke".** Hanya itu izin untuk masuk ke `main`.
6. Setelah "oke": perbarui `CHANGELOG.md`, gabungkan ke `main`, buat tag, lalu push `main` beserta tag-nya.

**Nomor versi.** Rilis fitur menaikkan angka kedua (`v0.1`, `v0.2`). Perbaikan bug saja menaikkan angka ketiga (`v0.2.1`). Fase 1 dan 2 lengkap menjadi `v1.0`.

**Isi CHANGELOG per versi.** Tanggal, lalu bagian Ditambah, Diubah, Diperbaiki, dan Dihapus. Tulis supaya tim nonteknis paham. Sebutkan jika tim perlu menjalankan `composer install` atau `php spark migrate`. Pakai isi yang sama sebagai pesan tag.

**Dilarang:** force push, menghapus atau memindahkan tag, meng-commit `.env`, commit langsung ke `main` di luar langkah 6.

## Mode malam

Berlaku saat jonjon menulis "mode malam". Dia sedang tidur dan tidak bisa menjawab.

- Kerjakan rencana yang sudah disetujui secara berurutan di satu branch, misalnya `fase-1`. Commit dan push setiap satu fitur selesai dan tesnya lulus.
- Jangan menggabungkan ke `main` dan jangan membuat tag.
- Untuk pilihan kecil, ambil opsi paling sederhana dan catat di STATUS. Untuk pilihan yang berisiko atau sulit dibatalkan, lewati, catat pertanyaannya, lalu lanjut ke fitur yang tidak bergantung padanya.
- Jika tes yang sama gagal setelah 3 cara perbaikan, catat penyebabnya dan pindah ke fitur lain. Jangan menghapus atau melemahkan tes supaya lulus.
- Jangan memulai fase berikutnya.

## Definisi selesai

- Semua AC fitur itu terpenuhi.
- Tes otomatis ada untuk login, hak akses, kuota, dan upload, termasuk kasus role yang tidak berhak.
- `composer test` lulus. Jika ada yang gagal atau belum dicek, katakan apa adanya.
- Halaman dibuka di 3 ukuran layar dan 2 mode warna. Jika tidak bisa membukanya sendiri, minta jonjon mengeceknya.
- `docs/STATUS.md` diperbarui: selesai, sedang dikerjakan, pertanyaan untuk jonjon, langkah berikutnya. Maksimal satu halaman.

## Skill

- **ponytail**: saat menulis kode. Kode harus sesederhana mungkin, tetapi AC, keamanan, dan tes tidak boleh dipangkas.
- **modern-web-guidance**: saat membuat HTML, CSS, atau JavaScript.
- **unslop**: sekali di akhir Fase 2 untuk memoles. Palet, font, dan tata letak tidak boleh diubah.

Jika sebuah skill tidak terpasang, lanjut tanpa skill itu dan beri tahu jonjon.

## graphify

This project has a knowledge graph at graphify-out/ with god nodes, community structure, and cross-file relationships.

Rules:
- When graphify-out/graph.json exists, run `graphify query "<question>"` before your first grep, search or source-file read for a codebase question, and put this rule in every subagent prompt that explores code. Read raw files only for lines the graph or an earlier read already located. Use `graphify path "<A>" "<B>"` for relationships and `graphify explain "<concept>"` for focused concepts. When the answer is under a Markdown heading, `graphify section "<heading>"` prints that section's text, so the .md need not be opened. These return a scoped subgraph, usually much smaller than GRAPH_REPORT.md or raw grep output.
- If graphify-out/wiki/index.md exists, use it for broad navigation instead of raw source browsing.
- Read graphify-out/GRAPH_REPORT.md only for broad architecture review or when query/path/explain do not surface enough context.
- After modifying code, run `graphify update .` to keep the graph current (AST-only, no API cost).
- A committed graphify-out/graph.json is rewritten whole on every build, so a large diff to it in a pull request is expected. Do not flag it as churn or suggest skipping the graph rebuild or its hooks.
