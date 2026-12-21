<?php
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

$nikahModel = new Pernikahan();
$keyword = trim((string) ($_GET['q'] ?? ''));
$tempatFilter = trim((string) ($_GET['tempat'] ?? ''));

$daftarNikah = $nikahModel->getAll($keyword, $tempatFilter);

$pageTitle = 'Buku Register Pencatatan Nikah';
require_once __DIR__ . '/../templates/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold text-emerald mb-0">Buku Register Pencatatan Nikah</h5>
        <small class="text-muted">Seluruh akta nikah yang tercatat</small>
    </div>
    <a href="<?= url('pernikahan/form.php') ?>" class="btn btn-emerald fw-semibold rounded-3 px-3">
        <i class="bi bi-plus-circle me-1"></i> Catat Nikah Baru
    </a>
</div>

<div class="card card-kua mb-3">
    <div class="card-body p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light text-muted"><i class="bi bi-search"></i></span>
                    <input type="text" name="q" class="form-control" value="<?= e($keyword) ?>" placeholder="Cari No. Akta, Nama Suami, Nama Istri, Nama Wali, atau Lokasi...">
                </div>
            </div>
            <div class="col-7 col-md-3">
                <select name="tempat" class="form-select">
                    <option value="">Semua Tempat Akad</option>
                    <option value="Kantor KUA" <?= $tempatFilter === 'Kantor KUA' ? 'selected' : '' ?>>Kantor KUA</option>
                    <option value="Luar KUA" <?= $tempatFilter === 'Luar KUA' ? 'selected' : '' ?>>Luar KUA (Bedolan)</option>
                </select>
            </div>
            <div class="col-5 col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-emerald flex-grow-1">Cari</button>
                <?php if ($keyword !== '' || $tempatFilter !== ''): ?>
                    <a href="<?= url('pernikahan/index.php') ?>" class="btn btn-light border">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card card-kua overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">No. Akta Nikah</th>
                    <th>Mempelai Pria</th>
                    <th>Mempelai Wanita</th>
                    <th>Jadwal &amp; Tempat Akad</th>
                    <th>Wali &amp; Mahar</th>
                    <th class="text-center pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftarNikah)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Tidak ada data pencatatan pernikahan yang ditemukan.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftarNikah as $row): ?>
                        <tr>
                            <td class="ps-3 fw-bold text-emerald text-nowrap"><?= e($row['no_akta']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($row['nama_suami']) ?></div>
                                <small class="text-muted d-block"><?= e($row['tempat_lahir_suami']) ?>, <?= formatTanggalSlash($row['tanggal_lahir_suami']) ?> &bull; <?= e($row['status_suami']) ?></small>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($row['nama_istri']) ?></div>
                                <small class="text-muted d-block"><?= e($row['tempat_lahir_istri']) ?>, <?= formatTanggalSlash($row['tanggal_lahir_istri']) ?> &bull; <?= e($row['status_istri']) ?></small>
                            </td>
                            <td class="text-nowrap">
                                <div class="small fw-medium"><?= formatTanggalSlash($row['tanggal_nikah']) ?> (<?= substr($row['waktu_nikah'], 0, 5) ?> WIB)</div>
                                <span class="badge <?= $row['tempat_nikah'] === 'Kantor KUA' ? 'bg-emerald-subtle' : 'gold-badge' ?> rounded-pill" style="font-size: 0.72rem;">
                                    <?= e($row['tempat_nikah']) ?>
                                </span>
                            </td>
                            <td class="small">
                                <div class="fw-medium"><?= e($row['nama_wali']) ?> (<?= e($row['hubungan_wali']) ?>)</div>
                                <span class="text-muted"><?= e($row['mahar']) ?></span>
                            </td>
                            <td class="text-center pe-3 text-nowrap">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="<?= url('pernikahan/detail.php?id=' . (int) $row['id']) ?>" class="btn btn-outline-primary" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= url('pernikahan/form.php?id=' . (int) $row['id']) ?>" class="btn btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="<?= url('pernikahan/cetak.php?id=' . (int) $row['id']) ?>" class="btn btn-outline-success" title="Cetak">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                    <button type="button"
                                            class="btn btn-outline-danger"
                                            title="Hapus"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal"
                                            data-id="<?= (int) $row['id'] ?>"
                                            data-noakta="<?= e($row['no_akta']) ?>"
                                            data-pasangan="<?= e($row['nama_suami'] . ' & ' . $row['nama_istri']) ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white py-2 small text-muted">
        Total ditampilkan: <strong><?= count($daftarNikah) ?></strong> data akta nikah
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= url('pernikahan/hapus.php') ?>">
                <?= Csrf::field() ?>
                <input type="hidden" name="id" id="deleteRecordId" value="">
                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-bold text-danger">
                        <i class="bi bi-trash3-fill me-2"></i>Hapus Data Akta Nikah
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body small">
                    <p class="mb-2">Apakah Anda yakin ingin menghapus pencatatan pernikahan berikut?</p>
                    <div class="p-3 rounded-3 bg-light border">
                        <div><strong>Nomor Akta:</strong> <span id="deleteNoAktaText" class="text-emerald fw-bold"></span></div>
                        <div><strong>Pasangan:</strong> <span id="deletePasanganText"></span></div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light border btn-sm rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm fw-semibold rounded-3 px-3">
                        <i class="bi bi-trash me-1"></i> Ya, Hapus Permanen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('deleteRecordId').value = button.getAttribute('data-id');
            document.getElementById('deleteNoAktaText').textContent = button.getAttribute('data-noakta');
            document.getElementById('deletePasanganText').textContent = button.getAttribute('data-pasangan');
        });
    }
});
</script>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
