<?php
require_once __DIR__ . '/app/bootstrap.php';

Auth::requireGuest();

$petugasModel = new Petugas();
$petugasModel->ensureInitialAccount();

$error = '';
$usernameInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameInput = trim((string) ($_POST['username'] ?? ''));
    $passwordInput = (string) ($_POST['password'] ?? '');

    if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
        $error = 'Token keamanan formulir tidak valid. Silakan muat ulang halaman.';
    } elseif ($usernameInput === '' || $passwordInput === '') {
        $error = 'Username dan Password wajib diisi.';
    } else {
        $petugas = $petugasModel->attemptLogin($usernameInput, $passwordInput);
        if ($petugas) {
            Auth::loginUser($petugas);
            Session::setFlash('success', 'Selamat datang, ' . $petugas['nama_lengkap'] . '.');
            redirect('dashboard.php');
        } else {
            $error = 'Username atau Password Petugas P3N tidak sesuai.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas P3N &mdash; <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f1;
            color: #27332c;
            font-family: Arial, Helvetica, sans-serif;
        }
        .btn-emerald {
            background-color: #185b3a;
            border-color: #185b3a;
            color: #ffffff;
        }
        .btn-emerald:hover {
            background-color: #12452c;
            border-color: #12452c;
            color: #ffffff;
        }
    </style>
</head>
<body class="d-flex align-items-center min-vh-100 py-4">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-6 col-lg-4">
            <div class="card border rounded-2 overflow-hidden" style="border-color: #d9ded9 !important;">
                <div style="height: 3px; background: #b49a46;"></div>
                <div class="card-body p-4">
                    <div class="text-center mb-3">
                        <img src="<?= e(url('assets/logo-kua.png')) ?>" alt="Logo KUA" class="mb-2" style="width: 82px; height: 82px; object-fit: contain;">
                        <h5 class="fw-bold mb-1" style="color: #185b3a;"><?= e(APP_NAME) ?></h5>
                        <p class="text-muted small mb-0">Portal Pembantu Pegawai Pencatat Nikah (P3N) Non-ASN</p>
                    </div>

                    <?php if ($error !== ''): ?>
                        <div class="alert alert-danger py-2 small rounded-3" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i><?= e($error) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" autocomplete="off">
                        <?= Csrf::field() ?>
                        <div class="mb-3">
                            <label for="username" class="form-label small fw-semibold">Username Petugas P3N</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-person-badge"></i></span>
                                <input type="text" id="username" name="username" class="form-control" value="<?= e($usernameInput) ?>" placeholder="Masukkan username P3N" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-shield-lock"></i></span>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-emerald w-100 fw-semibold py-2 rounded-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk sebagai P3N
                        </button>
                    </form>

                    <div class="mt-3 pt-3 border-top text-center text-muted" style="font-size: 0.75rem;">
                        Akses terbatas khusus Pembantu Pegawai Pencatat Nikah (P3N).
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
