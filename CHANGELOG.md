# Catatan Versi

## v2.0.3 - 31 Desember 2026

Merapikan proyek untuk dikumpulkan. Tampilan dan fitur portal tidak berubah.

Tim cukup `git pull`. Tidak perlu `composer install` atau `php spark migrate`.

### Diubah
- Daftar dokumen di `README.md` dan pengantar `docs/desain/desain.md` disesuaikan dengan file yang masih ada.

### Dihapus
- Alat graphify beserta peta proyeknya (`.claude/` dan `graphify-out/`).
- Catatan kerja `CLAUDE.md` dan `docs/STATUS.md`.
- Halaman contoh desain lama di `docs/desain/`. Aturan desainnya tetap ada di `desain.md`.
- File bawaan CodeIgniter yang tidak dipakai: `builds`, `preload.php`, tes contoh, dan `.gitkeep`.

## v2.0.2 - 30 Desember 2026

Claude memakai peta proyek hanya saat memang menghemat token. Tampilan dan fitur portal tidak berubah.

Tim cukup `git pull`. Tidak perlu `composer install` atau `php spark migrate`, dan tidak ada yang perlu dites di browser.

### Diubah
- Peta proyek dipakai untuk mengubah logika seperti login, kuota, dan sertifikat. Untuk tampilan, Claude langsung membuka filenya.
- Peta diperbarui sekali sebelum push terakhir, bukan setiap perubahan. Membuat ulang peta dari nol perlu izin jonjon.

### Dihapus
- Pengingat otomatis graphify, karena berjalan setiap kali Claude mencari atau membuka file.

## v2.0.1 - 30 Desember 2026

Peta proyek untuk membantu Claude mencari kode. Tampilan dan fitur portal tidak berubah.

Tim cukup `git pull`. Tidak perlu `composer install` atau `php spark migrate`, dan tidak ada yang perlu dites di browser.

### Ditambah
- Peta proyek dan laporannya di `graphify-out/`, dibuat dengan alat bernama graphify. Tim tidak perlu memasang alat ini.
- Aturan pakai peta itu untuk Claude, di `CLAUDE.md` dan folder `.claude/`.

### Diubah
- Berkas sementara graphify tidak ikut ke Git.
- Catatan kata sandi admin lama di `docs/STATUS.md` diperbarui: sudah tidak dipakai akun mana pun di laptop jonjon. Laptop lain yang memasang portal ini perlu mengganti `seed.demo.password` sendiri.

## v2.0 - 29 Desember 2026

Mahasiswa langsung masuk dengan NIM tanpa mendaftar. Portal juga diperiksa keamanannya, dan halaman masuk, profil, detail kegiatan, serta dashboard ditata ulang.

Yang perlu dilakukan tim setelah `git pull`:
1. Cadangkan database.
2. Jalankan `composer install`, lalu `php spark migrate`.
3. Tambahkan `seed.mahasiswa.password = "..."` di `.env` (minimal 8 karakter, huruf dan angka), lalu jalankan `php spark db:seed MahasiswaSeeder`.
4. Ganti nilai `seed.demo.password` di `.env`, lalu jalankan `php spark db:seed DemoUsersSeeder`. Kata sandi admin yang lama masih terbaca di riwayat Git.
5. Hapus semua berkas `.json` di `writable/debugbar/`. Isinya bisa memuat kata sandi yang pernah diketik.
6. Tekan Ctrl+F5 sekali di browser.

Nama, NIM, dan prodi mahasiswa bisa dilihat admin dan superadmin di menu Akun, lalu Peserta. Kata sandi awal semua mahasiswa sama, jadi pakai data contoh dulu, jangan data asli.

### Ditambah
- Akun mahasiswa dari data kampus, dengan 30 data contoh. Mahasiswa masuk dengan NIM dan kata sandi awal, lalu wajib menggantinya sekali.
- Data kampus yang asli bisa ditaruh di `writable/mahasiswa.csv` (kolom `nim`, `nama`, `prodi`). Berkas itu tidak ikut ke Git. Menjalankan perintahnya lagi menambah mahasiswa baru dan memperbarui nama serta prodi.
- Isian alamat di profil. Hanya terlihat pemiliknya dan admin.
- Tombol "Tutup" untuk kembali ke halaman sebelumnya. Saringan dan posisi baca di daftar kegiatan tidak hilang.
- Foto profil dan foto dokumentasi membesar saat diklik. Foto dokumentasi bisa digeser ke foto berikutnya.
- Halaman masuk dan buat akun menampilkan foto kampus dan tiga kegiatan yang masih dibuka.
- Tombol "Lihat" untuk memeriksa kata sandi yang diketik.
- Pilihan "Sertifikat" di form kegiatan: ada atau tidak ada.

