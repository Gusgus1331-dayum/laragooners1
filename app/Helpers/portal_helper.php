<?php

/**
 * Role pengguna yang sedang login, atau null untuk tamu.
 */
function peran(): ?string
{
    return auth()->user()?->getGroups()[0] ?? null;
}

function adalah_staf(): bool
{
    return in_array(peran(), ['admin', 'superadmin', 'pemantau'], true);
}

/**
 * Yang bisa mengikuti kegiatan: mahasiswa dan pengunjung luar.
 */
function adalah_peserta(): bool
{
    return in_array(peran(), ['mahasiswa', 'pengunjung'], true);
}

/**
 * Pengunjung luar hanya bisa mendaftar kegiatan untuk umum. Pengamanannya ada di PendaftaranModel.
 */
function khusus_mahasiswa(array $item): bool
{
    return peran() === 'pengunjung' && ! $item['untuk_umum'];
}

/**
 * Nama prodi mahasiswa, atau asal pengunjung luar.
 */
function asal_peserta(array $orang): string
{
    return App\Models\UserModel::PRODI[$orang['prodi']] ?? $orang['asal'] ?? '-';
}

/**
 * Email akun, atau null jika mahasiswa belum menambahkannya. Tanpa email, kolomnya berisi NIM (UserModel::buatAkun()).
 */
function email_akun(?string $email): ?string
{
    return str_contains((string) $email, '@') ? $email : null;
}

/**
 * Hanya untuk menampilkan tombol. Pengamanannya ada di filter role pada Routes.php.
 */
function boleh_kelola(): bool
{
    return in_array(peran(), ['admin', 'superadmin'], true);
}

/**
 * Halaman pertama setelah masuk: dashboard untuk staf, daftar kegiatan untuk yang lain.
 */
function beranda(): string
{
    return site_url(adalah_staf() ? 'dashboard' : 'kegiatan');
}

function layout_portal(): string
{
    return adalah_staf() ? 'layouts/staf' : 'layouts/publik';
}

/**
 * URL aset dengan penanda waktu, supaya browser mengambil versi terbaru setelah pembaruan.
 */
function aset(string $berkas): string
{
    return base_url('assets/' . $berkas) . '?v=' . filemtime(FCPATH . 'assets/' . $berkas);
}

/**
 * Atribut aria-current untuk menu yang sedang dibuka.
 */
function menu_aktif(string $path): string
{
    return trim(uri_string(), '/') === $path ? ' aria-current="page"' : '';
}

/**
 * URL poster unggahan, atau null jika belum ada. Poster sebelum v0.6 ada di folder `kegiatan`.
 */
function url_poster(?string $berkas): ?string
{
    foreach (['poster' => config('Portal')->folderPoster, 'kegiatan' => FCPATH . 'uploads/kegiatan/'] as $folder => $lokasi) {
        if ($berkas && is_file($lokasi . $berkas)) {
            return base_url("uploads/{$folder}/" . rawurlencode($berkas));
        }
    }

    return null;
}

/**
 * Poster unggahan, atau tempat kosong berukuran sama jika belum ada. Tanpa $alt, gambarnya hanya hiasan.
 */
function gambar_kegiatan(array $item, string $alt = '', bool $kecil = false): string
{
    $url = url_poster(($kecil ? $item['poster_kartu'] : null) ?? $item['poster_flyer']);

    return $url === null
        ? '<div class="slot"' . ($alt === '' ? ' aria-hidden="true"' : '') . '>' . ikon('gambar') . '<span>Belum ada poster</span></div>'
        : '<img src="' . $url . '" alt="' . esc($alt, 'attr') . '" width="300" height="400" ' . ($kecil ? 'loading="lazy"' : 'fetchpriority="high"') . '>';
}

/**
 * @return list<string> Nama berkas foto kampus, kosong jika belum ada.
 */
function berkas_foto_kampus(): array
{
    return array_values(preg_grep('/\.(webp|jpg)$/', @scandir(config('Portal')->folderKampus) ?: []));
}

/**
 * Tag gambar foto kampus, atau teks kosong jika belum ada.
 */
function foto_kampus(string $alt = ''): string
{
    $berkas = berkas_foto_kampus()[0] ?? null;
    $ukuran = $berkas === null ? false : @getimagesize(config('Portal')->folderKampus . $berkas);

    return $ukuran === false ? '' : '<img class="foto-kampus" src="' . base_url('uploads/kampus/' . $berkas) . '" alt="' . esc($alt, 'attr') . '" ' . $ukuran[3] . ' fetchpriority="high">';
}

