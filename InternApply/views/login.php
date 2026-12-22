<div class="container" style="max-width:500px">
  <div class="card border-0 shadow-sm mt-4"><div class="card-body p-4 p-lg-5">
    <div class="text-center mb-4"><div class="display-5 text-primary"><i class="bi bi-person-circle"></i></div><h2 class="fw-bold mt-2">Selamat kembali</h2><p class="text-secondary">Admin</p></div>
    <form action="<?= h(url('login')) ?>" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="login">
      <div class="mb-3"><label for="email" class="form-label">Alamat e-mel</label><input type="email" class="form-control" id="email" name="email" required autofocus autocomplete="email"></div>
      <div class="mb-3"><label for="password" class="form-label">Kata laluan</label><input type="password" class="form-control" id="password" name="password" required autocomplete="current-password"></div>
      <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Log Masuk</button>
    </form>
  </div></div>
</div>
