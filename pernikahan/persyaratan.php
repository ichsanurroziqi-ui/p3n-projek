<?php
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

$nikahModel = new Pernikahan();
$nikahModel->ensureChecklistTable();
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $itemKey = trim((string) ($_POST['item_key'] ?? ''));
    $name = trim((string) ($_POST['nama_persyaratan'] ?? ''));

    if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Token keamanan tidak valid. Muat ulang halaman dan coba lagi.';
    } elseif (in_array($action, ['add', 'update'], true) && $name === '') {
        $errors[] = 'Nama persyaratan wajib diisi.';
    } elseif (strlen($name) > 200) {
        $errors[] = 'Nama persyaratan maksimal 200 karakter.';
    } elseif ($action === 'add') {
        $nikahModel->addRequirement($name);
        $success = 'Persyaratan berhasil ditambahkan.';
    } elseif ($action === 'update' && $itemKey !== '') {
        $nikahModel->updateRequirement($itemKey, $name);
        $success = 'Persyaratan berhasil diperbarui.';
    } elseif ($action === 'delete' && $itemKey !== '') {
        $nikahModel->deleteRequirement($itemKey);
        $success = 'Persyaratan berhasil dihapus.';
    } else {
        $errors[] = 'Aksi tidak dikenali.';
    }
}

$requirements = $nikahModel->getRequirements();
$pageTitle = 'Kelola Persyaratan Nikah';
require_once __DIR__ . '/../templates/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold text-emerald mb-1">Kelola Persyaratan Nikah</h5>
        <small class="text-muted">Daftar ini digunakan pada checklist setiap catatan nikah.</small>
    </div>
    <a href="<?= url('pernikahan/form.php') ?>" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Form Nikah
    </a>
</div>

<?php if ($success !== ''): ?>
    <div class="alert alert-success py-2"><?= e($success) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger py-2">
        <?php foreach ($errors as $error): ?><div><?= e($error) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card card-kua mb-4">
    <div class="card-header bg-white fw-bold text-emerald">Tambah Persyaratan</div>
    <div class="card-body">
        <form method="POST" class="row g-2 align-items-end">
            <?= Csrf::field() ?>
            <input type="hidden" name="action" value="add">
            <div class="col-12 col-md-9">
                <label for="new_requirement" class="form-label small fw-semibold">Nama Persyaratan</label>
                <input id="new_requirement" name="nama_persyaratan" class="form-control" maxlength="200" required>
            </div>
            <div class="col-12 col-md-3 d-grid">
                <button class="btn btn-emerald"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
            </div>
        </form>
    </div>
</div>

<div class="card card-kua">
    <div class="card-header bg-white fw-bold text-emerald">Daftar Persyaratan</div>
    <?php if (empty($requirements)): ?>
        <div class="card-body text-muted">Belum ada persyaratan. Tambahkan persyaratan di atas.</div>
    <?php else: ?>
        <div class="list-group list-group-flush">
            <?php foreach ($requirements as $key => $label): ?>
                <div class="list-group-item p-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-lg">
                            <form method="POST" class="d-flex flex-wrap gap-2">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="item_key" value="<?= e($key) ?>">
                                <input name="nama_persyaratan" class="form-control flex-grow-1" value="<?= e($label) ?>" maxlength="200" required aria-label="Nama persyaratan">
                                <button class="btn btn-outline-emerald"><i class="bi bi-save me-1"></i>Simpan</button>
                            </form>
                        </div>
                        <div class="col-12 col-lg-auto">
                            <form method="POST" onsubmit="return confirm('Hapus persyaratan ini dari seluruh checklist?')">
                                <?= Csrf::field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="item_key" value="<?= e($key) ?>">
                                <button class="btn btn-outline-danger w-100"><i class="bi bi-trash me-1"></i>Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../templates/footer.php'; ?>
