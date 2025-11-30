<?= $this->include('layout/header'); ?>

<div class="container py-4">

    <h3 class="fw-bold mb-3">Kelola Organisasi</h3>

    <a href="<?= site_url('admin/organisasi/tambah'); ?>" class="btn btn-primary mb-3">
        Tambah Akun Organisasi
    </a>

    <?php if (session()->getFlashdata('msg')) : ?>
        <div class="alert alert-success"><?= session()->getFlashdata('msg'); ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Organisasi</th>
                <th>Username</th>
                <th>Aksi</th>
            </tr>
        </thead>
<tbody>
    <?php $no = 1; foreach ($organisasi as $row) : ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['username']; ?></td>
        <td><?= $row['role']; ?></td>
        <td>
            <a href="<?= site_url('admin/organisasi/edit/'.$row['id']); ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="<?= site_url('admin/organisasi/hapus/'.$row['id']); ?>" class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus organisasi?');">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</tbody>

    </table>

</div>

