<?= $this->include('layout/header'); ?>

<div class="d-flex align-items-center vh-100"
     style="background: url('<?= base_url('assets/images/login bg.png'); ?>') no-repeat center center / cover;">

  <div class="card shadow-lg border-0 rounded-4 ms-auto" 
       style="width: 340px; margin-right: 100px;"> 
    <div class="card-body p-4">
      <h4 class="text-center fw-bold mb-4" style="color: #ff7a00;">Login</h4>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger text-center py-2">
          <?= session()->getFlashdata('error'); ?>
        </div>
      <?php endif; ?>

      <form method="post" action="<?= site_url('login'); ?>">
        <div class="mb-3">
          <label class="form-label fw-semibold">Username</label>
          <input type="text" name="username" class="form-control rounded-3" required>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Password</label>
          <input type="password" name="password" class="form-control rounded-3" required>
        </div>

        <button class="btn text-white w-100 fw-semibold rounded-3" 
                style="background:#ff7a00;">Login</button>
      </form>

      <div class="text-center mt-3 small text-muted">© 2025 EventNela</div>
    </div>
  </div>
</div>

