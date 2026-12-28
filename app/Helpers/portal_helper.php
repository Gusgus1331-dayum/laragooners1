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
        ? '<img class="avatar avatar-besar" src="' . $url . '" alt="Foto ' . esc($nama, 'attr') . '" width="144" height="144">'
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
 * Menu sidebar sesuai role (PRD 7.3).
 *
 * @return array<string, string>
 */
function menu_staf(): array
{
    return ['dashboard' => 'Dashboard', 'kegiatan' => 'Kegiatan']
        + (boleh_kelola() ? ['kategori' => 'Kategori', 'mahasiswa' => 'Peserta', 'foto-kampus' => 'Foto kampus'] : [])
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
