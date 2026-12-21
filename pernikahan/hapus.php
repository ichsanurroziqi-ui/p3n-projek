<?php
require_once __DIR__ . '/../app/bootstrap.php';

Auth::requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('pernikahan/index.php');
}

if (!Csrf::verify($_POST['csrf_token'] ?? '')) {
    Session::setFlash('danger', 'Token keamanan tidak valid. Penghapusan dibatalkan.');
    redirect('pernikahan/index.php');
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    $nikahModel = new Pernikahan();
    $record = $nikahModel->findById($id);
    if ($record && $nikahModel->delete($id)) {
        Session::setFlash('success', 'Data Akta Nikah ' . $record['no_akta'] . ' berhasil dihapus.');
    } else {
        Session::setFlash('danger', 'Gagal menghapus data pencatatan pernikahan.');
    }
}

redirect('pernikahan/index.php');
