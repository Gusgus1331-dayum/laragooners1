<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Berjalan di semua rute. Rute yang belum mendaftarkan role otomatis ditolak (FR-P07).
 */
class TertutupFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        foreach (service('router')->getFilters() as $filter) {
            if (str_starts_with($filter, 'role:')) {
                return;
            }
        }

        return service('response')->setStatusCode(403)->setBody(view('errors/html/error_403'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
