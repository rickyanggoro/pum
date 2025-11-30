<?= $this->include('layout/header'); ?>

<div class="container py-4">

    <h3 class="fw-bold mb-3">Tambah Akun Organisasi</h3>

    <div class="card shadow-sm border-0 rounded-4 p-4">

        <form action="<?= site_url('admin/organisasi/simpan'); ?>" method="post">

            <div class="mb-3">
                <label class="fw-semibold">Nama Organisasi</label>
                <input type="text" name="nama" class="form-control rounded-3" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Username</label>
                <input type="text" name="username" class="form-control rounded-3" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Password</label>
                <input type="password" name="password" class="form-control rounded-3" required>
            </div>

            <input type="hidden" name="role" value="organisasi">

            <button class="btn btn-primary px-4">Simpan</button>
            <a href="<?= site_url('admin/organisasi'); ?>" class="btn btn-secondary px-4">Kembali</a>

        </form>

    </div>
</div>

<?= $this->include('layout/footer'); ?>
