<?php
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$nikahModel = new Pernikahan();
$nikahModel->ensureChecklistTable();
$data = $nikahModel->findById($id);

if (!$data) {
    Session::setFlash('danger', 'Data akta nikah tidak ditemukan.');
    redirect('pernikahan/index.php');
}
$checklistItems = $nikahModel->getRequirements();
$checkedRequirements = $nikahModel->getChecklist($id);
$requirementsComplete = count($checkedRequirements) === count($checklistItems);

$pageTitle = 'Detail Akta ' . $data['no_akta'];
require_once __DIR__ . '/../templates/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="<?= url('pernikahan/index.php') ?>" class="btn btn-outline-secondary btn-sm rounded-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Register
    </a>
    <div class="d-flex gap-2">
        <a href="<?= url('pernikahan/form.php?id=' . (int) $data['id']) ?>" class="btn btn-outline-warning btn-sm fw-semibold rounded-3 px-3">
            <i class="bi bi-pencil-square me-1"></i> Edit Akta
        </a>
        <a href="<?= url('pernikahan/cetak.php?id=' . (int) $data['id']) ?>" class="btn btn-emerald btn-sm fw-semibold rounded-3 px-3">
            <i class="bi bi-printer me-1"></i> Cetak Salinan Register
        </a>
    </div>
</div>

<div class="card card-kua overflow-hidden">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <span class="text-muted small d-block">Nomor Akta Nikah</span>
            <h5 class="fw-bold text-emerald mb-0"><?= e($data['no_akta']) ?></h5>
        </div>
        <span class="badge <?= $data['tempat_nikah'] === 'Kantor KUA' ? 'bg-emerald-subtle' : 'gold-badge' ?> rounded-pill px-3 py-2">
            <?= e($data['tempat_nikah']) ?>
        </span>
    </div>
    <div class="card-body p-4">
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="p-3 rounded-3 border bg-light bg-opacity-50 h-100">
                    <h6 class="fw-bold text-emerald border-bottom pb-2 mb-3">
                        <i class="bi bi-person-fill me-1"></i>Identitas Mempelai Pria (Suami)
                    </h6>
                    <table class="table table-sm table-borderless mb-0 small">
                        <tr><td width="135" class="text-muted">Nama Lengkap</td><td>: <strong><?= e($data['nama_suami']) ?></strong></td></tr>
                        <tr><td class="text-muted">Tempat, Tgl Lahir</td><td>: <?= e($data['tempat_lahir_suami']) ?>, <?= formatTanggalIndo($data['tanggal_lahir_suami']) ?></td></tr>
                        <tr><td class="text-muted">Status</td><td>: <?= e($data['status_suami']) ?></td></tr>
                        <tr><td class="text-muted">Pekerjaan</td><td>: <?= e($data['pekerjaan_suami']) ?></td></tr>
                        <tr><td class="text-muted">Alamat Lengkap</td><td>: <?= e($data['alamat_suami']) ?></td></tr>
                    </table>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 rounded-3 border bg-light bg-opacity-50 h-100">
                    <h6 class="fw-bold text-emerald border-bottom pb-2 mb-3">
                        <i class="bi bi-person-heart me-1"></i>Identitas Mempelai Wanita (Istri)
                    </h6>
                    <table class="table table-sm table-borderless mb-0 small">
                        <tr><td width="135" class="text-muted">Nama Lengkap</td><td>: <strong><?= e($data['nama_istri']) ?></strong></td></tr>
                        <tr><td class="text-muted">Tempat, Tgl Lahir</td><td>: <?= e($data['tempat_lahir_istri']) ?>, <?= formatTanggalIndo($data['tanggal_lahir_istri']) ?></td></tr>
                        <tr><td class="text-muted">Status</td><td>: <?= e($data['status_istri']) ?></td></tr>
                        <tr><td class="text-muted">Pekerjaan</td><td>: <?= e($data['pekerjaan_istri']) ?></td></tr>
                        <tr><td class="text-muted">Alamat Lengkap</td><td>: <?= e($data['alamat_istri']) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="p-3 rounded-3 border">
            <h6 class="fw-bold text-emerald border-bottom pb-2 mb-3">
                <i class="bi bi-file-earmark-check me-1"></i>Keterangan Wali, Akad Nikah &amp; Saksi
            </h6>
            <div class="row g-3 small">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td width="150" class="text-muted">Hari / Tanggal Akad</td><td>: <strong><?= formatTanggalIndo($data['tanggal_nikah'], true) ?></strong></td></tr>
                        <tr><td class="text-muted">Waktu Akad</td><td>: Pukul <?= substr($data['waktu_nikah'], 0, 5) ?> WIB</td></tr>
                        <tr><td class="text-muted">Lokasi Pelaksanaan</td><td>: <?= e($data['tempat_nikah']) ?></td></tr>
                        <tr><td class="text-muted">Alamat Lokasi Akad</td><td>: <?= e($data['alamat_nikah']) ?></td></tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <table class="table table-sm table-borderless mb-0">
                        <tr><td width="150" class="text-muted">Wali Nikah</td><td>: <?= e($data['nama_wali']) ?> (<?= e($data['hubungan_wali']) ?>)</td></tr>
                        <tr><td class="text-muted">Mas Kawin (Mahar)</td><td>: <strong class="text-emerald"><?= e($data['mahar']) ?></strong></td></tr>
                        <tr><td class="text-muted">Saksi 1</td><td>: <?= e($data['saksi_1']) ?></td></tr>
                        <tr><td class="text-muted">Saksi 2</td><td>: <?= e($data['saksi_2']) ?></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="p-3 rounded-3 border mt-3">
            <h6 class="fw-bold text-emerald border-bottom pb-2 mb-3">
                <i class="bi bi-clipboard-check me-1"></i>Persyaratan Nikah
                <span class="badge <?= $requirementsComplete ? 'bg-success' : 'bg-warning text-dark' ?> ms-2">
                    <?= $requirementsComplete ? 'Lengkap' : count($checkedRequirements) . ' dari ' . count($checklistItems) . ' diperiksa' ?>
                </span>
            </h6>
            <div class="row g-2 small">
                <?php foreach ($checklistItems as $key => $label): ?>
                    <div class="col-12 col-md-6">
                        <span class="<?= in_array($key, $checkedRequirements, true) ? 'text-success' : 'text-danger' ?> me-1">
                            <i class="bi <?= in_array($key, $checkedRequirements, true) ? 'bi-check-circle-fill' : 'bi-x-circle' ?>"></i>
                        </span>
                        <?= e($label) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="card-footer bg-light py-2 px-4 d-flex flex-wrap justify-content-between align-items-center small text-muted">
        <span>Dicatat oleh P3N: <strong class="text-dark"><?= e($data['nama_ppn']) ?></strong> (No. Reg: <?= e($data['no_reg_ppn']) ?>)</span>
        <span><?= e($data['kua_kecamatan']) ?></span>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