### Diubah
- Form daftar hanya untuk pengunjung luar: nama, asal, email, dan kata sandi. Foto bisa ditambahkan di Profil setelah masuk.
- Nama, NIM, dan prodi mahasiswa tidak bisa diubah. Mahasiswa hanya mengubah alamat, telepon, email, foto, dan kata sandi.
- Pengunjung luar bebas mengubah profilnya, termasuk nama. Nama lamanya tercatat di Log aktivitas.
- Halaman Profil dibagi tiga: Data diri, Kontak (atau Ubah profil untuk pengunjung luar), dan Kata sandi.
- Halaman detail kegiatan dibaca seperti lembar laporan. Narasumber, foto, dan catatan acara langsung terlihat, dengan tautan ke isi lengkapnya.
- Dashboard admin berisi tugas, ringkasan angka, dan kegiatan terdekat. Foto kampus hanya diatur dari menu Foto kampus.
- Menu samping staf dikelompokkan dan diberi ikon.
- Favorit menjadi tab di Kegiatan saya. Alamat lamanya tetap berfungsi.
- Sertifikat hanya tersedia untuk kegiatan yang memang memberikannya. Kegiatan lama dianggap tanpa sertifikat, kecuali yang sertifikatnya sudah pernah diunduh. Admin bisa mengubahnya di form kegiatan.
- Foto profil disimpan lebih besar supaya tidak buram saat dibuka. Foto lama perlu diunggah ulang supaya tajam.

### Diperbaiki
- Tombol tema sekarang menulis mode yang akan dipilih: "Mode terang" saat sedang gelap, dan sebaliknya.
- Alat bantu pengembang tidak lagi menyimpan kata sandi dan data login di `writable/debugbar/`.
- Halaman error tidak lagi menampilkan isi `.env`.
- Berkas proyek seperti `.env` dan `.git` tidak bisa dibuka lewat alamat Laragon.
- Mengganti atau mereset kata sandi mengeluarkan akun itu dari semua perangkat lain.
- Menebak kata sandi dari halaman Profil dibatasi seperti di halaman masuk.
- Browser menolak skrip dari luar portal, dan portal tidak bisa ditempel di dalam situs lain.

### Dihapus
- Halaman Favorit yang terpisah.
- Pengajuan ubah data lewat persetujuan admin, karena data mahasiswa sekarang dari kampus.

## v1.13.2 - 28 Desember 2026

Tombol Keluar lebih mudah ditemukan.

Tim cukup `git pull`, lalu tekan Ctrl+F5 sekali di browser. Tidak perlu `composer install`. Yang datang dari v1.12 tetap perlu `php spark migrate` untuk v1.13.

### Diubah
- Keluar sekarang berupa tombol berwarna dengan ikon, di menu mahasiswa, orang luar, dan staf.
- Di menu staf, tombolnya menempel di bagian bawah, jadi terlihat tanpa menggulir.
- Di HP dan tablet, tombol Keluar juga ada di atas halaman Profil.

## v1.13.1 - 28 Desember 2026

Foto kampus tidak buram lagi.

Tim cukup `git pull`, lalu tekan Ctrl+F5 sekali di browser. Tidak perlu `composer install`. Yang datang dari v1.12 tetap perlu `php spark migrate` untuk v1.13. Foto kampus yang lama perlu diunggah ulang supaya tajam.

### Diubah
- Foto kampus boleh sampai 5 MB. Jika pengaturan PHP di laptop lebih kecil, halamannya menampilkan batas yang berlaku. Unggahan lain tetap 2 MB.

### Diperbaiki
- Foto kampus disimpan selebar 2560 piksel, dari sebelumnya 1400 piksel, jadi tidak buram saat memenuhi layar.

## v1.13 - 28 Desember 2026

Akun punya foto profil, akun staf dibuat dengan kata sandi sendiri, dan halaman masuk bisa memakai foto kampus.

