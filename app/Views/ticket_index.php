<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tiket - SITIKA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">SITIKA Helpdesk</a>
        <div class="navbar-nav me-auto">
            <a class="nav-link" href="<?= base_url('/dashboard') ?>">Dashboard</a>
            <a class="nav-link active" href="<?= base_url('/tickets') ?>">Semua Tiket</a>
        </div>
    </div>
</nav>

<div class="container mb-5">
    
    <!-- Formulir Pencarian dan Filter -->
    <div class="card shadow-sm mb-4">
        <div class="card-body bg-white">
            <form action="<?= base_url('/tickets') ?>" method="GET" class="row g-2">
                <div class="col-md-3">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari Kode / Judul..." value="<?= $filters['keyword'] ?? '' ?>">
                </div>
                <div class="col-md-2">
                    <select name="category_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] == $cat['id']) ? 'selected' : '' ?>><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="urgency" class="form-select">
                        <option value="">Semua Urgensi</option>
                        <option value="RENDAH" <?= ($filters['urgency'] == 'RENDAH') ? 'selected' : '' ?>>RENDAH</option>
                        <option value="SEDANG" <?= ($filters['urgency'] == 'SEDANG') ? 'selected' : '' ?>>SEDANG</option>
                        <option value="TINGGI" <?= ($filters['urgency'] == 'TINGGI') ? 'selected' : '' ?>>TINGGI</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="OPEN" <?= ($filters['status'] == 'OPEN') ? 'selected' : '' ?>>OPEN</option>
                        <option value="IN_PROGRESS" <?= ($filters['status'] == 'IN_PROGRESS') ? 'selected' : '' ?>>IN PROGRESS</option>
                        <option value="RESOLVED" <?= ($filters['status'] == 'RESOLVED') ? 'selected' : '' ?>>RESOLVED</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">Cari / Filter</button>
                    <a href="<?= base_url('/tickets') ?>" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Tiket -->
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Tiket</h5>
            <?php if($role === 'PELAPOR'): ?>
                <a href="<?= base_url('/ticket/create') ?>" class="btn btn-success btn-sm">+ Buat Tiket</a>
            <?php endif; ?>
        </div>
        <div class="card-body p-0 table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Judul</th>
                        <th>Lokasi</th>
                        <th>Urgensi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($tickets)): ?>
                        <tr><td colspan="6" class="text-center py-4">Tidak ada tiket yang ditemukan berdasarkan filter tersebut.</td></tr>
                    <?php else: ?>
                        <?php foreach($tickets as $t): ?>
                            <tr>
                                <td><strong><?= $t['code']; ?></strong></td>
                                <td><?= $t['title']; ?></td>
                                <td><?= $t['location']; ?></td>
                                <td><?= $t['urgency']; ?></td>
                                <td>
                                    <span class="badge 
                                        <?= $t['status'] == 'OPEN' ? 'bg-secondary' : '' ?>
                                        <?= $t['status'] == 'IN_PROGRESS' ? 'bg-warning text-dark' : '' ?>
                                        <?= $t['status'] == 'RESOLVED' ? 'bg-success' : '' ?>">
                                        <?= $t['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('/ticket/detail/'.$t['id']) ?>" class="btn btn-outline-info btn-sm">Detail</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white d-flex justify-content-center">
            <!-- Menampilkan tombol Pagination (Halaman 1, 2, 3...) -->
            <?= $pager->links() ?>
        </div>
    </div>
</div>

</body>
</html>