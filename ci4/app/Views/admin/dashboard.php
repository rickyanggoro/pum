<?= $this->include('layout/header'); ?>

<div class="container py-4">

    <h3 class="fw-bold mb-4">Dashboard Admin</h3>

    <div class="row mb-4">

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 rounded-4 text-center py-3">
                <h6>Total Organisasi</h6>
                <h3 class="fw-bold">0</h3>
                <a href="<?= site_url('admin/organisasi'); ?>" 
                   class="btn btn-primary mt-2 px-4">
                   Kelola Organisasi
                </a>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm border-0 rounded-4 text-center py-3">
                <h6>Total Event</h6>
                <h3 class="fw-bold">0</h3>
                <a href="<?= site_url('#'); ?>" 
                   class="btn btn-primary mt-2 px-4">
                   Kelola Event
                </a>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm rounded-4 p-4">
        <h5 class="fw-bold mb-3">📌 Menu Admin</h5>

        <div class="d-flex flex-column gap-2">

            <a href="<?= site_url('admin/organisasi'); ?>" 
               class="btn btn-outline-primary w-50">
               📁 Tambah / Kelola Akun Organisasi
            </a>

            <a href="#" class="btn btn-outline-success w-50">
                ✔️ Validasi Event
            </a>

            <a href="#" class="btn btn-outline-warning w-50">
                📊 Laporan Event
            </a>

        </div>

    </div>

</div>