Tim perlu menjalankan `php spark migrate` setelah `git pull`. Cadangkan database dulu, lalu tekan Ctrl+F5 sekali di browser. Tidak perlu `composer install`.

### Ditambah
- Foto profil untuk semua akun, boleh kosong. Bisa diisi saat daftar atau di halaman Profil. Hanya terlihat oleh pemiliknya, admin, dan superadmin.
- Jendela "Atur foto" untuk menggeser dan memperbesar foto supaya pas di lingkaran. Foto HP yang lebih dari 2 MB otomatis dikecilkan.
- Menu "Foto kampus" di samping kiri untuk admin dan superadmin.
- Isian kata sandi di form "Buat akun staf".

### Diubah
- Superadmin menentukan sendiri kata sandi awal akun staf. Staf tetap wajib menggantinya saat pertama masuk.
- Foto kampus menjadi latar halaman masuk dan buat akun. Di sana tepinya bisa terpotong.
- CSV rekap dan peserta punya judul, nomor, dan tanggal berbahasa Indonesia. Rekap kegiatan juga berisi lokasi, persentase kehadiran, dan baris total.
- Warna mode gelap menjadi biru malam.

### Diperbaiki
- NIM yang berupa angka panjang tidak lagi berubah saat CSV dibuka di Excel.
- Menjalankan tes saat database tes bermasalah tidak lagi menghapus poster dan foto asli.

## v1.12 - 28 Desember 2026

Laporan PDF kegiatan lebih rapi dan mudah dibaca.

Tim tidak perlu menjalankan `composer install` atau `migrate`. Cukup `git pull`.

### Ditambah
- Ringkasan, poster, alur waktu, dan persentase kehadiran di laporan PDF.
- Nomor dan keterangan di setiap foto, serta nama kegiatan dan nomor halaman di bawah setiap halaman.

### Diubah
- Laporan PDF disusun menjadi delapan bagian bernomor dengan kop di halaman pertama.
- Foto di laporan tampil dua per baris, jadi lebih besar. Ukuran berkasnya tetap ringan.

## v1.11 - 28 Desember 2026

Nama, NIM, dan prodi tidak bisa diganti sembarangan lagi.

Tim perlu menjalankan `php spark migrate` setelah `git pull`. Cadangkan database dulu, lalu tekan Ctrl+F5 sekali di browser. Tidak perlu `composer install`.

### Ditambah
- Pengajuan ubah data di halaman Profil. Peserta mengisi data yang benar dan alasannya, lalu admin menyetujui atau menolak.
- Permintaan ubah data tampil di dashboard admin dan di menu Peserta.
- Peserta bisa mengganti email sendiri dengan memasukkan kata sandi.
- Pengingat di form daftar untuk memeriksa data sebelum akun dibuat.

### Diubah
- Nama, NIM, dan prodi mahasiswa terkunci setelah akun dibuat. Nama pengunjung luar juga terkunci. Nomor telepon dan asal tetap bebas diubah.
- Akun lama yang belum punya NIM atau prodi mengisinya lewat pengajuan.

## v1.10 - 28 Desember 2026

Orang luar kampus bisa punya akun dan ikut kegiatan, dan statistik lebih mudah dibaca.

Tim perlu menjalankan `php spark migrate` setelah `git pull`. Cadangkan database dulu, lalu tekan Ctrl+F5 sekali di browser. Tidak perlu `composer install`.

Semua kegiatan lama khusus untuk mahasiswa sampai admin mengubahnya lewat tombol Ubah.

### Ditambah
- Akun pengunjung luar. Mereka mendaftar dengan nama, asal, email, dan kata sandi, tanpa NIM.
- Program studi (TI, SI, MI) untuk mahasiswa. Nomor telepon bisa diisi di profil dan boleh kosong.
- Pilihan wajib "Siapa yang boleh mendaftar" di form kegiatan: mahasiswa dan pengunjung luar, atau khusus mahasiswa.
- Saringan "Terbuka untuk umum" di daftar kegiatan. Bisa dipakai tanpa masuk.
- Tombol "Tandai semua hadir". Peserta yang sudah ditandai tidak hadir tidak ikut berubah.
- Pencarian nama atau NIM di daftar pendaftar.
- Petunjuk lupa kata sandi di halaman masuk.

