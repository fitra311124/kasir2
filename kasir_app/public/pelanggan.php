<?php
// public/pelanggan.php

// Include file koneksi database
require_once '../config/database.php';

// --- LOGIKA UNTUK MENAMBAH PELANGGAN BARU ---
 $message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_customer'])) {
    // Ambil dan bersihkan data dari form
    $nama = htmlspecialchars(trim($_POST['nama']));
    $alamat = htmlspecialchars(trim($_POST['alamat']));
    $telepon = htmlspecialchars(trim($_POST['telepon']));

    // Validasi sederhana
    if (!empty($nama) && !empty($telepon)) {
        // Gunakan prepared statement untuk mencegah SQL Injection
        $stmt = $conn->prepare("INSERT INTO kasir_pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nama, $alamat, $telepon);

        if ($stmt->execute()) {
            header("Location: pelanggan.php?status=success");
            exit();
        } else {
            $message = "Gagal menambahkan pelanggan: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $message = "Nama dan Nomor Telepon wajib diisi.";
    }
}

// --- LOGIKA UNTUK MENGHAPUS PELANGGAN ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_customer'])) {
    $customer_id = (int)$_POST['customer_id'];
    if ($customer_id > 0) {
        $stmt = $conn->prepare("DELETE FROM kasir_pelanggan WHERE PelangganID = ?");
        $stmt->bind_param("i", $customer_id);
        if ($stmt->execute()) {
            header("Location: pelanggan.php?status=deleted");
            exit();
        } else {
            $message = "Gagal menghapus pelanggan.";
        }
        $stmt->close();
    }
}

// --- LOGIKA PAGINASI ---
 $results_per_page = 10;
 $current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
 $offset = ($current_page - 1) * $results_per_page;

 $sql_total = "SELECT COUNT(*) FROM kasir_pelanggan";
 $result_total = $conn->query($sql_total);
 $total_records = $result_total->fetch_row()[0];
 $total_pages = ceil($total_records / $results_per_page);

 $sql_customers = "SELECT PelangganID, NamaPelanggan, Alamat, NomorTelepon FROM kasir_pelanggan ORDER BY NamaPelanggan ASC LIMIT $offset, $results_per_page";
 $result_customers = $conn->query($sql_customers);
 $customers = [];
