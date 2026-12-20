<?php
// Partial header yang digunakan ulang oleh semua halaman.
helper('url');
$isLogin = (bool) session('logged_in');
$isAdmin = $isLogin && session('role') === 'admin';
$nama = session('name') ?? session('nama') ?? 'Pengguna';
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($judulHalaman ?? 'Portal Kegiatan Kampus') ?></title>
    <!-- AdminLTE 4 sudah menyertakan Bootstrap CSS -->
    <link rel="stylesheet"
        href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
    <link rel="stylesheet"
        href="<?= base_url('assets/css/portal-kampus.css') ?>">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
        <nav class="app-header navbar navbar-expand bg-body border-bottom">
            <div class="container-fluid">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#" role="button"
                            data-lte-toggle="sidebar" aria-label="Buka tutup menu">
                            &#9776; <span class="visually-hidden">Menu</span>
                        </a>
                    </li>
                    <li class="nav-item d-none d-sm-block">
                        <a class="nav-link" href="<?= site_url('kegiatan') ?>">
                            Portal Kegiatan Kampus
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    <?php if ($isLogin): ?>
                        <li class="nav-item me-3 d-none d-sm-block">
                            <span class="small text-secondary">
                                <?= esc($nama) ?> (<?= esc(session('role')) ?>)
                            </span>
                        </li>
                        <li class="nav-item">
                            <form method="post" action="<?= site_url('logout') ?>">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-secondary btn-sm">
                                    Logout
                                </button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm" href="<?= site_url('login') ?>">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </nav>

        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <div class="sidebar-brand">
                <a href="<?= site_url('kegiatan') ?>" class="brand-link text-decoration-none">
                    <span class="brand-text fw-light">Portal Kampus</span>
                </a>
            </div>
            <div class="sidebar-wrapper">
                <nav class="mt-2" aria-label="Navigasi utama">
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('kegiatan') ?>">
                                <span class="nav-icon">&#9632;</span>
                                <p>Daftar Kegiatan</p>
                            </a>
                        </li>
                        <?php if ($isAdmin): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= site_url('kegiatan/tambah') ?>">
                                    <span class="nav-icon">+</span>
                                    <p>Tambah Kegiatan</p>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </aside>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <h1 class="h4 mb-0"><?= esc($judulHalaman ?? 'Portal Kegiatan Kampus') ?></h1>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">