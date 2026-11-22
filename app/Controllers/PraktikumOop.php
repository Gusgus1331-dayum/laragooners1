<?php

namespace App\Controllers;

use App\Libraries\Produk;

class PraktikumOop extends BaseController
{
    public function index(): string
    {
        $produk1 = new Produk('Laptop', 7500000);
        $produk2 = new Produk('Mouse Gaming', 250000);

        return view('praktikum_oop', [
            'judul' => 'Demo OOP CodeIgniter 4',
            'infoProduk' => $produk1->getInfo(),
            'infoProduk2' => $produk2->getInfo()
        ]);
    }
}