### Diubah
- Halaman Statistik memakai grafik batang: kegiatan per bulan, peserta hadir per bulan, dan kegiatan per kategori.
- Menu "Mahasiswa" untuk admin menjadi "Peserta", berisi mahasiswa dan pengunjung luar.
- Ekspor CSV peserta punya kolom "Prodi atau asal".

## v1.9 - 28 Desember 2026

Mahasiswa bisa masuk memakai NIM.

Tim tidak perlu menjalankan `composer install` atau `migrate`. Cukup `git pull`.

### Ditambah
- Mahasiswa bisa masuk dengan NIM atau email, memakai kata sandi yang sama. Staf tetap memakai email. Akun lama yang belum punya NIM juga tetap memakai email.

### Diubah
- Pesan gagal masuk sekarang menyebut NIM dan email. Salah kata sandi lewat NIM atau email dihitung bersama untuk akun yang sama.

### Dihapus
- Tiga poster lama di `public/uploads/kegiatan/`. Kegiatan yang masih memakainya menampilkan "Belum ada poster" sampai diunggah poster baru.

## v1.8 - 28 Desember 2026

Pendaftaran punya tanggal dibuka, dan urutan tanggalnya tidak bisa terbalik lagi.

Tim perlu menjalankan `php spark migrate` setelah `git pull`. Cadangkan database dulu, lalu tekan Ctrl+F5 sekali di browser. Tidak perlu `composer install`.

### Ditambah
- Isian "Pendaftaran dibuka" di form kegiatan. Boleh dikosongkan kalau langsung dibuka.
- Status "Segera" untuk kegiatan yang pendaftarannya belum dibuka. Mahasiswa bisa melihat tanggal bukanya, tetapi belum bisa mendaftar.

### Diubah
- Isian "Mulai" dan "Selesai" menjadi "Acara mulai" dan "Acara selesai", supaya tidak tertukar dengan tanggal pendaftaran.

### Diperbaiki
- Tanggal pendaftaran ditutup harus setelah tanggal dibuka. Form langsung memberi tahu kalau urutan tanggalnya salah.

## v1.7 - 28 Desember 2026

Poster bisa dihapus, dan foto yang dihapus benar-benar hilang.

Tim tidak perlu menjalankan `composer install` atau `migrate`. Cukup `git pull`.

### Ditambah
- Tombol "Hapus poster" di halaman Ganti poster, untuk admin dan superadmin. Kegiatannya tetap ada.

### Diperbaiki
- Poster, foto narasumber, dan foto kampus yang sudah dihapus tidak bisa dibuka lagi dari alamat lamanya. Browser yang pernah membukanya sebelum versi ini mungkin masih menyimpan salinannya sampai riwayatnya dibersihkan.

## v1.6 - 28 Desember 2026

Dashboard admin menunjukkan apa yang perlu diurus.

Tim tidak perlu menjalankan `composer install` atau `migrate`. Setelah `git pull`, tekan Ctrl+F5 sekali di browser.

### Ditambah
- Bagian "Perlu dikerjakan" di dashboard: kegiatan yang belum ditandai hadir, belum ada poster, dan masih draft. Klik kegiatannya untuk langsung mengurusnya. Hanya untuk admin dan superadmin.

## v1.5 - 28 Desember 2026

Tampilan baru di semua halaman, dan admin bisa memasang foto kampus.

Tim tidak perlu menjalankan `composer install` atau `migrate`. Setelah `git pull`, tekan Ctrl+F5 sekali di browser.

### Ditambah
- Foto kampus. Admin dan superadmin mengunggahnya dari dashboard. Fotonya juga tampil di halaman masuk dan buat akun.
- Beranda menampilkan besar kegiatan terdekat yang masih dibuka.
- Halaman detail punya panel berisi sisa kursi, batas daftar, dan tombol daftar.
- Halaman Statistik punya kotak per hari, 21 minggu ke belakang sampai 8 minggu ke depan. Isinya bisa dibuka sebagai tabel.
- Setiap kategori punya warna sendiri.

### Diubah
- Warna, huruf, dan tata letak baru untuk mode terang dan gelap. Mode terang dibuat lebih redup supaya nyaman di mata.
- Tombol lebih tegas dan berikon. Hapus, batalkan, dan nonaktifkan berwarna merah.
- Tabel staf punya bingkai, kepala tabel biru tua, dan batang kursi terisi. Angka ringkasan rata tengah.
- Daftar kegiatan dikelompokkan per bulan.
- Berkas tampilan dan gambar disimpan browser, jadi halaman berikutnya lebih cepat dibuka.