/**
 * Foto profil bulat, atau huruf awal nama jika belum ada.
 */
function foto_profil(int|string $id, string $nama, ?string $foto, bool $besar = false): string
{
    if (App\Libraries\PengolahGambar::profil()->lokasi((string) $foto) === null) {
        return '<span class="avatar' . ($besar ? ' avatar-besar' : '') . '" aria-hidden="true">' . esc(mb_strtoupper(mb_substr(trim($nama), 0, 1))) . '</span>';
    }

    // Nama berkas ikut di alamat, supaya foto baru langsung tampil.
    $url = site_url('foto-profil/' . (int) $id) . '?v=' . substr($foto, 0, 8);

    return $besar
        ? '<a class="avatar-lihat" href="' . $url . '" data-lihat="Foto ' . esc($nama, 'attr') . '"><img class="avatar avatar-besar" src="' . $url . '" alt="Foto ' . esc($nama, 'attr') . ', lihat ukuran besar" width="144" height="144">' . ikon('perbesar') . '</a>'
        : '<img class="avatar" src="' . $url . '" alt="" width="40" height="40">';
}

/**
 * Jumlah kursi terisi dengan batang kecil, untuk tabel staf.
 */
function terisi(array $item): string
{
    $terisi = (int) $item['terisi'];
    $kuota  = (int) $item['kuota'];

    return '<span class="terisi">' . $terisi . '/' . $kuota . '<progress max="' . max(1, $kuota) . '" value="' . $terisi . '" aria-hidden="true"></progress></span>';
}

/**
 * Kelas CSS warna kategori. Kategori buatan admin memilih salah satu dari empat warna lain menurut namanya, jadi selalu sama.
 */
function warna_kategori(string $nama): string
{
    $nama = mb_strtolower(trim($nama));

    if (in_array($nama, ['seminar', 'lomba', 'pelatihan', 'kunjungan'], true)) {
        return 'warna-' . $nama;
    }

    $hash = 2166136261;

    foreach (unpack('n*', mb_convert_encoding($nama, 'UTF-16BE', 'UTF-8')) as $huruf) {
        $hash = (($hash ^ $huruf) * 16777619) & 0xFFFFFFFF;
    }

    return 'warna-lain-' . (($hash >> 8) % 4);
}

/**
 * Ikon garis untuk tombol, dari Lucide (lisensi ISC). Selalu didampingi tulisan.
 */
function ikon(string $nama): string
{
    $garis = [
        'tambah'  => '<path d="M5 12h14M12 5v14"/>',
        'ubah'    => '<path d="M21.2 6.8a2.8 2.8 0 0 0-4-4L3.8 16.2 2 22l5.8-1.8zM15 5l4 4"/>',
        'hapus'   => '<path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M10 11v6M14 11v6"/>',
        'orang'   => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M22 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/><circle cx="9" cy="7" r="4"/>',
        'unduh'   => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>',
        'unggah'  => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M17 8l-5-5-5 5M12 3v12"/>',
        'centang' => '<path d="M20 6 9 17l-5-5"/>',
        'gambar'  => '<rect width="18" height="18" x="3" y="3" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>',
        'keluar'  => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'silang'  => '<path d="M18 6 6 18M6 6l12 12"/>',
        'perbesar' => '<path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/>',
        'bulan'    => '<path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z"/>',
        'matahari' => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>',
        'rumah'    => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .7-1.5l7-6a2 2 0 0 1 2.6 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        'kalender' => '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M8 2v4M16 2v4M3 10h18"/>',
        'label'    => '<path d="M12.6 2.6A2 2 0 0 0 11.2 2H4a2 2 0 0 0-2 2v7.2a2 2 0 0 0 .6 1.4l8.7 8.7a2.4 2.4 0 0 0 3.4 0l6.6-6.6a2.4 2.4 0 0 0 0-3.4z"/><path d="M7.5 7.5h.01"/>',
        'perisai'  => '<path d="M20 13c0 5-3.5 7.5-7.7 8.9a1 1 0 0 1-.6 0C7.5 20.500 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.500-1.200 6.200-2.700a1.200 1.200 0 0 1 1.600 0C14.500 3.800 17 5 19 5a1 1 0 0 1 1 1z"/>',
        'lembar'   => '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7z"/><path d="M14 2v5h6M8 13h8M8 17h5"/>',
        'grafik'   => '<path d="M3 3v16a2 2 0 0 0 2 2h16M8 17v-5M13 17V7M18 17v-8"/>',
        'jam'      => '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
        'piagam'   => '<circle cx="12" cy="8" r="6"/><path d="m8.500 13-1.500 9 5-3 5 3-1.500-9"/>',
    ][$nama];

    return '<svg class="ikon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $garis . '</svg>';
}

