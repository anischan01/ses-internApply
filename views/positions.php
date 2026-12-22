
<div class="container-fluid px-0">

    <!-- PAGE HEADER -->
    <div class="mb-4">
        <h1 class="h2 fw-bold text-white text-banner text-center">
            Halaman Pelajar &amp; Jawatan
        </h1>
        <p class="text-white">
            Kemas kini tajuk halaman dan tetapan bagi setiap jawatan.
        </p>
    </div>

    <!-- PAGE SETTINGS -->
    <div class="card border-0 shadow-sm p-4 mb-4 text-banner">

        <h2 class="h5 fw-bold mb-3">
            Mesej utama halaman pelajar
        </h2>

        <form method="post" action="<?= h(url('positions')) ?>">
            <?= csrf_field() ?>

            <input type="hidden" name="action" value="page_settings">
            <input type="hidden" name="return_page" value="positions">

            <div class="row g-3">

                <div class="col-md-5">
                    <label class="form-label">Tajuk utama</label>
                    <input
                        name="hero_title"
                        class="form-control"
                        required
                        maxlength="255"
                        value="<?= h($settings['hero_title']) ?>">
                </div>

                <div class="col-md-5">
                    <label class="form-label">Teks pengenalan</label>
                    <textarea
                        name="hero_subtitle"
                        class="form-control"
                        rows="1"
                        maxlength="2000"><?= h($settings['hero_subtitle']) ?></textarea>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        Simpan mesej
                    </button>
                </div>

            </div>
        </form>
    </div>


    <!-- EXISTING POSITION CARDS -->
    <div class="mb-4">

        <div class="mb-3">
            <h2 class="h4 fw-bold mb-1 text-white text-banner text-center">
                Kad jawatan
            </h2>

            <p class="text-white">
                Ubah tajuk, jabatan, penerangan, kuota pengambilan,
                label dan status permohonan.
            </p>
        </div>

        <div class="row g-3">

            <?php if (empty($positions)): ?>

                <div class="col-12">
                    <div class="card border-0 shadow-sm p-4 text-center">

                        <i class="bi bi-briefcase fs-1 text-secondary"></i>

                        <h5 class="mt-2 mb-1">
                            Belum ada jawatan
                        </h5>

                        <p class="text-secondary mb-0">
                            Jawatan yang ditambah akan dipaparkan di sini.
                        </p>

                    </div>
                </div>

            <?php else: ?>

                <?php foreach ($positions as $position): ?>

                    <?php
                        $displayStatus = (string)($position['display_status'] ?? 'available');

                        $statusLabels = [
                            'available' => 'Dibuka',
                            'hot_demand' => 'Permintaan Tinggi',
                            'not_available' => 'Tidak Tersedia'
                        ];

                        $statusClasses = [
                            'available' => 'bg-success',
                            'hot_demand' => 'bg-warning text-dark',
                            'not_available' => 'bg-danger'
                        ];

                        $applicationCount = (int)($position['application_count'] ?? 0);
                    ?>

                    <div class="col-md-6 col-xl-4">

                        <div class="card border-0 shadow-sm p-4 h-100 text-banner">

                            <!-- CARD HEADER -->
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">

                                <span class="badge bg-secondary">
                                    ID: <?= (int)$position['id'] ?>
                                </span>

                                <span class="badge <?= h($statusClasses[$displayStatus] ?? 'bg-secondary') ?>">
                                    <?= h($statusLabels[$displayStatus] ?? 'Tidak diketahui') ?>
                                </span>

                            </div>


                            <!-- UPDATE POSITION FORM -->
                            <form method="post" action="<?= h(url('positions')) ?>">

                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="action"
                                    value="position_update">

                                <input
                                    type="hidden"
                                    name="position_id"
                                    value="<?= (int)$position['id'] ?>">

                                <input
                                    type="hidden"
                                    name="return_page"
                                    value="positions">


                                <!-- POSITION TITLE -->
                                <div class="mb-3">

                                    <label class="form-label fw-semibold">
                                        Nama jawatan
                                    </label>

                                    <input
                                        type="text"
                                        name="title"
                                        class="form-control"
                                        required
                                        maxlength="255"
                                        value="<?= h($position['title']) ?>">

                                </div>


                                <!-- DEPARTMENT -->
                                <div class="mb-3">

                                    <label class="form-label fw-semibold">
                                        Jabatan
                                    </label>

                                    <input
                                        type="text"
                                        name="department"
                                        class="form-control"
                                        required
                                        maxlength="255"
                                        value="<?= h($position['department']) ?>">

                                </div>


                                <!-- DESCRIPTION -->
                                <div class="mb-3">

                                    <label class="form-label fw-semibold">
                                        Penerangan
                                    </label>

                                    <textarea
                                        name="description"
                                        class="form-control"
                                        rows="3"><?= h($position['description'] ?? '') ?></textarea>

                                </div>


                                <!-- QUOTA AND LABEL -->
                                <div class="row g-2 mb-3">

                                    <div class="col-5">

                                        <label class="form-label fw-semibold">
                                            Kuota
                                        </label>

                                        <input
                                            type="number"
                                            name="quota"
                                            class="form-control"
                                            min="0"
                                            max="10000"
                                            value="<?= (int)$position['quota'] ?>"
                                            required>

                                    </div>

                                    <div class="col-7">

                                        <label class="form-label fw-semibold">
                                            Label
                                        </label>

                                        <select
                                            name="display_status"
                                            class="form-select">

                                            <option
                                                value="available"
                                                <?= $displayStatus === 'available' ? 'selected' : '' ?>>
                                                Dibuka
                                            </option>

                                            <option
                                                value="hot_demand"
                                                <?= $displayStatus === 'hot_demand' ? 'selected' : '' ?>>
                                                Permintaan Tinggi
                                            </option>

                                            <option
                                                value="not_available"
                                                <?= $displayStatus === 'not_available' ? 'selected' : '' ?>>
                                                Tidak Tersedia
                                            </option>

                                        </select>

                                    </div>

                                </div>


                                <!-- ACTIVE STATUS -->
                                <div class="form-check mb-3">

                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="is_active"
                                        value="1"
                                        id="active_<?= (int)$position['id'] ?>"
                                        <?= (int)$position['is_active'] === 1 ? 'checked' : '' ?>>

                                    <label
                                        class="form-check-label"
                                        for="active_<?= (int)$position['id'] ?>">
                                        Position open
                                    </label>

                                </div>


                                <!-- APPLICATION COUNT -->
                                <div class="mb-3">

                                    <small class="text-secondary">
                                        <i class="bi bi-people me-1"></i>
                                        Jumlah permohonan:

                                        <strong>
                                            <?= $applicationCount ?>
                                        </strong>
                                    </small>

                                </div>


                                <!-- UPDATE BUTTON -->
                                <button
                                    type="submit"
                                    class="btn btn-primary w-100">

                                    <i class="bi bi-pencil-square me-1"></i>
                                    Update Jawatan

                                </button>

                            </form>


                            <!-- DELETE POSITION FORM -->
                            <form
                                method="post"
                                action="<?= h(url('positions')) ?>"
                                class="mt-2"
                                onsubmit="return confirm('Adakah anda pasti mahu memadam jawatan ini?')">

                                <?= csrf_field() ?>

                                <input
                                    type="hidden"
                                    name="action"
                                    value="position_delete">

                                <input
                                    type="hidden"
                                    name="position_id"
                                    value="<?= (int)$position['id'] ?>">

                                <input
                                    type="hidden"
                                    name="return_page"
                                    value="positions">

                                <button
                                    type="submit"
                                    class="btn btn-outline-danger w-100"
                                    <?= $applicationCount > 0 ? 'disabled' : '' ?>>

                                    <i class="bi bi-trash me-1"></i>
                                    Delete Jawatan

                                </button>

                                <?php if ($applicationCount > 0): ?>

                                    <small class="text-secondary d-block mt-2">
                                        Jawatan mempunyai rekod permohonan
                                        dan tidak boleh dipadam.
                                    </small>

                                <?php endif; ?>

                            </form>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>


    <!-- ADD NEW POSITION -->
    <div class="card border-0 shadow-sm p-4 text-banner">

        <h2 class="h5 fw-bold mb-3">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah jawatan
        </h2>

        <form method="post" action="<?= h(url('positions')) ?>">

            <?= csrf_field() ?>

            <input type="hidden" name="action" value="position_create">
            <input type="hidden" name="return_page" value="positions">

            <div class="row g-3">

                <div class="col-md-4">

                    <label class="form-label">
                        Nama jawatan
                    </label>

                    <input
                        name="title"
                        class="form-control"
                        required
                        maxlength="255">

                </div>


                <div class="col-md-4">

                    <label class="form-label">
                        Jabatan
                    </label>

                    <input
                        name="department"
                        class="form-control"
                        required
                        maxlength="255">

                </div>


                <div class="col-md-2">

                    <label class="form-label">
                        Kuota
                    </label>

                    <input
                        name="quota"
                        class="form-control"
                        type="number"
                        min="0"
                        max="10000"
                        value="1"
                        required>

                </div>


                <div class="col-md-2">

                    <label class="form-label">
                        Label
                    </label>

                    <select name="display_status" class="form-select">

                        <option value="available">
                            Dibuka
                        </option>

                        <option value="hot_demand">
                            Permintaan Tinggi
                        </option>

                        <option value="not_available">
                            Tidak Tersedia
                        </option>

                    </select>

                </div>


                <div class="col-12">

                    <label class="form-label">
                        Penerangan
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
                        rows="2"></textarea>

                </div>


                <div class="col-12">

                    <div class="form-check">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="is_active"
                            value="1"
                            id="new_position_active"
                            checked>

                        <label
                            class="form-check-label"
                            for="new_position_active">
                            Position open
                        </label>

                    </div>

                </div>


                <div class="col-12">

                    <button type="submit" class="btn btn-primary">

                        <i class="bi bi-plus-lg me-1"></i>
                        Tambah jawatan

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>
