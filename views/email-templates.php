<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1 text-white text-banner">Templat E-mel</h1>
        </div>
        <a class="btn btn-outline-secondary text-white" href="<?= h(url('applications')) ?>">Kembali ke Permohonan</a>
    </div>

    <div class="alert alert-info">
        Tag : <code>{student_name}</code>, <code>{student_phone}</code>, <code>{report_date}</code>,
        <code>{student_course}</code>, <code>{student_institution}</code>, <code>{student_email}</code>,
        <code>{position_title}</code> dan <code>{department}</code>.
        Tarikh lapor diri menggunakan tarikh mula yang dipilih oleh pelajar semasa memohon.
    </div>

    <form method="post" enctype="multipart/form-data" class="card border-0 shadow-sm p-4 text-banner" action="<?= h(url('email-templates')) ?>">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_email_templates">

        <h2 class="h5 fw-bold mb-3">Templat penerimaan SESOC Legacy</h2>
        <div class="mb-3">
            <label class="form-label" for="accepted_subject">Subjek e-mel</label>
            <input class="form-control" id="accepted_subject" name="accepted_subject" maxlength="255" required value="<?= h($emailTemplates['accepted_subject']) ?>">
        </div>
        <div class="mb-4">
            <label class="form-label" for="accepted_body">Kandungan e-mel penerimaan</label>
            <textarea class="form-control" id="accepted_body" name="accepted_body" rows="25" maxlength="20000" required><?= h($emailTemplates['accepted_body']) ?></textarea>
            <div class="form-text">Kandungan awal telah diisi mengikut format rasmi SESOC Legacy. Admin boleh mengubahnya pada bila-bila masa.</div>
        </div>

        <hr>
        <h2 class="h5 fw-bold mb-3">Templat penolakan</h2>
        <div class="mb-3">
            <label class="form-label" for="rejected_subject">Subjek e-mel</label>
            <input class="form-control" id="rejected_subject" name="rejected_subject" maxlength="255" required value="<?= h($emailTemplates['rejected_subject']) ?>">
        </div>
        <div class="mb-4">
            <label class="form-label" for="rejected_body">Kandungan e-mel penolakan</label>
            <textarea class="form-control" id="rejected_body" name="rejected_body" rows="8" maxlength="10000" required><?= h($emailTemplates['rejected_body']) ?></textarea>
        </div>

        <hr>
        <h2 class="h5 fw-bold mb-2">Lampiran rasmi penerimaan</h2>
        <p class="text-secondary">Muat naik setiap PDF sekali sahaja. Ketiga-tiganya akan dilampirkan secara automatik pada e-mel penerimaan. Jika sesuatu borang belum tersedia, admin boleh muat naik kemudian.</p>
        <?php foreach ([
            'offer_letter' => ['Surat Tawaran Latihan Industri dari SESOC Legacy', 'offer_letter_name'],
            'acceptance_form' => ['Borang Jawapan Pengesahan Penerimaan Menjalani Latihan Industri di SESOC Legacy', 'acceptance_form_name'],
            'institution_feedback' => ['Borang Maklum Balas dari Institusi', 'institution_feedback_name'],
        ] as $field => [$label, $nameKey]): ?>
            <div class="border rounded-3 p-3 mb-3">
                <label class="form-label fw-semibold" for="<?= h($field) ?>"><?= h($label) ?></label>
                <?php if (!empty($emailTemplates[$nameKey])): ?>
                    <div class="alert alert-success d-flex justify-content-between align-items-center flex-wrap gap-2 py-2">
                        <span><i class="bi bi-file-earmark-pdf me-2"></i><?= h($emailTemplates[$nameKey]) ?></span>
                        <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="remove_<?= h($field) ?>" value="1"> Buang fail ini</label>
                    </div>
                <?php else: ?>
                    <p class="small text-warning mb-2">Belum dimuat naik.</p>
                <?php endif; ?>
                <input class="form-control" id="<?= h($field) ?>" type="file" name="<?= h($field) ?>" accept=".pdf,application/pdf">
                <div class="form-text">PDF sahaja, maksimum 10 MB. Pilih fail baharu untuk menggantikan fail sedia ada.</div>
            </div>
        <?php endforeach; ?>

        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit"><i class="bi bi-save me-1"></i>Simpan Semua Tetapan</button>
            <a class="btn btn-outline-secondary" href="<?= h(url('applications')) ?>">Batal</a>
        </div>
    </form>
</div>
