<?php

namespace App\Filters;

use CodeIgniter\Filters\SecureHeaders;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Header pengaman bawaan CodeIgniter ditambah CSP. Skrip hanya boleh dari berkas portal sendiri,
 * jadi skrip yang berhasil disisipkan ke halaman tetap tidak jalan.
 */
class HeaderAmanFilter extends SecureHeaders
{
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        parent::after($request, $response, $arguments);

        // Alamat di .env ikut diizinkan, karena portal bisa dibuka lewat localhost, 127.0.0.1, atau nama Laragon.
        $asal  = parse_url(base_url());
        $kita  = "'self' {$asal['scheme']}://{$asal['host']}" . (isset($asal['port']) ? ':' . $asal['port'] : '');

        $response->setHeader('Content-Security-Policy', implode('; ', [
            "default-src {$kita}",
            "img-src {$kita} blob: data:",
            "style-src {$kita} 'unsafe-inline'", // tinggi batang statistik
            "form-action {$kita}",
            "object-src 'none'",
            "base-uri 'none'",
            "frame-ancestors 'none'",
        ]));
    }
}
