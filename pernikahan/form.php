<?php
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

$nikahModel = new Pernikahan();
$nikahModel->ensureChecklistTable();
$checklistItems = $nikahModel->getRequirements();
$user = Auth::user();

$editId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$isEdit = $editId !== null && $editId > 0;
$existingData = null;

if ($isEdit) {
    $existingData = $nikahModel->findById($editId);
    if (!$existingData) {
        Session::setFlash('danger', 'Data pencatatan pernikahan tidak ditemukan.');
        redirect('pernikahan/index.php');
    }
}
$checkedRequirements = $isEdit ? $nikahModel->getChecklist($editId) : [];

$defaultAlamatKua = trim('Balai Nikah ' . $user['kua_kecamatan'] . ($user['alamat_kua'] !== '' ? ', ' . $user['alamat_kua'] : ''));

$formData = [
    'no_akta'             => $existingData['no_akta'] ?? $nikahModel->generateNoAkta(),
    'nama_suami'          => $existingData['nama_suami'] ?? '',
    'tempat_lahir_suami'  => $existingData['tempat_lahir_suami'] ?? '',
    'tanggal_lahir_suami' => $existingData['tanggal_lahir_suami'] ?? '',
    'status_suami'        => $existingData['status_suami'] ?? 'Perjaka',
    'pekerjaan_suami'     => $existingData['pekerjaan_suami'] ?? '',
    'alamat_suami'        => $existingData['alamat_suami'] ?? '',
    'nama_istri'          => $existingData['nama_istri'] ?? '',
    'tempat_lahir_istri'  => $existingData['tempat_lahir_istri'] ?? '',
    'tanggal_lahir_istri' => $existingData['tanggal_lahir_istri'] ?? '',
    'status_istri'        => $existingData['status_istri'] ?? 'Perawan',
    'pekerjaan_istri'     => $existingData['pekerjaan_istri'] ?? '',
    'alamat_istri'        => $existingData['alamat_istri'] ?? '',
    'nama_wali'           => $existingData['nama_wali'] ?? '',
    'hubungan_wali'       => $existingData['hubungan_wali'] ?? 'Ayah Kandung',
    'tanggal_nikah'       => $existingData['tanggal_nikah'] ?? date('Y-m-d'),
    'waktu_nikah'         => isset($existingData['waktu_nikah']) ? substr($existingData['waktu_nikah'], 0, 5) : '09:00',
    'tempat_nikah'        => $existingData['tempat_nikah'] ?? 'Kantor KUA',
    'alamat_nikah'        => $existingData['alamat_nikah'] ?? $defaultAlamatKua,
    'mahar'               => $existingData['mahar'] ?? '',
    'saksi_1'             => $existingData['saksi_1'] ?? '',
    'saksi_2'             => $existingData['saksi_2'] ?? '',
];

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($formData as $k => $v) {
        $formData[$k] = trim((string) ($_POST[$k] ?? $v));
    }

    if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token keamanan formulir tidak valid. Silakan kirim ulang.';
    } else {
        $validation = PernikahanRequest::validate($_POST);
        $errors = $validation['errors'];
        $cleanData = $validation['data'];
        $checklistValidation = PernikahanRequest::validateChecklist($_POST, array_keys($checklistItems));
        $checkedRequirements = $checklistValidation['checked'];

        if ($nikahModel->isNoAktaExists($cleanData[':no_akta'], $isEdit ? $editId : null)) {
            $errors[] = 'Nomor Akta Nikah "' . $cleanData[':no_akta'] . '" sudah terdaftar di database.';
        }

        if (empty($errors)) {
            if ($isEdit) {
                $nikahModel->update($editId, $cleanData);
                $nikahModel->saveChecklist($editId, $checkedRequirements);
                Session::setFlash('success', 'Data Akta Nikah ' . $cleanData[':no_akta'] . ' berhasil diperbarui.');
            } else {
                $cleanData[':id_petugas'] = Auth::id();
                $nikahModel->create($cleanData);
                $nikahModel->saveChecklist($nikahModel->lastInsertId(), $checkedRequirements);
                Session::setFlash('success', 'Pencatatan pernikahan baru (' . $cleanData[':no_akta'] . ') berhasil disimpan.');
            }
            redirect('pernikahan/index.php');
        }
    }
}

