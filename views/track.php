<?php if (!$tracked): ?>
    <div class="container" style="max-width:560px">
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-4 p-lg-5 text-center">
                <div class="display-5 text-primary"><i class="bi bi-search"></i></div>
                <h1 class="h3 fw-bold mt-2">Status Permohonan</h1>
                <p class="text-secondary">Sila gunakan pelayar yang sama seperti semasa menghantar permohonan. Maklumat pemohon telah dikenal pasti secara automatik selepas permohonan dihantar.</p>
                <a class="btn btn-primary" href="<?= h(url('student_status')) ?>">Status Permohonan</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="container-fluid px-0">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h2 fw-bold mb-1">Dashboard Pelajar</h1>
                <p class="text-secondary mb-0">Selamat kembali, <?= h($tracked['student_name']) ?>. Semak perkembangan permohonan latihan industri anda di sini.</p>
            </div>
            <div class="d-flex flex-wrap gap-2"><a href="<?= h(url('home')) ?>" class="btn btn-outline-secondary">Back</a><a href="<?= h(url('student_profile')) ?>" class="btn btn-outline-primary"><i class="bi bi-person-circle me-1"></i>Profil Saya</a></div>
        </div>
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm p-3 h-100"><small class="text-secondary">Jawatan Dipohon</small>
                    <div class="fw-bold"><?= h($tracked['position_title']) ?></div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm p-3 h-100"><small class="text-secondary">Jabatan</small>
                    <div class="fw-bold"><?= h($tracked['department']) ?></div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm p-3 h-100"><small class="text-secondary">Status Permohonan</small>
                    <div><span class="badge text-bg-primary"><?= h($tracked['status']) ?></span></div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm p-3 h-100"><small class="text-secondary">Dihantar</small>
                    <div class="fw-bold"><?= h(date('d M Y', strtotime($tracked['submitted_at']))) ?></div>
                </div>
            </div>
        </div>
       
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h2 class="h5 fw-bold mb-3">Dokumen yang dihantar</h2><?php if (!$files): ?><p class="text-secondary">Tiada fail dimuat naik buat masa ini.</p><?php else: foreach ($files as $file): ?><div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                                <div>
                                    <div class="fw-semibold"><?= h($file['original_name']) ?></div><small class="text-secondary"><?= h($file['document_name']) ?> · <?= h(date('d M Y H:i', strtotime($file['uploaded_at']))) ?></small>
                                </div>
                                <form method="post" onsubmit="return confirm('Delete this uploaded file?')"><?= csrf_field() ?><input type="hidden" name="action" value="track_delete_file"><input type="hidden" name="file_id" value="<?= (int)$file['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                            </div><?php endforeach;
                                                                                                                                                                endif; ?>
                    <hr>
                    <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="track_upload">
                        <div class="row g-3">
                            <div class="col-md-5"><label class="form-label">Jenis dokumen</label><select class="form-select" name="document_id" required><?php foreach ($documents as $doc): ?><option value="<?= (int)$doc['id'] ?>"><?= h($doc['name']) ?> (<?= h($doc['status']) ?>)</option><?php endforeach; ?></select></div>
                            <div class="col-md-7"><label class="form-label">Pilih fail</label><input class="form-control" type="file" name="files[]" multiple required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"></div>
                            <div class="col-12">
                                <div class="form-text">Format PDF, Word, JPG atau PNG. Saiz maksimum 10 MB bagi setiap fail.</div><button class="btn btn-primary mt-2">okumen</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm p-4">
                    <h2 class="h5 fw-bold">Maklumat permohonan</h2>
                    <dl class="row mb-0">
                        <dt class="col-5">Position</dt>
                        <dd class="col-7"><?= h($tracked['position_title']) ?></dd>
                        <dt class="col-5">Jabatan</dt>
                        <dd class="col-7"><?= h($tracked['department']) ?></dd>
                        <dt class="col-5">Tarikh mula</dt>
                        <dd class="col-7"><?= h($tracked['target_start_date'] ?: '—') ?></dd>
                        <dt class="col-5">Jurusan</dt>
                        <dd class="col-7"><?= h($tracked['student_course'] ?: '—') ?></dd>
                        <dt class="col-5">Institusi</dt>
                        <dd class="col-7"><?= h($tracked['student_institution'] ?: '—') ?></dd>
                        <dt class="col-5">Tarikh tamat</dt>
                        <dd class="col-7"><?= h($tracked['target_end_date'] ?: '—') ?></dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>