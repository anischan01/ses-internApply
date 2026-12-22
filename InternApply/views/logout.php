<div class="container" style="max-width:560px">
    <div class="card border-0 shadow-sm mt-5">
        <div class="card-body p-4">
            <h1 class="h3 fw-bold">Log out</h1>
            <p class="text-secondary">Adakah anda pasti mahu menamatkan sesi admin?</p>
            <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button class="btn btn-primary">Ya</button> <a class="btn btn-outline-secondary" href="<?= h(url('admin')) ?>">Batal</a></form>
        </div>
    </div>
</div>