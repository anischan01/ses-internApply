

<div class="container" style="max-width:1050px">
    <div class="mb-4">
        <h1 class="h2 fw-bold">Permohonan Latihan Industri</h1>
        <p class="text-secondary mb-0">Lengkapkan maklumat anda dan hantar permohonan.</p>
    </div>
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-4"><span class="badge rounded-pill text-bg-primary align-self-start mb-3"><?= h($position['department']) ?></span>
                <h2 class="h4 fw-bold"><?= h($position['title']) ?></h2>
                <p class="text-secondary"><?= nl2br(h($position['description'])) ?></p>
                <div class="quota-box"><span class="small text-secondary">Kuota pengambilan</span><strong><?= (int)$position['application_count'] ?> / <?= (int)$position['quota'] ?></strong></div>
            </div>
        </div>
        <div class="col-lg-7">
            <form class="card border-0 shadow-sm p-4" method="post" enctype="multipart/form-data" action="<?= h(url('apply', ['position' => (int)$position['id']])) ?>"><?= csrf_field() ?><input type="hidden" name="action" value="apply"><input type="hidden" name="return_page" value="home"><input type="hidden" name="internship_position_id" value="<?= (int)$position['id'] ?>">
                <div class="row g-3">
                    <div class="col-12"><label class="form-label">Nama penuh</label><input class="form-control" name="name" required maxlength="255"></div>
                    <div class="col-md-6"><label class="form-label">Email</label><input class="form-control" name="email" type="email" required maxlength="255"></div>
                    <div class="col-md-6"><label class="form-label">Nombor telefon (termasuk kod negara)</label><input class="form-control" name="phone" type="tel" required maxlength="30" placeholder="Contoh: +60123456789"></div>
                    <div class="col-md-6"><label class="form-label">Tarikh lapor diri / mula latihan industri</label><input class="form-control" name="target_start_date" type="date" required min="<?= h(date('Y-m-d')) ?>">
                        <div class="form-text">Tarikh ini akan digunakan dalam e-mel tawaran jika permohonan diterima.</div>
                    </div>
                    <div class="col-md-6"><label class="form-label">Tarikh tamat pilihan (pilihan)</label><input class="form-control" name="target_end_date" type="date"></div>
                    <div class="col-md-6"><label class="form-label">Jurusan</label><input class="form-control" name="course" required maxlength="255" placeholder="Contoh: Diploma Sains Komputer"></div>
                    <div class="col-md-6"><label class="form-label">Institusi</label><input class="form-control" name="institution" required maxlength="255" placeholder="Contoh: Universiti Teknologi MARA (UiTM)"></div>
                    <div class="col-12"><label class="form-label">Dokumen sokongan</label><input class="form-control" id="application-documents" name="documents[]" type="file" multiple accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <div class="form-text">Pilih sehingga 10 fail PDF, Word atau imej. Saiz maksimum 10 MB bagi setiap fail.</div>
                        <div id="selected-document-list" class="list-group mt-2" aria-live="polite"></div>
                    </div>
                    <div class="col-12"><button class="btn btn-primary">Hantar permohonan</button></div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    /* Retain earlier file selections when the applicant chooses additional files. */
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('application-documents');
        const list = document.getElementById('selected-document-list');
        if (!input || !list || typeof DataTransfer === 'undefined') return;
        let files = [];

        function refresh() {
            const transfer = new DataTransfer();
            files.forEach(file => transfer.items.add(file));
            input.files = transfer.files;
            list.innerHTML = '';
            files.forEach((file, index) => {
                const row = document.createElement('div');
                row.className = 'list-group-item d-flex justify-content-between align-items-center gap-2';
                const name = document.createElement('span');
                name.className = 'small text-break';
                name.textContent = file.name + ' (' + (file.size / 1048576).toFixed(2) + ' MB)';
                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'btn btn-sm btn-outline-danger';
                remove.textContent = 'Buang';
                remove.addEventListener('click', () => {
                    files.splice(index, 1);
                    refresh();
                });
                row.append(name, remove);
                list.appendChild(row);
            });
        }
        input.addEventListener('change', function() {
            Array.from(input.files).forEach(file => {
                if (files.length >= 10) return;
                if (file.size > 10 * 1024 * 1024) {
                    alert('Setiap fail mestilah tidak melebihi 10 MB.');
                    return;
                }
                if (!files.some(old => old.name === file.name && old.size === file.size && old.lastModified === file.lastModified)) files.push(file);
            });
            refresh();
        });
    });
</script>