/**
 * Keterangan kursi untuk calon peserta.
 */
function sisa_kursi(array $item): string
{
    if (khusus_mahasiswa($item)) {
        return 'Khusus mahasiswa';
    }

    return match ($item['status_turunan']) {
        'dibuka'  => 'Sisa ' . ((int) $item['kuota'] - (int) $item['terisi']) . ' dari ' . (int) $item['kuota'] . ' kursi',
        'segera'  => 'Pendaftaran dibuka ' . tanggal($item['buka_daftar'], 'd MMMM, HH.mm'),
        'ditutup' => 'Pendaftaran ditutup',
        default   => ucfirst($item['status_turunan']),
    };
}

/**
 * Tanggal dalam bahasa Indonesia. $pola mengikuti pola ICU.
 */
function tanggal(?string $waktu, string $pola = 'EEE, d MMM yyyy, HH.mm'): string
{
    return $waktu ? CodeIgniter\I18n\Time::parse($waktu, null, 'id')->toLocalizedString($pola) : '-';
}

/**
 * Lencana status kegiatan. Selalu berupa teks, bukan warna saja.
 */
function lencana(string $status): string
{
    return '<span class="badge badge-' . ($status === 'draft' ? 'warn' : $status) . '">' . ucfirst($status) . '</span>';
}

/**
 * Lencana status pendaftaran seorang peserta.
 */
function lencana_daftar(string $status, ?string $hadir): string
{
    [$kelas, $teks] = match (true) {
        $status === 'batal' => ['selesai', 'Batal'],
        $hadir === '1'      => ['ok', 'Hadir'],
        $hadir === '0'      => ['warn', 'Tidak hadir'],
        default             => ['dibuka', 'Terdaftar'],
    };

    return '<span class="badge badge-' . $kelas . '">' . $teks . '</span>';
}

/**
 * Menu sidebar sesuai role (PRD 7.3), dikelompokkan menurut pekerjaannya. Profil ada di bagian bawah bersama nama akun.
 *
 * @return array<string, array<string, array{string, string}>> Kelompok, lalu alamat => [tulisan, ikon].
 */
function menu_staf(): array
{
    $super = peran() === 'superadmin';

    return array_filter([
        ''         => ['dashboard' => ['Dashboard', 'rumah']],
        'Kegiatan' => ['kegiatan' => ['Semua kegiatan', 'kalender']] + (boleh_kelola() ? ['kategori' => ['Kategori', 'label']] : []),
        'Akun'     => (boleh_kelola() ? ['mahasiswa' => ['Peserta', 'orang']] : []) + ($super ? ['akun-staf' => ['Akun staf', 'perisai']] : []),
        'Laporan'  => ['rekap' => ['Rekap', 'lembar'], 'kegiatan/statistik' => ['Statistik', 'grafik']] + ($super ? ['log' => ['Log aktivitas', 'jam']] : []),
        'Tampilan' => boleh_kelola() ? ['foto-kampus' => ['Foto kampus', 'gambar']] : [],
    ]);
}

/**
 * Teks panjang: awalnya langsung terbaca, sisanya dibuka dengan "Baca selengkapnya".
 */
function teks_panjang(string $teks): string
{
    $tampil = static fn (string $isi): string => '<p>' . nl2br(esc(trim($isi))) . '</p>';

    if (mb_strlen($teks) <= 700) {
        return $tampil($teks);
    }

    $awal = mb_substr($teks, 0, 500);
    $awal = mb_substr($awal, 0, max((int) mb_strrpos($awal, ' '), (int) mb_strrpos($awal, "\n")) ?: 500);

    return $tampil($awal) . '<details class="lanjutan"><summary>Baca selengkapnya</summary>' . $tampil(mb_substr($teks, mb_strlen($awal))) . '</details>';
}

/**
 * Tanggal kegiatan tanpa jam. Kegiatan sehari ditulis satu kali.
 */
function rentang_tanggal(string $mulai, string $selesai): string
{
    $awal  = tanggal($mulai, 'd MMMM yyyy');
    $akhir = tanggal($selesai, 'd MMMM yyyy');

    return $awal === $akhir ? $awal : $awal . ' sampai ' . $akhir;
}
