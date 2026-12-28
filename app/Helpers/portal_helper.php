<?php

/**
 * Role pengguna yang sedang login, atau null untuk tamu.
 */
function peran(): ?string
{
    return session('logged_in') ? session('role') : null;
}

function adalah_staf(): bool
{
    return peran() === 'admin';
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
 * URL poster kegiatan, atau gambar bawaan jika belum ada.
 */
function url_poster(?string $berkas): string
{
    return $berkas ? base_url('uploads/kegiatan/' . rawurlencode($berkas)) : aset('poster/placeholder.svg');
}
