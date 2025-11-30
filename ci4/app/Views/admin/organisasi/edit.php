<?= $this->include('layout/header'); ?>

<div class="container py-4">

    <h3 class="fw-bold mb-3">Edit Akun Organisasi</h3>

    <div class="card shadow-sm border-0 rounded-4 p-4">

        <form action="<?= site_url('admin/organisasi/update/'.$row['id']); ?>" method="post">

            <div class="mb-3">
                <label class="fw-semibold">Username</label>
                <input type="text" name="username" class="form-control rounded-3"
                    value="<?= $row['username']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="fw-semibold">Password Baru (opsional)</label>
                <input type="password" name="password" class="form-control rounded-3">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti password</small>
            </div>

            <button class="btn btn-primary px-4">Update</button>
            <a href="<?= site_url('admin/organisasi'); ?>" class="btn btn-secondary px-4">Kembali</a>

        </form>

    </div>
</div>

<?= $this->include('layout/footer'); ?>
