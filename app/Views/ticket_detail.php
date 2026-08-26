<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Tiket - SITIKA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">Kembali ke Dashboard</a>
        <span class="navbar-text text-white">Detail Tiket: <?= $ticket['code'] ?></span>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm mx-auto" style="max-width: 800px;">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><?= $ticket['title'] ?></h5>
            <span class="badge 
                <?= $ticket['status'] == 'OPEN' ? 'bg-secondary' : '' ?>
                <?= $ticket['status'] == 'IN_PROGRESS' ? 'bg-warning text-dark' : '' ?>
                <?= $ticket['status'] == 'RESOLVED' ? 'bg-success' : '' ?>">
                <?= $ticket['status'] ?>
            </span>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <p class="text-muted mb-1"><small>Kategori</small></p>
                    <p class="fw-bold"><?= $category_name ?></p>
                </div>
                <div class="col-md-6">
                    <p class="text-muted mb-1"><small>Tingkat Urgensi</small></p>
                    <p class="fw-bold"><?= $ticket['urgency'] ?></p>
                </div>
            </div>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger mb-4">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success mb-4">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            <div class="row mb-3">
                <div class="col-md-12">
                    <p class="text-muted mb-1"><small>Lokasi</small></p>
                    <p class="fw-bold"><?= $ticket['location'] ?></p>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-md-12">
                    <p class="text-muted mb-1"><small>Deskripsi Masalah</small></p>
                    <div class="p-3 bg-light border rounded">
                        <?= nl2br($ticket['description']) ?>
                    </div>
                </div>
            </div>
            <?php if(!empty($ticket['resolution_note'])): ?>
                <div class="row mb-4">
                    <div class="col-md-12">
                        <p class="text-muted mb-1"><small>Catatan Penyelesaian</small></p>
                        <div class="p-3 bg-success text-white rounded shadow-sm">
                            <?= nl2br($ticket['resolution_note']) ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if($role === 'TEKNISI'): ?>
                <hr class="my-4">
                <div class="p-4 bg-light border rounded">
                    <h6 class="mb-3 text-primary">Tindakan Teknisi (Update Status)</h6>
                    <form id="formUpdateStatus" action="<?= base_url('/ticket/update-status') ?>" method="POST">
                        <input type="hidden" name="ticket_id" value="<?= $ticket['id'] ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Ubah Status</label>
                            <select class="form-select" name="status" required>
                                <option value="OPEN" <?= $ticket['status'] == 'OPEN' ? 'selected' : '' ?>>OPEN</option>
                                <option value="IN_PROGRESS" <?= $ticket['status'] == 'IN_PROGRESS' ? 'selected' : '' ?>>IN PROGRESS</option>
                                <option value="RESOLVED" <?= $ticket['status'] == 'RESOLVED' ? 'selected' : '' ?>>RESOLVED</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Catatan Tindakan (Opsional jika belum selesai)</label>
                            <textarea class="form-control" name="resolution_note" rows="3" placeholder="Tambahkan catatan perbaikan di sini..."><?= $ticket['resolution_note'] ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100">Simpan Perubahan</button>
                    <div id="ajaxMessage" class="mt-3"></div>
                    </form>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const formUpdate = document.getElementById('formUpdateStatus');
    const ajaxMessage = document.getElementById('ajaxMessage');
    const btnSubmit = formUpdate ? formUpdate.querySelector('button[type="submit"]') : null;

    if (formUpdate) {
        formUpdate.addEventListener('submit', function(e) {
            e.preventDefault();
            
            btnSubmit.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...';
            btnSubmit.disabled = true;
            ajaxMessage.innerHTML = '';

            const formData = new FormData(formUpdate);

            fetch(formUpdate.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                btnSubmit.innerHTML = 'Simpan Perubahan';
                btnSubmit.disabled = false;

                if (data.success) {
                    ajaxMessage.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    ajaxMessage.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                }
            })
            .catch(error => {
                btnSubmit.innerHTML = 'Simpan Perubahan';
                btnSubmit.disabled = false;
                ajaxMessage.innerHTML = `<div class="alert alert-danger">Terjadi kesalahan jaringan atau server.</div>`;
            });
        });
    }
});
</script>
</body>
</html>