<?php
require_once __DIR__ . '/app/bootstrap.php';

Auth::requireLogin();

$petugasModel = new Petugas();
$userId = Auth::id();
$petugas = $petugasModel->findById($userId);

if (!$petugas) {
    Auth::logout();
    redirect('login.php');
}

$profilErrors = [];
$passwordErrors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
        Session::setFlash('danger', 'Token keamanan tidak valid.');
        redirect('profil.php');
    }

    if ($action === 'update_profil') {
        $noReg    = trim((string) ($_POST['no_registrasi'] ?? ''));
        $nama     = trim((string) ($_POST['nama_lengkap'] ?? ''));
        $jabatan  = trim((string) ($_POST['jabatan'] ?? ''));
        $kua      = trim((string) ($_POST['kua_kecamatan'] ?? ''));
        $alamat   = trim((string) ($_POST['alamat_kua'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));

        if ($noReg === '') $profilErrors[] = 'No. Registrasi / SK Pengangkatan wajib diisi.';
        if ($nama === '') $profilErrors[] = 'Nama Lengkap wajib diisi.';
        if ($jabatan === '') $profilErrors[] = 'Jabatan wajib diisi.';
        if ($kua === '') $profilErrors[] = 'KUA Kecamatan wajib diisi.';
        if ($username === '') $profilErrors[] = 'Username wajib diisi.';

        if ($noReg !== '' && $petugasModel->isNoRegistrasiTaken($noReg, $userId)) {
            $profilErrors[] = 'No. Registrasi sudah digunakan oleh petugas lain.';
        }
        if ($username !== '' && $petugasModel->isUsernameTaken($username, $userId)) {
            $profilErrors[] = 'Username sudah digunakan oleh petugas lain.';
        }

        if (empty($profilErrors)) {
            $petugasModel->updateProfil($userId, [
                'no_registrasi' => $noReg,
                'nama_lengkap'  => $nama,
                'jabatan'       => $jabatan,
                'kua_kecamatan' => $kua,
                'alamat_kua'    => $alamat,
                'username'      => $username,
            ]);

            $updatedPetugas = $petugasModel->findById($userId);
            if ($updatedPetugas) {
                Auth::loginUser($updatedPetugas);
            }
            Session::setFlash('success', 'Profil Pembantu Pegawai Pencatat Nikah (P3N) Non-ASN berhasil diperbarui.');
            redirect('profil.php');
        }
    } elseif ($action === 'update_password') {
        $pwdLama = (string) ($_POST['password_lama'] ?? '');
        $pwdBaru = (string) ($_POST['password_baru'] ?? '');
        $pwdKonf = (string) ($_POST['password_konfirmasi'] ?? '');

        if (!password_verify($pwdLama, $petugas['password'])) {
            $passwordErrors[] = 'Password lama tidak sesuai.';
        }
        if (strlen($pwdBaru) < 6) {
            $passwordErrors[] = 'Password baru minimal 6 karakter.';
        }
        if ($pwdBaru !== $pwdKonf) {
            $passwordErrors[] = 'Konfirmasi password baru tidak cocok.';
        }

        if (empty($passwordErrors)) {
            $petugasModel->updatePassword($userId, $pwdBaru);
            Session::setFlash('success', 'Password akun P3N berhasil diperbarui.');
            redirect('profil.php');
        }
    }
}

$pageTitle = 'Profil Petugas P3N';
require_once __DIR__ . '/templates/header.php';
?>

