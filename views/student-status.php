<div class="container-fluid px-0">
    <div class="d-flex align-items-center gap-3 mb-4"><a href="<?= h(url('student_dashboard')) ?>" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
        <div>
            <h1 class="h2 fw-bold mb-1">Status Permohonan</h1>
            <p class="text-secondary mb-0">Maklumat terkini permohonan latihan industri anda.</p>
        </div>
    </div>
    <div class="card border-0 shadow-sm p-4 mb-4">
        <div class="row g-3">
            <div class="col-md-3"><small class="text-secondary d-block">Position</small><strong><?= h($tracked['position_title'] ?: 'Position unavailable') ?></strong></div>
            <div class="col-md-3"><small class="text-secondary d-block">Jabatan</small><strong><?= h($tracked['department'] ?: '—') ?></strong></div>
            <div class="col-md-3"><small class="text-secondary d-block">Tarikh permohonan</small><strong><?= h(date('d M Y', strtotime($tracked['submitted_at']))) ?></strong></div>
            <div class="col-md-3"><small class="text-secondary d-block">Tempoh latihan industri</small><strong><?= h($tracked['target_start_date'] ?: '—') ?> - <?= h($tracked['target_end_date'] ?: '—') ?></strong></div>
            <div class="col-md-4"><small class="text-secondary d-block">Jurusan</small><strong><?= h($tracked['student_course'] ?: '—') ?></strong></div>
            <div class="col-md-4"><small class="text-secondary d-block">Institusi</small><strong><?= h($tracked['student_institution'] ?: '—') ?></strong></div>
        </div>
        <div class="mt-3">Status keseluruhan: <span class="badge text-bg-primary"><?= h($tracked['status']) ?></span></div>
    </div>
    
</div>