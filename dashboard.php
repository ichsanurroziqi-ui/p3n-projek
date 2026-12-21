<?php
require_once __DIR__ . '/app/bootstrap.php';

Auth::requireLogin();

$nikahModel = new Pernikahan();
$stat = $nikahModel->getStatistik();
$recentRecords = $nikahModel->getRecent(5);
$user = Auth::user();

$pageTitle = 'Dashboard P3N';
require_once __DIR__ . '/templates/header.php';
?>

<div class="card card-kua mb-4">
    <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge gold-badge px-2 py-1 rounded-2">
                    <i class="bi bi-building-check me-1"></i><?= e($user['kua_kecamatan']) ?>
                </span>
                <span class="badge bg-emerald-subtle px-2 py-1 rounded-2">
                    <i class="bi bi-person-check-fill me-1"></i>No. Reg: <?= e($user['no_registrasi']) ?>
                </span>
            </div>
            <h4 class="fw-bold text-emerald mb-1">Selamat Bertugas, <?= e($user['nama_lengkap']) ?></h4>
            <p class="text-muted small mb-0">
                Jabatan: <strong class="text-dark"><?= e($user['jabatan']) ?></strong> &mdash; Pencatatan buku register pernikahan.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= url('pernikahan/form.php') ?>" class="btn btn-emerald fw-semibold rounded-3 px-3">
                <i class="bi bi-plus-circle me-1"></i> Catat Nikah Baru
            </a>
            <a href="<?= url('laporan.php') ?>" class="btn btn-outline-emerald fw-semibold rounded-3 px-3">
                <i class="bi bi-file-earmark-bar-graph me-1"></i> Laporan Periodik
            </a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card card-kua stat-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-medium mb-1">Total Akta Tercatat</div>
                    <div class="fs-2 fw-bold text-emerald"><?= $stat['total'] ?></div>
                </div>
                <div class="bg-emerald-subtle rounded-3 p-3 d-none d-sm-flex">
                    <i class="bi bi-journal-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-kua stat-card gold-accent h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-medium mb-1">Pernikahan Bulan Ini</div>
                    <div class="fs-2 fw-bold text-dark"><?= $stat['bulan_ini'] ?></div>
                </div>
                <div class="gold-badge rounded-3 p-3 d-none d-sm-flex">
                    <i class="bi bi-calendar-heart fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-kua stat-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-medium mb-1">Akad di Kantor KUA</div>
                    <div class="fs-2 fw-bold text-success"><?= $stat['di_kua'] ?></div>
                </div>
                <div class="bg-success-subtle text-success rounded-3 p-3 d-none d-sm-flex">
                    <i class="bi bi-building fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card card-kua stat-card gold-accent h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-medium mb-1">Akad di Luar KUA</div>
                    <div class="fs-2 fw-bold text-warning-emphasis"><?= $stat['luar_kua'] ?></div>
                </div>
                <div class="bg-warning-subtle text-warning-emphasis rounded-3 p-3 d-none d-sm-flex">
                    <i class="bi bi-geo-alt fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-kua overflow-hidden">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <h6 class="mb-0 fw-bold text-emerald">
            <i class="bi bi-clock-history me-2"></i>Pencatatan Nikah Terbaru
        </h6>
        <a href="<?= url('pernikahan/index.php') ?>" class="btn btn-sm btn-outline-emerald rounded-3">
            Lihat Buku Register Lengkap <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No. Akta Nikah</th>
                    <th>Mempelai Pria (Suami)</th>
                    <th>Mempelai Wanita (Istri)</th>
                    <th>Tanggal &amp; Lokasi Akad</th>
                    <th>Wali Nikah</th>
                    <th class="text-center pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($recentRecords)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada data pernikahan yang tercatat. Klik <strong>Catat Nikah Baru</strong> untuk memulai pencatatan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($recentRecords as $row): ?>
                        <tr>
                            <td class="ps-3 fw-semibold text-emerald text-nowrap"><?= e($row['no_akta']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($row['nama_suami']) ?></div>
                                <small class="text-muted"><?= e($row['tempat_lahir_suami']) ?>, <?= formatTanggalSlash($row['tanggal_lahir_suami']) ?> (<?= e($row['status_suami']) ?>)</small>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($row['nama_istri']) ?></div>
                                <small class="text-muted"><?= e($row['tempat_lahir_istri']) ?>, <?= formatTanggalSlash($row['tanggal_lahir_istri']) ?> (<?= e($row['status_istri']) ?>)</small>
                            </td>
                            <td class="text-nowrap">
                                <div class="small fw-medium"><?= formatTanggalSlash($row['tanggal_nikah']) ?> &bull; <?= substr($row['waktu_nikah'], 0, 5) ?> WIB</div>
                                <span class="badge <?= $row['tempat_nikah'] === 'Kantor KUA' ? 'bg-emerald-subtle' : 'gold-badge' ?> rounded-pill" style="font-size: 0.72rem;">
                                    <?= e($row['tempat_nikah']) ?>
                                </span>
                            </td>
                            <td class="small">
                                <div class="fw-medium"><?= e($row['nama_wali']) ?></div>
                                <span class="text-muted"><?= e($row['hubungan_wali']) ?></span>
                            </td>
                            <td class="text-center pe-3 text-nowrap">
                                <a href="<?= url('pernikahan/detail.php?id=' . (int) $row['id']) ?>" class="btn btn-sm btn-outline-primary rounded-3 me-1" title="Detail Akta">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= url('pernikahan/cetak.php?id=' . (int) $row['id']) ?>" class="btn btn-sm btn-outline-emerald rounded-3" title="Cetak Salinan">
                                    <i class="bi bi-printer"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
