<div class="container" style="max-width:720px">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="<?= h(url('student_dashboard')) ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
        <div>
            <h1 class="h2 fw-bold mb-1">Profil Saya</h1>
            <p class="text-secondary mb-0">Pastikan maklumat anda sentiasa dikemas kini.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="display-6 text-primary"><i class="bi bi-person-circle"></i></div>
            <div>
                <h2 class="h5 fw-bold mb-1"><?= h($student['student_name']) ?></h2>
                <div class="text-secondary"><?= h($student['student_email']) ?></div>
            </div>
        </div>

        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="profile_update">
            <input type="hidden" name="return_page" value="student_profile">

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama penuh</label>
                <input class="form-control" name="name" maxlength="255" value="<?= h($student['student_name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat e-mel</label>
                <input class="form-control" type="email" name="email" maxlength="255" value="<?= h($student['student_email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nombor telefon</label>
                <input class="form-control" name="phone" maxlength="30" value="<?= h($student['student_phone']) ?>">
            </div>
            <button class="btn btn-primary">Simpan profil</button>
        </form>
    </div>
</div>
