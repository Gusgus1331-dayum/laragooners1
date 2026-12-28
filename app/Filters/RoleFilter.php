<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Contoh: ['filter' => 'role:admin,superadmin'].
 * Nilai khusus: `semua` (termasuk tamu), `tamu` (hanya yang belum login), `login` (role apa pun).
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $daftar = $arguments ?? [];

        // Akun yang dinonaktifkan saat masih login langsung dikeluarkan.
        if (auth()->loggedIn() && ! auth()->user()->active) {
            auth()->logout();
        }

        if (in_array('semua', $daftar, true)) {
            return;
        }

        if (in_array('tamu', $daftar, true)) {
            return auth()->loggedIn() ? redirect()->to(site_url('kegiatan')) : null;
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
