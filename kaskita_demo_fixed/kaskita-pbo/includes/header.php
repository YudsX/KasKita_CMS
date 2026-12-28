<?php

$isInPages = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'pages';
$base = $isInPages ? '../' : '';
$prefixHalaman = $isInPages ? '' : 'pages/';

$menu = [
    'dashboard'  => ['label' => 'Dashboard',          'icon' => '⌂', 'url' => $base . 'index.php'],
    'mahasiswa'  => ['label' => 'Mahasiswa',          'icon' => '♙', 'url' => $prefixHalaman . 'mahasiswa.php'],
    'tagihan'    => ['label' => 'Tagihan Kas',        'icon' => '▣', 'url' => $prefixHalaman . 'tagihan.php'],
    'pembayaran' => ['label' => 'Catat Pembayaran',   'icon' => 'Rp', 'url' => $prefixHalaman . 'pembayaran.php'],
    'riwayat'    => ['label' => 'Riwayat Pembayaran', 'icon' => '▥', 'url' => $prefixHalaman . 'riwayat.php'],
    'demo'       => ['label' => 'Demo Konsep PBO',    'icon' => '◆', 'url' => $base . 'demo_konsep.php'],
];

$judulHalaman = $pageTitle ?? 'Dashboard';
$halamanAktif = $currentPage ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?> | KasKita</title>
    <link rel="stylesheet" href="<?= e($base) ?>assets/style.css">
</head>
<body>

<div class="app-layout">

    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">K</div>
            <div>
                <strong>KasKita</strong>
                <small>Manajemen Kas Kelas</small>
            </div>
        </div>

        <p class="sidebar-caption">MENU UTAMA</p>

        <nav class="side-nav">
            <?php foreach ($menu as $kunci => $item): ?>
                <a href="<?= e($item['url']) ?>"
                   class="nav-link<?= $halamanAktif === $kunci ? ' active' : '' ?>">
                    <span class="nav-icon"><?= e($item['icon']) ?></span>
                    <?= e($item['label']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

    </aside>

    <div class="main-area">

        <header class="topbar">
            <div>
                <p class="breadcrumb">KasKita <span>/</span> <?= e($judulHalaman) ?></p>
                <h1><?= e($judulHalaman) ?></h1>
            </div>
            <div class="user-info">
                <div class="user-avatar">B</div>
                <div>
                    <strong>Bendahara</strong>
                    <small>Kelas 3A</small>
                </div>
            </div>
        </header>

        <main class="page-container">

            <?php if ($flash): ?>
                <div class="alert <?= $flash['type'] === 'success' ? 'alert-success' : 'alert-error' ?>">
                    <?= e($flash['msg']) ?>
                </div>
            <?php endif; ?>

            <?php if ($pesanError !== ''): ?>
                <div class="alert alert-error"><?= e($pesanError) ?></div>
            <?php endif; ?>