<div class="mb-3">
    <h5 class="fw-bold text-emerald mb-0">Profil Pembantu Pegawai Pencatat Nikah (P3N) Non-ASN</h5>
    <small class="text-muted">Sesuaikan identitas petugas dan kredensial masuk agar tercantum pada setiap cetakan akta dan laporan</small>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card card-kua text-center p-4 h-100">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle shadow-sm" style="width: 82px; height: 82px; background-color: #166534; color: #f6d878; border: 3px solid #c59b27;">
                <i class="bi bi-person-badge-fill fs-1"></i>
            </div>
            <h6 class="fw-bold mb-1"><?= e($petugas['nama_lengkap']) ?></h6>
            <div class="small text-muted mb-2"><?= e($petugas['jabatan']) ?></div>
            <span class="badge bg-emerald-subtle rounded-pill px-3 py-1 mx-auto mb-3">
                No. Reg: <?= e($petugas['no_registrasi']) ?>
            </span>
            <div class="border-top pt-3 text-start small">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Unit Kerja:</span>
                    <strong><?= e($petugas['kua_kecamatan']) ?></strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Username:</span>
                    <code><?= e($petugas['username']) ?></code>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Status:</span>
                    <span class="badge gold-badge">P3N Non-ASN</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <form method="POST" class="card card-kua mb-4">
            <?= Csrf::field() ?>
            <input type="hidden" name="action" value="update_profil">
            <div class="card-header bg-white py-3 fw-bold text-emerald">
                <i class="bi bi-person-lines-fill me-2"></i>Pembaruan Identitas P3N Non-ASN
            </div>
            <div class="card-body p-4">
                <?php if (!empty($profilErrors)): ?>
                    <div class="alert alert-danger py-2 small rounded-3">
                        <ul class="mb-0">
                            <?php foreach ($profilErrors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="no_registrasi" class="form-label small fw-semibold">No. Registrasi / SK Pengangkatan <span class="text-danger">*</span></label>
                        <input type="text" id="no_registrasi" name="no_registrasi" class="form-control" value="<?= e($petugas['no_registrasi']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="username" class="form-label small fw-semibold">Username Login <span class="text-danger">*</span></label>
                        <input type="text" id="username" name="username" class="form-control" value="<?= e($petugas['username']) ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="nama_lengkap" class="form-label small fw-semibold">Nama Lengkap &amp; Gelar <span class="text-danger">*</span></label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" class="form-control" value="<?= e($petugas['nama_lengkap']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="jabatan" class="form-label small fw-semibold">Jabatan <span class="text-danger">*</span></label>
                        <input type="text" id="jabatan" name="jabatan" class="form-control" value="<?= e($petugas['jabatan']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="kua_kecamatan" class="form-label small fw-semibold">KUA Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" id="kua_kecamatan" name="kua_kecamatan" class="form-control" value="<?= e($petugas['kua_kecamatan']) ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="alamat_kua" class="form-label small fw-semibold">Alamat Kantor KUA</label>
                        <input type="text" id="alamat_kua" name="alamat_kua" class="form-control" value="<?= e($petugas['alamat_kua']) ?>" placeholder="Alamat kantor KUA kecamatan">
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white py-3 text-end">
                <button type="submit" class="btn btn-emerald fw-semibold rounded-3 px-4">
                    <i class="bi bi-check-circle me-1"></i> Simpan Perubahan Profil
                </button>
            </div>
        </form>

        <form method="POST" class="card card-kua">
            <?= Csrf::field() ?>
            <input type="hidden" name="action" value="update_password">
            <div class="card-header bg-white py-3 fw-bold text-emerald">
                <i class="bi bi-shield-lock-fill me-2"></i>Ubah Password Akun P3N
            </div>
            <div class="card-body p-4">
                <?php if (!empty($passwordErrors)): ?>
                    <div class="alert alert-danger py-2 small rounded-3">
                        <ul class="mb-0">
                            <?php foreach ($passwordErrors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="password_lama" class="form-label small fw-semibold">Password Lama</label>
                        <input type="password" id="password_lama" name="password_lama" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label for="password_baru" class="form-label small fw-semibold">Password Baru</label>
                        <input type="password" id="password_baru" name="password_baru" class="form-control" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="col-md-4">
                        <label for="password_konfirmasi" class="form-label small fw-semibold">Konfirmasi Password</label>
                        <input type="password" id="password_konfirmasi" name="password_konfirmasi" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white py-3 text-end">
                <button type="submit" class="btn btn-outline-emerald fw-semibold rounded-3 px-4">
                    <i class="bi bi-key me-1"></i> Perbarui Password
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