### Diperbaiki
- Poster dan foto yang diunggah tidak lagi terpotong.

### Dihapus
- Gambar pengganti poster yang lama. Kegiatan tanpa poster sekarang menampilkan tempat kosong.

## v1.4 - 28 Desember 2026

Superadmin bisa melihat siapa melakukan apa. Dengan ini Fase 3 lengkap.

Tim tidak perlu menjalankan perintah tambahan untuk versi ini.

### Ditambah
- Halaman Log aktivitas, hanya untuk superadmin. Bisa disaring menurut pengguna, aksi, dan tanggal. Kata sandi tidak pernah dicatat.
- Pemeriksaan otomatis yang memastikan akun pemantau tidak punya jalan untuk mengubah data kegiatan atau akun orang lain.

### Diperbaiki
- Foto berukuran sangat besar dari HP tidak lagi berisiko gagal diproses karena batas memori PHP.

## v1.3 - 28 Desember 2026

Staf bisa mengunduh laporan dan rekap kegiatan.

Tim tidak perlu menjalankan perintah tambahan untuk versi ini.

### Ditambah
- Laporan PDF per kegiatan: identitas, jumlah peserta, deskripsi, narasumber, catatan acara, dan paling banyak 12 foto. Diberi tanda DRAF selama kegiatan belum selesai.
- Halaman Rekap untuk admin, superadmin, dan pemantau: jumlah terdaftar, batal, dan hadir per kegiatan.
- Ekspor CSV untuk rekap kegiatan dan daftar peserta. Berkasnya bisa dibuka di Excel. Daftar peserta memuat nama, NIM, status, dan hadir, tanpa email.
- Riwayat kegiatan per mahasiswa, dibuka dari halaman Mahasiswa. Pemantau tidak bisa membukanya.
- Setiap unduhan laporan dan ekspor CSV tercatat di log.

## v1.2 - 28 Desember 2026

Halaman kegiatan bisa memuat narasumber, foto acara, dan catatan acara.

**Yang perlu dilakukan tim:**
1. Cadangkan database: `mysqldump -u root --result-file=writable/backup/sebelum-v1.2.sql db_portal_kampus`
2. `php spark migrate --all`

### Ditambah
- Narasumber per kegiatan dengan jabatan dan foto yang boleh dikosongkan. Terlihat oleh semua orang.
- Galeri dokumentasi, paling banyak 30 foto per kegiatan. Hanya untuk pengguna yang sudah masuk.
- Catatan acara yang diisi dari halaman detail. Hanya untuk pengguna yang sudah masuk.
- Peringatan sebelum mengunggah jika foto terlalu besar atau terlalu banyak.

### Diubah
- Menghapus kegiatan juga menghapus foto narasumber dan dokumentasinya. Kegiatan yang punya pendaftar tetap tidak bisa dihapus.

## v1.1 - 28 Desember 2026

Peserta yang hadir bisa mengunduh sertifikat.

**Yang perlu dilakukan tim:**
1. Cadangkan database: `mysqldump -u root --result-file=writable/backup/sebelum-v1.1.sql db_portal_kampus`
2. `composer install` (ada tambahan pembuat PDF, dompdf)
3. `php spark migrate --all`

### Ditambah
- Tombol Hadir dan Tidak hadir di daftar pendaftar, terbuka setelah kegiatan mulai. Hanya untuk admin dan superadmin.
- Sertifikat PDF di tab Sertifikat pada halaman Kegiatan Saya. Muncul setelah kegiatan selesai dan peserta ditandai hadir.
- Setiap sertifikat punya nomor unik yang tidak berubah. Jika tanda hadir dibatalkan, sertifikat dicabut. Jika ditandai hadir lagi, nomor lamanya aktif kembali.
- Kegiatan contoh sekarang memuat satu pendaftaran mahasiswa demo, supaya tanda hadir dan sertifikat bisa langsung dicoba.

## v1.0.1 - 28 Desember 2026

**Yang perlu dilakukan tim:** cadangkan database, lalu `php spark migrate --all`.

### Diperbaiki
- Migrasi gagal dengan pesan "Duplicate column name" jika tabel kegiatan pernah ditambah kolom secara manual. Kolom itu sekarang diganti nama (misalnya `lokasi` menjadi `lokasi_lama`) dan isinya tidak dihapus. Isi lokasi dan deskripsi ikut disalin ke kolom baru.

