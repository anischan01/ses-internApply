<div class="container-fluid px-0">
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1 text-white text-banner text-center">Admin Dashboard</h1>
        <p class="text-white mb-0">Ringkasan permohonan latihan industri dan maklumat pelajar.</p>
    </div>

    <div class="row g-3 mb-4 ">
        <?php
        $cards = [
            ['Jumlah Permohonan', $stats['applications'], 'bi-files', 'text-info'],
            ['Jawatan Aktif', $stats['positions'], 'bi-briefcase', 'text-success'],
        ];
        ?>
        <?php foreach ($cards as [$label, $value, $icon, $color]): ?>
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm p-3 h-100 text-banner">
                    <small class="text-secondary"><?= h($label) ?></small>
                    <div class="d-flex justify-content-between align-items-center mt-2 ">
                        <h2 class="h3 fw-bold mb-0"><?= (int) $value ?></h2>
                        <i class="bi <?= h($icon) ?> fs-2 <?= h($color) ?>"></i>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="card border-0 shadow-sm p-4 text-banner ">
        <div class="d-flex justify-content-between align-items-center mb-3 ">
            <h2 class="h5 fw-bold mb-0 ">Permohonan Terkini</h2>
            <a href="<?= h(url('applications')) ?>" class="btn btn-sm btn-outline-primary">Lihat semua</a>
        </div>

        <div class="table-responsive">
            <table class="table align-middle ">
                <thead class="table-light ">
                    <tr>
                        <th >Student</th>
                        <th>Position</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent as $row): ?>
                        <tr>
                            <td>
                                <?= h($row['student_name']) ?>
                                <div class="small text-secondary "><?= h($row['student_email']) ?></div>
                            </td>
                            <td><?= h($row['position_title']) ?></td>
                            <td><?= h(date('d M Y', strtotime($row['submitted_at']))) ?></td>
                            <td><span class="badge text-bg-primary"><?= h($row['status']) ?></span></td>
                            <td>
                                <a href="<?= h(url('application', ['id' => $row['id']])) ?>" class="btn btn-sm btn-outline-primary">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (!$recent): ?>
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">Tiada permohonan diterima setakat ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
