<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Tiket Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/dashboard') ?>">Kembali ke Dashboard</a>
        <span class="navbar-text text-white">Buat Tiket</span>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm mx-auto" style="max-width: 600px;">
        <div class="card-header bg-primary text-white">Formulir Pengaduan IT</div>
        <div class="card-body">
            
            <form action="<?= base_url('/ticket/store') ?>" method="POST">
                
                <div class="mb-3">
                    <label class="form-label">Judul Masalah</label>
                    <input type="text" class="form-control" name="title" required placeholder="Contoh: Layar komputer mati">
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" name="category_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi Kejadian</label>
                    <input type="text" class="form-control" name="location" required placeholder="Contoh: Ruang HRD Lantai 2">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tingkat Urgensi</label>
                    <select class="form-select" name="urgency" required>
                        <option value="RENDAH">Rendah (Tidak mengganggu kerja)</option>
                        <option value="SEDANG">Sedang (Sebagian kerja terganggu)</option>
                        <option value="TINGGI">Tinggi (Sistem mati total)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Lengkap</label>
                    <textarea class="form-control" name="description" rows="4" required placeholder="Jelaskan detail masalahnya di sini..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100">Kirim Tiket</button>
            </form>

        </div>
    </div>
</div>

</body>
</html>