## v1.0 - 28 Desember 2026

Fase 1 dan Fase 2 lengkap. Portal siap dipakai untuk demo inti.

**Yang perlu dilakukan tim:** tidak ada migrasi baru di versi ini. Kalau langsung lompat dari v0.4, cadangkan database lalu jalankan `php spark migrate --all`.

### Ditambah
- Dashboard staf: jumlah kegiatan, pendaftar aktif, kegiatan yang perlu tanda hadir, dan lima kegiatan terdekat.
- Halaman Akun staf untuk superadmin: membuat admin dan pemantau, reset kata sandi, menonaktifkan, dan mengaktifkan lagi.
- Halaman Mahasiswa untuk admin dan superadmin: cari nama atau NIM, reset kata sandi, menonaktifkan, dan mengaktifkan lagi.
- Halaman Profil: ubah nama dan ganti kata sandi. NIM dan email tidak bisa diubah sendiri.
- Kata sandi sementara hanya tampil sekali dan wajib diganti saat pertama masuk.
- Ringkasan angka di halaman Kegiatan Saya.

### Diubah
- Setelah masuk, staf langsung ke dashboard. Mahasiswa tetap ke daftar kegiatan.
- Superadmin tidak bisa menonaktifkan dirinya sendiri, dan harus selalu ada satu superadmin aktif.
- Reset atau ganti kata sandi ikut mematikan "Ingat saya" di semua perangkat.
- Jarak dan tombol dirapikan supaya layar lebih tenang.

### Diperbaiki
- Kunci antrean login tidak lagi bentrok jika ada dua database portal di satu server MySQL.

## v0.7 - 28 Desember 2026

Mahasiswa sudah bisa mendaftar kegiatan.

**Yang perlu dilakukan tim:**
1. Cadangkan database: `mysqldump -u root --result-file=writable/backup/sebelum-v0.7.sql db_portal_kampus`
2. `php spark migrate --all`

### Ditambah
- Tombol daftar dan batal di halaman kegiatan. Batal hanya bisa sebelum kegiatan mulai, dan boleh daftar lagi selama masih dibuka.
- Kuota dijaga ketat. Kalau banyak orang berebut kursi terakhir, hanya satu yang berhasil.
- Tombol hati dan halaman Favorit untuk mahasiswa.
- Halaman Kegiatan Saya berisi kegiatan yang akan datang dan riwayat. Sertifikat menyusul di Fase 3.
- Daftar pendaftar per kegiatan untuk admin, superadmin, dan pemantau.

### Diubah
- Menu mahasiswa menjadi Beranda, Favorit, dan Kegiatan Saya. Statistik tetap ada untuk tamu dan staf.

## v0.6 - 28 Desember 2026

Rak buku berisi poster sungguhan, dan kegiatan lebih mudah dicari.

**Yang perlu dilakukan tim:**
1. Cadangkan database: `mysqldump -u root --result-file=writable/backup/sebelum-v0.6.sql db_portal_kampus`
2. `php spark migrate --all`

### Ditambah
- Unggah satu poster, lalu portal membuat ukuran kecil untuk daftar dan ukuran besar untuk halaman detail.
- Daftar kegiatan 6 kartu per halaman, dengan saringan kategori, status, dan urutan.
- Tautan untuk melihat poster ukuran penuh di halaman detail.

### Diubah
- Kegiatan yang sudah selesai disembunyikan dari daftar. Pilih status "Selesai" untuk melihatnya.
- Poster lama tetap tampil. Unggah ulang supaya ukurannya ikut diperkecil.

### Diperbaiki
- Poster lama ikut terhapus saat diganti atau saat kegiatannya dihapus, jadi folder tidak menumpuk.
- Mencari kata yang berisi `%` atau `_` sekarang menampilkan hasil yang benar.

## v0.5 - 28 Desember 2026

Data kegiatan sekarang lengkap: deskripsi, lokasi, tanggal, dan status.

**Yang perlu dilakukan tim:**
1. Cadangkan database: `mysqldump -u root --result-file=writable/backup/sebelum-v0.5.sql db_portal_kampus`
2. `php spark migrate --all`
3. Kalau mau kegiatan contoh: `php spark db:seed KegiatanSeeder`

