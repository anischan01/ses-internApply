
<?php
require_once __DIR__ . '/../mail_config.php';
?>

<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4"><a href="<?= h(url('applications')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <div>
            <h1 class="h2 fw-bold mb-1">Butiran Permohonan</h1>
            <p class="text-secondary mb-0">Maklumat permohonan pelajar</p>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Maklumat Pelajar</h2>
                <div class="row g-3">
                    <div class="col-md-4"><small class="text-secondary d-block">Name</small><strong><?= h($application['student_name']) ?></strong></div>
                    <div class="col-md-4"><small class="text-secondary d-block">Email</small><strong><?= h($application['student_email']) ?></strong></div>
                    <div class="col-md-4"><small class="text-secondary d-block">Phone</small><strong><?= h($application['student_phone'] ?: '—') ?></strong></div>
                    <div class="col-md-4"><small class="text-secondary d-block">Jurusan</small><strong><?= h($application['student_course'] ?: '—') ?></strong></div>
                    <div class="col-md-4"><small class="text-secondary d-block">Institusi</small><strong><?= h($application['student_institution'] ?: '—') ?></strong></div>
                    <div class="col-md-4"><small class="text-secondary d-block">Tarikh lapor diri</small><strong><?= h($application['target_start_date'] ? date('d F Y', strtotime($application['target_start_date'])) : '—') ?></strong></div>
                    <div class="col-md-4"><small class="text-secondary d-block">Position</small><strong><?= h($application['position_title']) ?></strong></div>
                    <div class="col-md-4"><small class="text-secondary d-block">Jabatan</small><strong><?= h($application['department']) ?></strong></div>
                    <div class="col-md-4"><small class="text-secondary d-block">Status permohonan</small><span class="badge text-bg-primary"><?= h($application['status']) ?></span></div>
                </div><?php if ($application['student_phone']): ?><a class="btn btn-success btn-sm mt-3" target="_blank" rel="noopener" href="https://wa.me/<?= h(preg_replace('/\D+/', '', $application['student_phone'])) ?>"><i class="bi bi-whatsapp me-1"></i>Hubungi melalui WhatsApp</a><?php endif; ?>
            </div>
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Dokumen Dihantar</h2><?php if (!$files): ?><p class="text-secondary mb-0">Tiada fail dimuat naik.</p><?php else: ?><ul class="list-group mb-3"><?php foreach ($files as $file): ?><li class="list-group-item d-flex justify-content-between align-items-center"><span><?= h($file['original_name']) ?><small class="text-secondary d-block"><?= h($file['document_name']) ?> · <?= h(date('d M Y H:i', strtotime($file['uploaded_at']))) ?></small></span><a class="btn btn-sm btn-outline-primary" href="<?= h(url('download', ['id' => $id, 'file' => (int)$file['id']])) ?>">Download</a></li><?php endforeach; ?></ul><?php endif; ?><form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
                                   
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm p-4 mb-4">
                <h2 class="h5 fw-bold">Kemas Kini Status</h2>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="admin_status"><input type="hidden" name="application_id" value="<?= (int)$id ?>"><input type="hidden" name="return_page" value="application"><label class="form-label" for="status">Status Permohonan</label><select id="status" name="status" class="form-select mb-3" required><?php if (!in_array($application['status'], $knownStatuses, true)): ?><option value="" selected disabled>Pilih keputusan</option><?php endif; ?><?php foreach ($knownStatuses as $item): ?><option <?= $application['status'] === $item ? 'selected' : '' ?>><?= h($item) ?></option><?php endforeach; ?></select><button class="btn btn-primary w-100">Simpan Status</button></form>
            </div>
            <?php if (in_array($application['status'], ['Accepted', 'Rejected'], true)): ?>
                <div class="card border-0 shadow-sm p-4">
                    <h2 class="h5 fw-bold"><?= $application['status'] === 'Accepted' ? 'Hantar Surat Tawaran' : 'Hantar E-mel Keputusan' ?></h2>
                    <p class="text-secondary">
                        <?= $application['status'] === 'Accepted'
                            ? 'E-mel dan surat tawaran yang telah disimpan dalam tetapan templat akan dihantar secara automatik.'
                            : 'Kandungan e-mel penolakan yang telah disimpan dalam tetapan templat akan dihantar secara automatik.' ?>
                    </p>
                    <a class="btn btn-outline-secondary mb-3" href="<?= h(url('email_templates')) ?>">Urus Templat E-mel</a>
                    <form method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="admin_email">
                        <input type="hidden" name="application_id" value="<?= (int)$id ?>">
                        <input type="hidden" name="return_page" value="application">
                        <button class="btn btn-primary w-100" onclick="return confirm('Hantar e-mel keputusan kepada <?= h($application['student_email']) ?>?')">Hantar E-mel Sekarang</button>
                    </form>
                    <?php foreach ($emails as $email): ?>
                        <p class="small mt-3 mb-0">
                            <span class="badge <?= $email['sent_ok'] ? 'text-bg-success' : 'text-bg-danger' ?>"><?= $email['sent_ok'] ? 'Berjaya' : 'Gagal' ?></span>
                            <?= h(date('d M Y H:i', strtotime($email['created_at']))) ?>
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

?>