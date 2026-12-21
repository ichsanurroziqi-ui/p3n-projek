<?php
require_once __DIR__ . '/app/bootstrap.php';

Auth::requireLogin();

$nikahModel = new Pernikahan();
$user = Auth::user();

$startDate = trim((string) ($_GET['start_date'] ?? date('Y-m-01')));
$endDate   = trim((string) ($_GET['end_date'] ?? date('Y-m-t')));
$tempat    = trim((string) ($_GET['tempat'] ?? ''));

$laporanData = $nikahModel->getLaporan($startDate, $endDate, $tempat);

$totalLaporan = count($laporanData);
$diKuaCount = count(array_filter($laporanData, fn($r) => $r['tempat_nikah'] === 'Kantor KUA'));
$luarKuaCount = count(array_filter($laporanData, fn($r) => $r['tempat_nikah'] === 'Luar KUA'));

$periodeText = 'Periode: '
    . ($startDate !== '' ? formatTanggalIndo($startDate) : 'Awal')
    . ' s.d. '
    . ($endDate !== '' ? formatTanggalIndo($endDate) : 'Sekarang')
    . ($tempat !== '' ? " ({$tempat})" : ' (Semua Lokasi Akad)');

$pageTitle = 'Laporan Periodik Pencatatan Nikah';
require_once __DIR__ . '/templates/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
    <div>
        <h5 class="fw-bold text-emerald mb-0">Laporan Periodik Pencatatan Pernikahan</h5>
        <small class="text-muted">Rekapitulasi akta nikah dari database berdasarkan rentang tanggal dan lokasi akad</small>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-emerald fw-semibold rounded-3 px-3">
        <i class="bi bi-printer me-1"></i> Cetak Laporan
    </button>
</div>

<div class="card card-kua mb-4 no-print">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-6 col-md-3">
                <label for="start_date" class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" id="start_date" name="start_date" class="form-control form-control-sm" value="<?= e($startDate) ?>">
            </div>
            <div class="col-6 col-md-3">
                <label for="end_date" class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" id="end_date" name="end_date" class="form-control form-control-sm" value="<?= e($endDate) ?>">
            </div>
            <div class="col-7 col-md-3">
                <label for="tempat" class="form-label small fw-semibold mb-1">Tempat Akad Nikah</label>
                <select id="tempat" name="tempat" class="form-select form-select-sm">
                    <option value="">Semua Tempat Akad</option>
                    <option value="Kantor KUA" <?= $tempat === 'Kantor KUA' ? 'selected' : '' ?>>Kantor KUA</option>
                    <option value="Luar KUA" <?= $tempat === 'Luar KUA' ? 'selected' : '' ?>>Luar KUA</option>
                </select>
            </div>
            <div class="col-5 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-emerald btn-sm flex-grow-1">Tampilkan</button>
                <a href="<?= url('laporan.php?start_date=&end_date=&tempat=') ?>" class="btn btn-light border btn-sm">Semua</a>
            </div>
        </form>
    </div>
</div>

<div class="card card-kua p-3 p-md-4">
    <div class="kop-surat text-center mb-4">
        <h6 class="text-uppercase fw-bold mb-1">Kementerian Agama Republik Indonesia</h6>
        <h5 class="text-uppercase fw-bold text-emerald mb-1"><?= e(strtoupper($user['kua_kecamatan'])) ?></h5>
        <div class="fw-semibold small">LAPORAN REKAPITULASI PENCATATAN PERNIKAHAN</div>
        <div class="small text-muted"><?= e($periodeText) ?></div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-4">
            <div class="p-3 rounded-3 border bg-light text-center">
                <div class="small text-muted">Total Pernikahan</div>
                <div class="fs-4 fw-bold text-emerald"><?= $totalLaporan ?></div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="p-3 rounded-3 border bg-light text-center">
                <div class="small text-muted">Akad di Kantor KUA</div>
                <div class="fs-4 fw-bold text-success"><?= $diKuaCount ?></div>
            </div>
        </div>
        <div class="col-12 col-sm-4">
            <div class="p-3 rounded-3 border bg-light text-center">
                <div class="small text-muted">Akad di Luar KUA</div>
                <div class="fs-4 fw-bold text-warning-emphasis"><?= $luarKuaCount ?></div>
            </div>
        </div>
    </div>

    <div class="table-responsive mb-4">
        <table class="table table-bordered align-middle small mb-0">
            <thead class="table-light text-center">
                <tr>
                    <th width="42">No</th>
                    <th>No. Akta Nikah</th>
                    <th>Tanggal Akad</th>
                    <th>Nama Suami</th>
                    <th>Nama Istri</th>
                    <th>Wali Nikah</th>
                    <th>Lokasi Akad</th>
                    <th>Mahar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($laporanData)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            Tidak ada data pencatatan pernikahan pada periode dan lokasi tersebut.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($laporanData as $idx => $row): ?>
                        <tr>
                            <td class="text-center"><?= $idx + 1 ?></td>
                            <td class="fw-semibold text-emerald text-nowrap"><?= e($row['no_akta']) ?></td>
                            <td class="text-nowrap"><?= formatTanggalSlash($row['tanggal_nikah']) ?></td>
                            <td><?= e($row['nama_suami']) ?></td>
                            <td><?= e($row['nama_istri']) ?></td>
                            <td><?= e($row['nama_wali']) ?></td>
                            <td class="text-nowrap"><?= e($row['tempat_nikah']) ?></td>
                            <td><?= e($row['mahar']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="row mt-4 small">
        <div class="col-12 col-sm-6"></div>
        <div class="col-12 col-sm-6 text-center">
            <div class="mb-5">Mengetahui,<br>Pembantu Pegawai Pencatat Nikah (P3N),</div>
            <div class="fw-bold text-decoration-underline mt-4 pt-2"><?= e($user['nama_lengkap']) ?></div>
            <div>No. Reg: <?= e($user['no_registrasi']) ?></div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
