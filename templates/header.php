<?php
$activeUser = Auth::user();
$flash = Session::getFlash();
$currentScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?> &mdash; <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --kua-emerald-dark: #185b3a;
            --kua-emerald: #256b49;
            --kua-emerald-soft: #e8f0eb;
            --kua-gold: #b49a46;
            --kua-gold-soft: #f5f1e5;
            --kua-bg: #f5f5f1;
            --kua-border: #d9ded9;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: var(--kua-bg);
            color: #27332c;
        }
        h1, h2, h3, h4, h5, h6 {
            letter-spacing: -0.015em;
        }
        .navbar-kua {
            background: #185b3a;
            border-bottom: 3px solid var(--kua-gold);
        }
        .navbar-kua .nav-link {
            color: rgba(255, 255, 255, 0.88);
            font-weight: 500;
            font-size: 0.89rem;
            padding: 0.5rem 0.85rem;
            border-radius: 0.25rem;
        }
        .navbar-kua .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .navbar-kua .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.12);
            border-bottom: 2px solid #d4bd6a;
            font-weight: 600;
        }
        .brand-emblem {
            width: 46px;
            height: 46px;
            object-fit: contain;
            flex: 0 0 auto;
        }
        .card-kua {
            background-color: #ffffff;
            border: 1px solid var(--kua-border);
            border-radius: 0.35rem;
            box-shadow: none;
        }
        .card-header {
            border-bottom-color: var(--kua-border);
        }
        .btn, .badge, .alert, .form-control, .form-select, .input-group-text {
            border-radius: 0.25rem !important;
        }
        .form-control, .form-select {
            border-color: #cbd3cc;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6b9278;
            box-shadow: 0 0 0 0.15rem rgba(37, 107, 73, 0.12);
        }
        .table > :not(caption) > * > * {
            border-bottom-color: #e4e8e4;
        }
        .table thead th {
            color: #4c5b51;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        .stat-card {
            border-left: 4px solid var(--kua-emerald-dark);
        }
        .stat-card.gold-accent {
            border-left-color: var(--kua-gold);
        }
        .btn-emerald {
            background-color: var(--kua-emerald-dark);
            border-color: var(--kua-emerald-dark);
            color: #ffffff;
        }
        .btn-emerald:hover, .btn-emerald:focus {
            background-color: #0b3d25;
            border-color: #0b3d25;
            color: #ffffff;
        }
        .btn-outline-emerald {
            color: var(--kua-emerald-dark);
            border-color: var(--kua-emerald-dark);
        }
        .btn-outline-emerald:hover {
            background-color: var(--kua-emerald-dark);
            color: #ffffff;
        }
        .text-emerald {
            color: var(--kua-emerald-dark) !important;
        }
        .bg-emerald-subtle {
            background-color: var(--kua-emerald-soft) !important;
            color: var(--kua-emerald-dark) !important;
        }
        .gold-badge {
            background-color: var(--kua-gold-soft);
            color: #7c5e10;
            border: 1px solid #ebd594;
        }
        .section-divider-title {
            color: var(--kua-emerald-dark);
            border-bottom: 2px solid var(--kua-emerald-soft);
            padding-bottom: 0.55rem;
            margin-bottom: 1rem;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .section-divider-title .step-pill {
            background-color: var(--kua-emerald-dark);
            color: #ffffff;
            font-size: 0.74rem;
            padding: 0.16rem 0.6rem;
            border-radius: 999px;
        }
        .official-paper {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 0.25rem;
            max-width: 880px;
            margin: 0 auto;
            box-shadow: none;
        }
        .kop-surat {
            border-bottom: 3px double #1e293b;
            padding-bottom: 1rem;
            margin-bottom: 1.5rem;
        }
        .kop-emblem {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 2px solid var(--kua-emerald-dark);
            background-color: var(--kua-emerald-soft);
            color: var(--kua-emerald-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .navbar-brand > div,
        .navbar-kua .text-lg-end,
        main.container {
            min-width: 0;
        }
        .navbar-kua .text-lg-end > div {
            overflow-wrap: anywhere;
        }
        .form-control,
        .form-select,
        .btn {
            max-width: 100%;
        }
        @media (max-width: 575.98px) {
            main.container {
                padding-top: 1rem !important;
                padding-bottom: 1rem !important;
            }
            .navbar-brand {
                white-space: normal;
                max-width: calc(100% - 3.5rem);
            }
            .navbar-brand > div {
                overflow-wrap: anywhere;
            }
            .navbar-kua .container {
                flex-wrap: wrap;
            }
            .card-body {
                padding: 1rem;
            }
            .official-paper {
                padding: 1rem !important;
            }
            .official-paper table td:first-child {
                width: 38% !important;
            }
            .section-divider-title {
                flex-wrap: wrap;
            }
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: #ffffff !important;
                color: #000000 !important;
            }
            main.container {
                max-width: 100% !important;
                width: 100% !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .official-paper, .card-kua {
                border: none !important;
                box-shadow: none !important;
                max-width: 100% !important;
                padding: 0 !important;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<header class="no-print">
    <nav class="navbar navbar-expand-lg navbar-dark navbar-kua shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= url('dashboard.php') ?>">
                <img class="brand-emblem" src="<?= e(url('assets/logo-kua.png')) ?>" alt="Logo KUA">
                <div>
                    <div class="lh-1" style="font-size: 1.05rem;"><?= e(APP_NAME) ?></div>
                    <div class="fw-normal text-white-50" style="font-size: 0.7rem;"><?= e(APP_SUBTITLE) ?></div>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#kuaNavbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="kuaNavbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?= str_ends_with($currentScript, '/dashboard.php') ? 'active' : '' ?>" href="<?= url('dashboard.php') ?>">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (str_contains($currentScript, '/pernikahan/') && !str_ends_with($currentScript, '/form.php')) ? 'active' : '' ?>" href="<?= url('pernikahan/index.php') ?>">
                            <i class="bi bi-journal-text me-1"></i>Buku Register Nikah
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_ends_with($currentScript, '/pernikahan/form.php') ? 'active' : '' ?>" href="<?= url('pernikahan/form.php') ?>">
                            <i class="bi bi-plus-circle me-1"></i>Catat Nikah Baru
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_ends_with($currentScript, '/pernikahan/persyaratan.php') ? 'active' : '' ?>" href="<?= url('pernikahan/persyaratan.php') ?>">
                            <i class="bi bi-clipboard-check me-1"></i>Persyaratan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_ends_with($currentScript, '/laporan.php') ? 'active' : '' ?>" href="<?= url('laporan.php') ?>">
                            <i class="bi bi-file-earmark-bar-graph me-1"></i>Laporan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_ends_with($currentScript, '/profil.php') ? 'active' : '' ?>" href="<?= url('profil.php') ?>">
                            <i class="bi bi-person-badge me-1"></i>Profil P3N
                        </a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-3 pt-2 pt-lg-0 border-top border-white border-opacity-10 border-lg-0">
                    <div class="text-lg-end text-white">
                        <div class="small fw-semibold"><?= e($activeUser['nama_lengkap'] ?? '') ?></div>
                        <div class="text-white-50" style="font-size: 0.73rem;">
                            No. Reg: <?= e($activeUser['no_registrasi'] ?? '') ?> | <?= e($activeUser['kua_kecamatan'] ?? '') ?>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-light btn-sm rounded-3 px-3" data-bs-toggle="modal" data-bs-target="#logoutModal">
                        <i class="bi bi-box-arrow-right me-1"></i>Keluar
                    </button>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="container py-4 flex-grow-1">
    <?php if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show rounded-3 no-print" role="alert">
            <?= e($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    <?php endif; ?>
