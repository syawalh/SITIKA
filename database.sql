CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('PELAPOR', 'TEKNISI') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL
);

CREATE TABLE tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) UNIQUE NOT NULL,
    reporter_id INT NOT NULL,
    category_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    urgency ENUM('RENDAH', 'SEDANG', 'TINGGI') NOT NULL,
    status ENUM('OPEN', 'IN_PROGRESS', 'RESOLVED') NOT NULL DEFAULT 'OPEN',
    resolution_note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (reporter_id) REFERENCES users(id),
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE ticket_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_id INT NOT NULL,
    user_id INT NOT NULL,
    old_status ENUM('OPEN', 'IN_PROGRESS', 'RESOLVED') NULL,
    new_status ENUM('OPEN', 'IN_PROGRESS', 'RESOLVED') NOT NULL,
    note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ticket_id) REFERENCES tickets(id),
    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT INTO users (name, email, password, role) VALUES
('Pelapor Satu', 'pelapor1@demo.local', '$2y$10$wYv5z9x6b/H9m3v1Q3q.O.t1x1z5v5b9q9x1z5v5b9q9x1z5v5b9q', 'PELAPOR'),
('Pelapor Dua', 'pelapor2@demo.local', '$2y$10$wYv5z9x6b/H9m3v1Q3q.O.t1x1z5v5b9q9x1z5v5b9q9x1z5v5b9q', 'PELAPOR'),
('Teknisi TI', 'teknisi@demo.local', '$2y$10$wYv5z9x6b/H9m3v1Q3q.O.t1x1z5v5b9q9x1z5v5b9q9x1z5v5b9q', 'TEKNISI');

INSERT INTO categories (name) VALUES ('Jaringan'), ('Perangkat'), ('Aplikasi');

INSERT INTO tickets (code, reporter_id, category_id, urgency, status, title, location, description, resolution_note) VALUES
('TKT-DEMO-0001', 1, 1, 'TINGGI', 'OPEN', 'Internet gudang terputus', 'Gudang A', 'Koneksi mati total sejak pagi.', NULL),
('TKT-DEMO-0002', 1, 2, 'SEDANG', 'IN_PROGRESS', 'Printer keuangan macet', 'Ruang Keuangan', 'Kertas selalu tersangkut.', NULL),
('TKT-DEMO-0003', 2, 3, 'RENDAH', 'RESOLVED', 'Aplikasi absensi gagal', 'Kantor Utama', 'Tidak bisa login.', 'Sudah di-reset sistemnya.'),
('TKT-DEMO-0004', 2, 2, 'SEDANG', 'OPEN', 'Scanner barcode tidak terbaca', 'Gudang B', 'Lampu laser tidak menyala.', NULL),
('TKT-DEMO-0005', 2, 3, 'TINGGI', 'OPEN', 'ERP lambat', 'Kantor Operasional', 'Loading lebih dari 5 menit.', NULL),
('TKT-DEMO-0006', 1, 1, 'SEDANG', 'RESOLVED', 'Wi-Fi ruang rapat tidak stabil', 'Ruang Rapat', 'Sering terputus saat presentasi.', 'Router telah diganti.');