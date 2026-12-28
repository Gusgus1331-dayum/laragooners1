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
 * Gambar yang dihitung seni.js dari judul dan kategori. Tanpa $alt, gambar dianggap hiasan.
 */
function seni(string $judul, string $kategori, string $rasio, string $alt = ''): string
{
    return '<canvas class="seni" data-judul="' . esc($judul, 'attr') . '" data-kategori="' . esc($kategori, 'attr') . '" data-rasio="' . $rasio . '" '
        . ($alt === '' ? 'aria-hidden="true"' : 'role="img" aria-label="' . esc($alt, 'attr') . '"') . '></canvas>';
}

/**
 * Poster unggahan jika ada, selain itu gambar dari judul. $rasio hanya untuk gambar dari judul.
 */
function gambar_kegiatan(array $item, string $rasio, string $alt = '', bool $kecil = false): string
{
    $url = url_poster(($kecil ? $item['poster_kartu'] : null) ?? $item['poster_flyer']);

    return $url === null
        ? seni($item['judul'], $item['kategori'], $rasio, $alt)
        : '<img src="' . $url . '" alt="' . esc($alt, 'attr') . '" width="300" height="400"' . ($kecil ? ' loading="lazy"' : '') . '>';
}

/**
 * Keterangan kursi untuk calon peserta.
 */
function sisa_kursi(array $item): string
{
    return match ($item['status_turunan']) {
        'dibuka'  => 'Sisa ' . ((int) $item['kuota'] - (int) $item['terisi']) . ' dari ' . (int) $item['kuota'] . ' kursi',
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
 * Menu sidebar sesuai role (PRD 7.3).
 *
 * @return array<string, string>
 */
function menu_staf(): array
{
    return ['dashboard' => 'Dashboard', 'kegiatan' => 'Kegiatan']
        + (boleh_kelola() ? ['kategori' => 'Kategori', 'mahasiswa' => 'Mahasiswa'] : [])
        + (peran() === 'superadmin' ? ['akun-staf' => 'Akun staf', 'log' => 'Log aktivitas'] : [])
        + ['rekap' => 'Rekap', 'kegiatan/statistik' => 'Statistik', 'profil' => 'Profil'];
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
