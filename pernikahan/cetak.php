<?php
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

$id = (int) ($_GET['id'] ?? 0);
$nikahModel = new Pernikahan();
$data = $nikahModel->findById($id);

if (!$data) {
    Session::setFlash('danger', 'Data akta nikah tidak ditemukan.');
    redirect('pernikahan/index.php');
}

$kotaKua = trim((string) preg_replace('/^KUA\s+(Kecamatan|Kec\.)\s+/i', '', $data['kua_kecamatan']));

$pageTitle = 'Cetak Salinan Register - ' . $data['no_akta'];
require_once __DIR__ . '/../templates/header.php';
?>

<div class="official-paper mb-3 bg-transparent border-0 shadow-none no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="<?= url('pernikahan/detail.php?id=' . (int) $data['id']) ?>" class="btn btn-outline-secondary btn-sm rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <button type="button" onclick="window.print()" class="btn btn-emerald btn-sm fw-semibold rounded-3 px-4 shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak Salinan Register
        </button>
    </div>
</div>

<div class="official-paper p-4 p-md-5">
    <div class="kop-surat text-center">
        <div class="kop-emblem mb-2">
            <i class="bi bi-award-fill fs-2"></i>
        </div>
        <h6 class="text-uppercase fw-bold mb-1" style="letter-spacing: 0.04em;">Kementerian Agama Republik Indonesia</h6>
        <h5 class="text-uppercase fw-bold text-emerald mb-1"><?= e(strtoupper($data['kua_kecamatan'])) ?></h5>
        <?php if (!empty($data['alamat_kua'])): ?>
            <div class="small text-muted"><?= e($data['alamat_kua']) ?> &bull; Layanan Pencatatan Pernikahan</div>
        <?php endif; ?>
    </div>

    <div class="text-center mb-4">
        <h6 class="fw-bold text-uppercase text-decoration-underline mb-1">Salinan Buku Register Pencatatan Pernikahan</h6>
        <div class="fw-bold text-emerald">Nomor Akta Nikah: <?= e($data['no_akta']) ?></div>
    </div>

    <p class="small mb-4">
        Berdasarkan Buku Register Pencatatan Pernikahan Pembantu Pegawai Pencatat Nikah (P3N) pada <strong><?= e($data['kua_kecamatan']) ?></strong>, menerangkan bahwa telah dilangsungkan akad nikah yang sah menurut syariat Islam dan peraturan perundang-undangan antara:
    </p>

    <div class="mb-4">
        <h6 class="fw-bold small text-uppercase text-emerald mb-2">I. Mempelai Pria (Suami)</h6>
        <table class="table table-sm table-borderless small mb-0">
            <tr><td width="190">Nama Lengkap</td><td>: <strong><?= e($data['nama_suami']) ?></strong></td></tr>
            <tr><td>Tempat, Tanggal Lahir</td><td>: <?= e($data['tempat_lahir_suami']) ?>, <?= formatTanggalIndo($data['tanggal_lahir_suami']) ?></td></tr>
            <tr><td>Status / Pekerjaan</td><td>: <?= e($data['status_suami']) ?> / <?= e($data['pekerjaan_suami']) ?></td></tr>
            <tr><td>Alamat Tempat Tinggal</td><td>: <?= e($data['alamat_suami']) ?></td></tr>
        </table>
    </div>

    <div class="mb-4">
        <h6 class="fw-bold small text-uppercase text-emerald mb-2">II. Mempelai Wanita (Istri)</h6>
        <table class="table table-sm table-borderless small mb-0">
            <tr><td width="190">Nama Lengkap</td><td>: <strong><?= e($data['nama_istri']) ?></strong></td></tr>
            <tr><td>Tempat, Tanggal Lahir</td><td>: <?= e($data['tempat_lahir_istri']) ?>, <?= formatTanggalIndo($data['tanggal_lahir_istri']) ?></td></tr>
            <tr><td>Status / Pekerjaan</td><td>: <?= e($data['status_istri']) ?> / <?= e($data['pekerjaan_istri']) ?></td></tr>
            <tr><td>Alamat Tempat Tinggal</td><td>: <?= e($data['alamat_istri']) ?></td></tr>
        </table>
    </div>

    <div class="mb-5">
        <h6 class="fw-bold small text-uppercase text-emerald mb-2">III. Keterangan Pelaksanaan Akad Nikah</h6>
        <table class="table table-sm table-borderless small mb-0">
            <tr><td width="190">Hari, Tanggal Akad</td><td>: <?= formatTanggalIndo($data['tanggal_nikah'], true) ?></td></tr>
            <tr><td>Waktu Akad</td><td>: Pukul <?= substr($data['waktu_nikah'], 0, 5) ?> WIB</td></tr>
            <tr><td>Tempat Pelaksanaan</td><td>: <?= e($data['tempat_nikah']) ?> &mdash; <?= e($data['alamat_nikah']) ?></td></tr>
            <tr><td>Wali Nikah</td><td>: <?= e($data['nama_wali']) ?> (<?= e($data['hubungan_wali']) ?>)</td></tr>
            <tr><td>Mas Kawin (Mahar)</td><td>: <strong><?= e($data['mahar']) ?></strong></td></tr>
            <tr><td>Saksi-Saksi Akad</td><td>: 1. <?= e($data['saksi_1']) ?> &nbsp;&nbsp;&nbsp; 2. <?= e($data['saksi_2']) ?></td></tr>
        </table>
    </div>

    <div class="row mt-4 pt-3 small">
        <div class="col-12 text-center">
            <div class="mb-1"><?= e($kotaKua !== '' ? $kotaKua : 'KUA') ?>, <?= formatTanggalIndo(date('Y-m-d')) ?></div>
            <div class="mb-5">Pembantu Pegawai Pencatat Nikah (P3N),</div>
            <div class="fw-bold text-decoration-underline mt-4 pt-3"><?= e($data['nama_ppn']) ?></div>
            <div>No. Reg: <?= e($data['no_reg_ppn']) ?></div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
