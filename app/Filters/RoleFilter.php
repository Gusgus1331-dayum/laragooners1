<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Shield\Models\RememberModel;

/**
 * Contoh: ['filter' => 'role:admin,superadmin'].
 * Nilai khusus: `semua` (termasuk tamu), `tamu` (hanya yang belum login), `login` (role apa pun).
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $daftar = $arguments ?? [];

        // Shield tidak memeriksa masa berlaku token "ingat saya", jadi yang kedaluwarsa dibuang dulu.
        if ($request->getCookie(config('Auth')->sessionConfig['rememberCookieName']) !== null && session('user') === null) {
            model(RememberModel::class)->purgeOldRememberTokens();
        }

        // Akun yang dinonaktifkan saat masih login langsung dikeluarkan.
        if (auth()->loggedIn() && ! auth()->user()->active) {
            auth()->logout();
        }

        if (in_array('semua', $daftar, true)) {
            return;
        }

        if (in_array('tamu', $daftar, true)) {
            return auth()->loggedIn() ? redirect()->to(site_url('kegiatan'))->withCookies() : null;
        }

        if (! auth()->loggedIn()) {
            return redirect()->to(site_url('login'));
        }

        if (in_array('login', $daftar, true) || in_array(peran(), $daftar, true)) {
            return;
        }

        return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
