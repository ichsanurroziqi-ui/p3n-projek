</main>

<footer class="bg-white border-top py-3 text-center text-muted small mt-auto no-print">
    <div class="container">
        &copy; <?= date('Y') ?> <strong><?= e(APP_NAME) ?></strong> &mdash; Sistem Pencatatan Pernikahan Khusus Pembantu Pegawai Pencatat Nikah (P3N) Non-ASN
    </div>
</footer>

<div class="modal fade no-print" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h6 class="modal-title fw-bold">Konfirmasi Keluar</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body small text-muted">
                Akhiri sesi Pembantu Pegawai Pencatat Nikah (P3N) saat ini?
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-light border btn-sm rounded-3" data-bs-dismiss="modal">Batal</button>
                <a href="<?= url('logout.php') ?>" class="btn btn-emerald btn-sm fw-semibold rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Ya, Keluar
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
