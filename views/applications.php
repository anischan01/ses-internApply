<div class="container-fluid px-0">
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1 text-white text-banner text-center">Permohonan</h1>
        <p class="text-white mb-0">Semak permohonan pelajar dan kemas kini status permohonan.</p>
    </div>

    <div class="card border-0 shadow-sm p-4 text-banner">
        <form method="get" action="<?= h(url('applications')) ?>" class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <label class="form-label mb-0 fw-semibold">Tapis mengikut status</label>
            <select name="status" class="form-select" style="max-width:220px">
                <option value="">Semua status</option>
                <?php foreach ($knownStatuses as $item): ?>
                    <option value="<?= h($item) ?>" <?= $status === $item ? 'selected' : '' ?>><?= h($item) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="search" name="q" value="<?= h($search) ?>" class="form-control" style="max-width:300px" placeholder="Cari nama pelajar atau jawatan">
            <button class="btn btn-outline-primary">Search</button>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Student</th>
                        <th>Position</th>
                        <th>Jabatan</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Contact</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($applications as $row): ?>
                        <?php
                        $statusClass = match ($row['status']) {
                            'Accepted' => 'text-bg-success',
                            'Rejected' => 'text-bg-danger',
                            default => 'text-bg-warning',
                        };
                        ?>
                        <tr>
                            <td>
                                <?= h($row['student_name']) ?>
                                <div class="small text-secondary"><?= h($row['student_email']) ?></div>
                            </td>
                            <td><?= h($row['position_title']) ?></td>
                            <td><?= h($row['department']) ?></td>
                            <td><?= h(date('d M Y', strtotime($row['submitted_at']))) ?></td>
                            <td><span class="badge <?= h($statusClass) ?>"><?= h($row['status']) ?></span></td>
                            <td>
                                <?php if ($row['student_phone']): ?>
                                    <a class="btn btn-sm btn-success" target="_blank" rel="noopener" href="https://wa.me/<?= h(preg_replace('/\D+/', '', $row['student_phone'])) ?>">WhatsApp</a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= h(url('application', ['id' => $row['id']])) ?>" class="btn btn-sm btn-outline-primary">Lihat butiran</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$applications): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-4">Tiada permohonan ditemui.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <small class="text-secondary">
                Showing <?= count($applications) ?> of <?= $totalApplications ?> applications ·
                Halaman <?= $currentHalaman ?> of <?= $pages ?>
            </small>
            <div class="d-flex gap-2">
                <?php if ($currentHalaman > 1): ?>
                    <a class="btn btn-sm btn-outline-secondary" href="<?= h(url('applications', array_filter([
                        'status' => $status,
                        'q' => $search,
                        'p' => $currentHalaman - 1,
                    ]))) ?>">Sebelumnya</a>
                <?php endif; ?>
                <?php if ($currentHalaman < $pages): ?>
                    <a class="btn btn-sm btn-outline-secondary" href="<?= h(url('applications', array_filter([
                        'status' => $status,
                        'q' => $search,
                        'p' => $currentHalaman + 1,
                    ]))) ?>">Seterusnya</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