**Perhatian:** kegiatan lama menjadi draft dan hilang dulu dari halaman publik, karena belum punya tanggal. Lengkapi lewat tombol "Ubah", lalu pilih status Terbit.

### Ditambah
- Deskripsi, lokasi, tanggal mulai dan selesai, serta batas daftar.
- Status draft dan terbit. Draft hanya terlihat oleh admin dan superadmin.
- Status Dibuka, Penuh, Ditutup, dan Selesai yang dihitung otomatis dari tanggal dan kuota.
- Halaman Kategori untuk menambah, mengganti nama, dan menghapus kategori.

### Diubah
- Kategori dipilih dari daftar, bukan diketik.
- Statistik hanya menghitung kegiatan yang sudah terbit.
- Kegiatan yang sudah punya pendaftar tidak bisa dihapus, dan kuotanya tidak bisa diturunkan di bawah jumlah pendaftar.

## v0.4 - 28 Desember 2026

Login lebih aman dari orang yang mencoba menebak kata sandi. Dengan ini Fase 1 selesai.

**Yang perlu dilakukan tim:** kalau sudah memasang v0.3, tidak ada langkah tambahan. Kalau belum, ikuti langkah v0.3 di bawah.

### Ditambah
- Akun terkunci sementara jika kata sandi salah berkali-kali: 30 detik setelah gagal ke-5, 2 menit setelah ke-6, 5 menit setelah ke-7, dan 15 menit setelah ke-8 dan seterusnya. Hitungan kembali nol setelah berhasil masuk atau 24 jam tanpa gagal.
- Batas 20 kali gagal masuk dan 10 kali daftar akun dari satu jaringan dalam 15 menit.
- Pilihan "Ingat saya selama 7 hari", khusus mahasiswa.

### Diubah
- Pesan gagal masuk selalu sama, supaya orang lain tidak bisa menebak email mana yang terdaftar.

## v0.3 - 28 Desember 2026

Mahasiswa bisa membuat akun sendiri, dan setiap role punya hak akses masing-masing.

**Yang perlu dilakukan tim, berurutan:**
1. Cadangkan database: `mysqldump -u root --result-file=writable/backup/sebelum-v0.3.sql db_portal_kampus`
2. `composer install`
3. Tambahkan `seed.superadmin.password` di `.env`.
4. `php spark migrate --all` (harus pakai `--all`)
5. `php spark db:seed DemoUsersSeeder`

Setelah itu semua orang perlu masuk ulang.

### Ditambah
- Halaman daftar akun untuk mahasiswa, dengan NIM, email, dan kata sandi minimal 8 karakter berisi huruf dan angka.
- Empat role: mahasiswa, admin, superadmin, dan pemantau. Pemantau hanya bisa melihat.
- Catatan aktivitas (masuk, keluar, dan perubahan kegiatan) mulai direkam. Halamannya menyusul di Fase 3.

### Diubah
- Login memakai CodeIgniter Shield. Akun lama ikut pindah dengan kata sandi yang sama, dan role `viewer` menjadi `mahasiswa`.
- Halaman baru otomatis tertutup sampai role yang boleh membukanya didaftarkan.
- CodeIgniter naik ke 4.7.7 karena versi lama punya celah keamanan.

### Diperbaiki
- Formulir yang terlalu lama terbuka sekarang menampilkan pesan, bukan halaman galat.

## v0.2 - 28 Desember 2026

Tampilan baru untuk seluruh portal.

**Yang perlu dilakukan tim:** tidak ada langkah tambahan. Tidak perlu `composer install` atau `php spark migrate`.

### Ditambah
- Mode terang dan gelap. Awalnya mengikuti pengaturan perangkat, lalu bisa diganti lewat tombol bulan/matahari.
- Menu laci di HP, untuk mahasiswa dan staf.
- Halaman 403, 404, dan gangguan dalam bahasa Indonesia.
- Konfirmasi sebelum menghapus kegiatan.

### Diubah
- Pengunjung dan mahasiswa melihat kegiatan sebagai poster di rak buku. Admin melihat tabel dengan menu di kiri.
- Semua formulir menunjukkan cara memperbaiki isian yang salah.

### Diperbaiki
- Pesan kesalahan saat mengubah kegiatan sekarang berbahasa Indonesia.

### Dihapus
- AdminLTE dan Bootstrap.

## v0.1 - 28 Desember 2026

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