if ($result_customers->num_rows > 0) {
    while($row = $result_customers->fetch_assoc()) {
        $customers[] = $row;
    }
}
 $conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pelanggan - KasirApp</title>
    
    <!-- CSS EMBEDDED (TEMA BARU) -->
    <style>
        /* ==========================================================================
        Variabel Warna & Font (Untuk Kemudahan Pengaturan Tema)
        ========================================================================== */
        :root {
            --primary-color: #007bff;
            --success-color: #28a745;
            --danger-color: #dc3545;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --border-color: #dee2e6;
            --shadow: 0 4px 8px rgba(0,0,0,0.1);
            --font-family: 'Roboto', sans-serif;
        }

        /* ==========================================================================
        Gaya Dasar & Reset
        ========================================================================== */
        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-family);
            margin: 0;
            background-color: var(--light-color);
            color: var(--dark-color);
        }

        /* ==========================================================================
        Header & Navigasi
        ========================================================================== */
        header {
            background-color: white;
            box-shadow: var(--shadow);
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        header nav {
            display: flex;
            align-items: center;
        }

        header nav a {
            text-decoration: none;
            color: var(--dark-color);
            padding: 1rem 1.5rem;
            display: block;
            font-weight: 500;
            transition: background-color 0.3s, color 0.3s;
        }

        header nav a:hover, header nav a.active {
            background-color: var(--primary-color);
            color: white;
        }

        /* ==========================================================================
        Layout Utama
        ========================================================================== */
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }

        /* ==========================================================================
        Notifikasi
        ========================================================================== */
        .notification {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            color: white;
            font-weight: 500;
        }
        .notification.success {
            background-color: var(--success-color);
        }
        .notification.error {
            background-color: var(--danger-color);
        }

        /* ==========================================================================
        Halaman Manajemen Pelanggan
        ========================================================================== */

        /* Form Tambah Pelanggan */
        .add-customer-form {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
        }

        .add-customer-form h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #555;
            font-size: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .form-grid-customer {
            display: grid;
            grid-template-columns: 2fr 2fr 1.5fr auto;
            gap: 15px;
            align-items: end;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-family: var(--font-family);
        }
        
        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }

        /* Tabel Pelanggan */
        .customer-table-section {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .customer-table-section h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #555;
            font-size: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .customer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .customer-table th, .customer-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .customer-table th {
            background-color: var(--light-color);
            font-weight: 700;
        }

        .customer-table tr:hover {
            background-color: #f1f1f1;
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        /* Gaya Tombol Tambahan */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        /* Tombol Aksi Edit/Hapus */
        .btn-edit {
            background-color: #ffc107; /* Warna Kuning */
            color: var(--dark-color);
        }
        .btn-edit:hover {
            background-color: #e0a800;
        }

        .btn-delete {
            background-color: var(--danger-color);
            color: white;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }

        .delete-form {
            margin: 0;
        }
        
        /* --- Gaya Paginasi (Ditambahkan dari file lama agar tetap berfungsi) --- */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 2rem;
            gap: 5px;
        }

        .pagination a, .pagination span {
            padding: 8px 16px;
            text-decoration: none;
            border: 1px solid var(--border-color);
            color: var(--primary-color);
            border-radius: 4px;
            transition: all 0.2s;
        }

        .pagination a:hover {
            background-color: #e2e6ea;
            border-color: #adb5bd;
        }

        .pagination .active {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            font-weight: bold;
        }

        .pagination .disabled {
            color: #6c757d;
            background-color: #e9ecef;
            border-color: var(--border-color);
            cursor: not-allowed;
        }
    </style>
    <!-- END CSS EMBEDDED -->

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <header>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Kasir</a>
        <a href="manajemen_stok.php">Manajemen Stok</a>
        <a href="pelanggan.php">Pelanggan</a>
        <a href="riwayat.php">Riwayat</a>
        <!-- Tambahkan link logout -->
        <a href="logout.php" style="margin-left: auto; color: var(--danger-color);">Logout</a>
    </nav>
</header>

    <!-- Nama class diubah dari stok-container menjadi container -->
    <main class="container">
        <!-- Notifikasi Sederhana -->
        <?php if (isset($_GET['status'])): ?>
            <?php if ($_GET['status'] == 'success'): ?>
                <p class="notification success">Pelanggan berhasil ditambahkan!</p>
            <?php elseif ($_GET['status'] == 'deleted'): ?>
                <p class="notification success">Pelanggan berhasil dihapus!</p>
            <?php endif; ?>
        <?php endif; ?>
        <?php if (!empty($message)): ?>
            <p class="notification error"><?= $message ?></p>
        <?php endif; ?>

        <!-- Form Tambah Pelanggan Baru -->
        <div class="add-customer-form">
            <h2>Tambah Pelanggan Baru</h2>
            <!-- Struktur form disesuaikan untuk menggunakan form-grid-customer -->
            <form action="pelanggan.php" method="POST">
                <div class="form-grid-customer">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" id="nama" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label for="telepon">Nomor Telepon</label>
                        <input type="tel" id="telepon" name="telepon" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <input type="text" id="alamat" name="alamat">
                    </div>
                    <button type="submit" name="add_customer" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>

        <!-- Daftar Pelanggan -->
        <div class="customer-table-section">
            <h2>Daftar Pelanggan</h2>
            <?php if (empty($customers)): ?>
                <p>Belum ada data pelanggan.</p>
            <?php else: ?>
                <!-- Nama class diubah dari stock-table menjadi customer-table -->
                <table class="customer-table">
                    <thead>
                        <tr>
                            <th>Nama Pelanggan</th>
                            <th>Alamat</th>
                            <th>Nomor Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                        <tr>
                            <td><?= htmlspecialchars($customer['NamaPelanggan']) ?></td>
                            <td><?= htmlspecialchars($customer['Alamat']) ?></td>
                            <td><?= htmlspecialchars($customer['NomorTelepon']) ?></td>
                            <!-- Nama class diubah dari action-buttons menjadi actions -->
                            <td class="actions">
                                <!-- Nama class diubah dari btn-success menjadi btn-edit -->
                                <a href="edit_pelanggan.php?id=<?= $customer['PelangganID'] ?>" class="btn btn-edit">Edit</a>
                                <!-- Nama class diubah dari btn-danger menjadi btn-delete -->
                                <form action="pelanggan.php" method="POST" class="delete-form" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');">
                                    <input type="hidden" name="customer_id" value="<?= $customer['PelangganID'] ?>">
                                    <button type="submit" name="delete_customer" class="btn btn-delete">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Paginasi -->
                <div class="pagination">
                    <?php if ($current_page > 1): ?>
                        <a href="?page=<?= $current_page - 1 ?>">&laquo; Sebelumnya</a>
                    <?php else: ?>
                        <span class="disabled">&laquo; Sebelumnya</span>
                    <?php endif; ?>

                    <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                        <?php if ($page == $current_page): ?>
                            <span class="active"><?= $page ?></span>
                        <?php else: ?>
                            <a href="?page=<?= $page ?>"><?= $page ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>

                    <?php if ($current_page < $total_pages): ?>
                        <a href="?page=<?= $current_page + 1 ?>">Selanjutnya &raquo;</a>
                    <?php else: ?>
                        <span class="disabled">Selanjutnya &raquo;</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>