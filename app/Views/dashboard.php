<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SITIKA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<style>
    .custom-offcanvas-bg {
        /* Gradasi dari abu-abu sangat gelap ke hitam pekat (sedikit transparan) */
        background: linear-gradient(135deg, rgba(33, 37, 41, 0.95) 0%, rgba(15, 15, 15, 0.98) 100%);
        /* Menambahkan efek blur samar di latar belakang */
        backdrop-filter: blur(8px); 
    }
</style>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">SITIKA Helpdesk</a>
        
        <button class="navbar-toggler rounded-1" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar" aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="offcanvas offcanvas-end custom-offcanvas-bg" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
            
            <div class="offcanvas-header border-bottom border-secondary">
                <h5 class="offcanvas-title text-white" id="offcanvasNavbarLabel">Menu SITIKA</h5>
                <!-- Tombol silang untuk menutup menu -->
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            
            <div class="offcanvas-body d-flex flex-column">
                
                <div class="d-grid gap-3 mt-3 mb-auto">
                    <a href="<?= base_url('/dashboard') ?>" class="btn btn-primary fw-bold py-2">
                        Dashboard
                    </a>
                    
                    <a href="<?= base_url('/tickets') ?>" class="btn btn-outline-light fw-bold py-2">
                        Semua Tiket
                    </a>
                </div>
                
                <div class="mt-4 pt-4 border-top border-secondary">
                    <span class="d-block text-white mb-3 text-center">
                        Halo, <strong><?= $name; ?></strong><br>
                        <small class="text-muted">(<?= $role; ?>)</small>
                    </span>
                    <a href="<?= base_url('/logout') ?>" class="btn btn-danger w-100 py-2">Logout</a>
                </div>
                
            </div>
            
        </div>
    </div>
</nav>

<div class="container">
    <div class="row mb-4 g-3">
        <div class="col-md-3">
            <div class="card text-bg-primary text-center">
                <div class="card-body">
                    <h5 class="card-title">Total Tiket</h5>
                    <h2><?= $total; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-secondary text-center">
                <div class="card-body">
                    <h5 class="card-title">OPEN</h5>
                    <h2><?= $open; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-warning text-center">
                <div class="card-body">
                    <h5 class="card-title">IN PROGRESS</h5>
                    <h2><?= $in_progress; ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-bg-success text-center">
                <div class="card-body">
                    <h5 class="card-title">RESOLVED</h5>
                    <h2><?= $resolved; ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">5 Tiket Terbaru</h5>
            <?php if($role === 'PELAPOR'): ?>
                <a href="<?= base_url('/ticket/create') ?>" class="btn btn-primary btn-sm">+ Buat Tiket</a>
            <?php endif; ?>
        </div>
        <div class="card-body p-0">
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
                    <?php if(empty($latest_tickets)): ?>
                        <tr><td colspan="5" class="text-center">Belum ada tiket.</td></tr>
                    <?php else: ?>
                        <?php foreach($latest_tickets as $t): ?>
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
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>