$pageTitle = $isEdit ? 'Edit Pencatatan Nikah' : 'Catat Nikah Baru';
require_once __DIR__ . '/../templates/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold text-emerald mb-0">
            <?= $isEdit ? 'Edit Pencatatan Pernikahan (' . e($existingData['no_akta']) . ')' : 'Form Pencatatan Pernikahan Baru' ?>
        </h5>
        <small class="text-muted">Lengkapi identitas kedua mempelai, wali nikah, jadwal akad, dan saksi</small>
    </div>
    <a href="<?= url('pernikahan/index.php') ?>" class="btn btn-outline-secondary btn-sm rounded-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Register
    </a>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger rounded-3" role="alert">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i>Mohon periksa kembali isian berikut:</div>
        <ul class="mb-0 small">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="POST" class="card card-kua overflow-hidden">
    <?= Csrf::field() ?>
    <div class="card-body p-4">
        <div class="section-divider-title">
            <span class="step-pill">Bagian A</span> Nomor Akta Nikah &amp; Petugas Pencatat
        </div>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="no_akta" class="form-label small fw-semibold">Nomor Akta Nikah <span class="text-danger">*</span></label>
                <input type="text" id="no_akta" name="no_akta" class="form-control fw-bold text-emerald" value="<?= e($formData['no_akta']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Pembantu Pegawai Pencatat Nikah (P3N)</label>
                <input type="text" class="form-control bg-light" value="<?= e($user['nama_lengkap'] . ' (No. Reg: ' . $user['no_registrasi'] . ')') ?>" readonly>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="section-divider-title">
                    <span class="step-pill">Bagian B</span> Identitas Calon Suami
                </div>
                <div class="row g-2">
                    <div class="col-12">
                        <label for="nama_suami" class="form-label small fw-semibold">Nama Lengkap Calon Suami <span class="text-danger">*</span></label>
                        <input type="text" id="nama_suami" name="nama_suami" class="form-control" value="<?= e($formData['nama_suami']) ?>" required>
                    </div>
                    <div class="col-6">
                        <label for="tempat_lahir_suami" class="form-label small fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                        <input type="text" id="tempat_lahir_suami" name="tempat_lahir_suami" class="form-control" value="<?= e($formData['tempat_lahir_suami']) ?>" required>
                    </div>
                    <div class="col-6">
                        <label for="tanggal_lahir_suami" class="form-label small fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" id="tanggal_lahir_suami" name="tanggal_lahir_suami" class="form-control" value="<?= e($formData['tanggal_lahir_suami']) ?>" required>
                    </div>
                    <div class="col-6">
                        <label for="status_suami" class="form-label small fw-semibold">Status Perkawinan <span class="text-danger">*</span></label>
                        <select id="status_suami" name="status_suami" class="form-select">
                            <option value="Perjaka" <?= $formData['status_suami'] === 'Perjaka' ? 'selected' : '' ?>>Perjaka</option>
                            <option value="Duda" <?= $formData['status_suami'] === 'Duda' ? 'selected' : '' ?>>Duda</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="pekerjaan_suami" class="form-label small fw-semibold">Pekerjaan <span class="text-danger">*</span></label>
                        <input type="text" id="pekerjaan_suami" name="pekerjaan_suami" class="form-control" value="<?= e($formData['pekerjaan_suami']) ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="alamat_suami" class="form-label small fw-semibold">Alamat Lengkap Calon Suami <span class="text-danger">*</span></label>
                        <textarea id="alamat_suami" name="alamat_suami" rows="2" class="form-control" required><?= e($formData['alamat_suami']) ?></textarea>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="section-divider-title">
                    <span class="step-pill">Bagian C</span> Identitas Calon Istri
                </div>
                <div class="row g-2">
                    <div class="col-12">
                        <label for="nama_istri" class="form-label small fw-semibold">Nama Lengkap Calon Istri <span class="text-danger">*</span></label>
                        <input type="text" id="nama_istri" name="nama_istri" class="form-control" value="<?= e($formData['nama_istri']) ?>" required>
                    </div>
                    <div class="col-6">
                        <label for="tempat_lahir_istri" class="form-label small fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                        <input type="text" id="tempat_lahir_istri" name="tempat_lahir_istri" class="form-control" value="<?= e($formData['tempat_lahir_istri']) ?>" required>
                    </div>
                    <div class="col-6">
                        <label for="tanggal_lahir_istri" class="form-label small fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                        <input type="date" id="tanggal_lahir_istri" name="tanggal_lahir_istri" class="form-control" value="<?= e($formData['tanggal_lahir_istri']) ?>" required>
                    </div>
                    <div class="col-6">
                        <label for="status_istri" class="form-label small fw-semibold">Status Perkawinan <span class="text-danger">*</span></label>
                        <select id="status_istri" name="status_istri" class="form-select">
                            <option value="Perawan" <?= $formData['status_istri'] === 'Perawan' ? 'selected' : '' ?>>Perawan</option>
                            <option value="Janda" <?= $formData['status_istri'] === 'Janda' ? 'selected' : '' ?>>Janda</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="pekerjaan_istri" class="form-label small fw-semibold">Pekerjaan <span class="text-danger">*</span></label>
                        <input type="text" id="pekerjaan_istri" name="pekerjaan_istri" class="form-control" value="<?= e($formData['pekerjaan_istri']) ?>" required>
                    </div>
                    <div class="col-12">
                        <label for="alamat_istri" class="form-label small fw-semibold">Alamat Lengkap Calon Istri <span class="text-danger">*</span></label>
                        <textarea id="alamat_istri" name="alamat_istri" rows="2" class="form-control" required><?= e($formData['alamat_istri']) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="section-divider-title">
            <span class="step-pill">Bagian D</span> Data Wali, Pelaksanaan Akad &amp; Saksi
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="nama_wali" class="form-label small fw-semibold">Nama Wali Nikah <span class="text-danger">*</span></label>
                <input type="text" id="nama_wali" name="nama_wali" class="form-control" value="<?= e($formData['nama_wali']) ?>" required>
            </div>
            <div class="col-md-6">
                <label for="hubungan_wali" class="form-label small fw-semibold">Hubungan Wali <span class="text-danger">*</span></label>
                <select id="hubungan_wali" name="hubungan_wali" class="form-select">
                    <?php
                    $opsiWali = [
                        'Ayah Kandung',
                        'Kakak Kandung',
                        'Kakek (Ayah dari Ayah)',
                        'Paman (Saudara Ayah)',
                        'Wali Hakim',
                    ];
                    foreach ($opsiWali as $wali):
                    ?>
                        <option value="<?= e($wali) ?>" <?= $formData['hubungan_wali'] === $wali ? 'selected' : '' ?>><?= e($wali) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label for="tanggal_nikah" class="form-label small fw-semibold">Tanggal Akad Nikah <span class="text-danger">*</span></label>
                <input type="date" id="tanggal_nikah" name="tanggal_nikah" class="form-control" value="<?= e($formData['tanggal_nikah']) ?>" required>
            </div>
            <div class="col-md-4">
                <label for="waktu_nikah" class="form-label small fw-semibold">Waktu Akad (WIB) <span class="text-danger">*</span></label>
                <input type="time" id="waktu_nikah" name="waktu_nikah" class="form-control" value="<?= e($formData['waktu_nikah']) ?>" required>
            </div>
            <div class="col-md-4">
                <label for="tempat_nikah" class="form-label small fw-semibold">Lokasi Pelaksanaan <span class="text-danger">*</span></label>
                <select id="tempat_nikah" name="tempat_nikah" class="form-select">
                    <option value="Kantor KUA" <?= $formData['tempat_nikah'] === 'Kantor KUA' ? 'selected' : '' ?>>Kantor KUA</option>
                    <option value="Luar KUA" <?= $formData['tempat_nikah'] === 'Luar KUA' ? 'selected' : '' ?>>Luar KUA (Bedolan)</option>
                </select>
            </div>
            <div class="col-12">
                <label for="alamat_nikah" class="form-label small fw-semibold">Alamat Lokasi Akad <span class="text-danger">*</span></label>
                <textarea id="alamat_nikah" name="alamat_nikah" rows="2" class="form-control" required><?= e($formData['alamat_nikah']) ?></textarea>
            </div>
            <div class="col-md-4">
                <label for="mahar" class="form-label small fw-semibold">Mas Kawin (Mahar) <span class="text-danger">*</span></label>
                <input type="text" id="mahar" name="mahar" class="form-control" value="<?= e($formData['mahar']) ?>" required>
            </div>
            <div class="col-md-4">
                <label for="saksi_1" class="form-label small fw-semibold">Saksi 1 <span class="text-danger">*</span></label>
                <input type="text" id="saksi_1" name="saksi_1" class="form-control" value="<?= e($formData['saksi_1']) ?>" required>
            </div>
            <div class="col-md-4">
                <label for="saksi_2" class="form-label small fw-semibold">Saksi 2 <span class="text-danger">*</span></label>
                <input type="text" id="saksi_2" name="saksi_2" class="form-control" value="<?= e($formData['saksi_2']) ?>" required>
            </div>
        </div>

        <div class="section-divider-title mt-4">
            <span class="step-pill">Bagian E</span> Pemeriksaan Persyaratan Nikah
        </div>
        <div class="alert alert-info py-2 small mb-3">
            Centang dokumen yang sudah diterima dan diperiksa. Catatan nikah tetap dapat disimpan meskipun persyaratan belum lengkap; checklist dapat diperbarui nanti melalui menu edit.
        </div>
        <div class="row g-2">
            <?php foreach ($checklistItems as $key => $label): ?>
                <div class="col-12 col-md-6">
                    <label class="d-flex align-items-start gap-2 border rounded-3 p-3 h-100">
                        <input class="form-check-input mt-1 flex-shrink-0" type="checkbox" name="persyaratan[]" value="<?= e($key) ?>" <?= in_array($key, $checkedRequirements, true) ? 'checked' : '' ?>>
                        <span><?= e($label) ?></span>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="card-footer bg-white py-3 d-flex justify-content-end gap-2">
        <a href="<?= url('pernikahan/index.php') ?>" class="btn btn-light border rounded-3 px-3">Batal</a>
        <button type="submit" class="btn btn-emerald fw-semibold rounded-3 px-4">
            <i class="bi bi-save me-1"></i> <?= $isEdit ? 'Perbarui Data Pernikahan' : 'Simpan Pencatatan Nikah' ?>
        </button>
    </div>
</form>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
