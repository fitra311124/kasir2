<?php
// public/riwayat.php

// Include file koneksi database
require_once '../config/database.php';

// --- LOGIKA PAGINASI ---

// 1. Konfigurasi Paginasi
 $results_per_page = 10; // Jumlah data yang ditampilkan per halaman

// 2. Cek halaman saat ini
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $current_page = (int)$_GET['page'];
} else {
    $current_page = 1; // Default ke halaman 1
}

// 3. Hitung offset (data mulai dari baris ke berapa)
 $offset = ($current_page - 1) * $results_per_page;

// --- AMBIL DATA DARI DATABASE ---

// Query untuk menghitung total jumlah transaksi
 $sql_total = "SELECT COUNT(*) FROM kasir_penjualan";
 $result_total = $conn->query($sql_total);
 $total_records = $result_total->fetch_row()[0];
 $total_pages = ceil($total_records / $results_per_page);

// Query utama untuk mengambil data transaksi dengan JOIN ke tabel pelanggan
// Menggunakan LIMIT dan OFFSET untuk paginasi
 $sql_transactions = "
   SELECT 
       p.PenjualanID, 
       p.TanggalPenjualan, 
       p.TotalHarga, 
       pel.NamaPelanggan 
   FROM 
       kasir_penjualan p
   JOIN 
       kasir_pelanggan pel ON p.PelangganID = pel.PelangganID
   ORDER BY 
       p.TanggalPenjualan DESC
   LIMIT 
       $offset, $results_per_page
";

 $result_transactions = $conn->query($sql_transactions);
 $transactions = [];
if ($result_transactions->num_rows > 0) {
    while($row = $result_transactions->fetch_assoc()) {
        $transactions[] = $row;
    }
}

// Tutup koneksi
 $conn->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - KasirApp</title>
    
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
        Halaman Riwayat
        ========================================================================== */
        .history-page {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .history-page h1 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #555;
            font-size: 24px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }

        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .history-table th, .history-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .history-table th {
            background-color: var(--light-color);
            font-weight: 700;
        }

        .history-table tr:hover {
            background-color: #f1f1f1;
        }

        .btn-detail {
            background-color: var(--primary-color);
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 0.3s;
        }

        .btn-detail:hover {
            background-color: #0056b3;
        }
        
        .page-info {
            text-align: center;
            margin-top: 15px;
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* ==========================================================================
        Komponen Umum: Paginasi
        ========================================================================== */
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

    <main class="container history-page">
        <h1>Riwayat Transaksi Penjualan</h1>
        
        <?php if (empty($transactions)): ?>
            <p>Belum ada transaksi.</p>
        <?php else: ?>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Tanggal & Waktu</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($transactions as $trans): ?>
                    <tr>
                        <td><?= $trans['PenjualanID'] ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($trans['TanggalPenjualan'])) ?></td>
                        <td><?= htmlspecialchars($trans['NamaPelanggan']) ?></td>
                        <td>Rp <?= number_format($trans['TotalHarga'], 0, ',', '.') ?></td>
                        <td>
                            <a href="receipt.php?id=<?= $trans['PenjualanID'] ?>" class="btn-detail">Detail</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Komponen Paginasi -->
            <div class="pagination">
                <!-- Tombol Previous -->
                <?php if ($current_page > 1): ?>
                    <a href="?page=<?= $current_page - 1 ?>">&laquo; Sebelumnya</a>
                <?php else: ?>
                    <span class="disabled">&laquo; Sebelumnya</span>
                <?php endif; ?>

                <!-- Nomor Halaman -->
                <?php for ($page = 1; $page <= $total_pages; $page++): ?>
                    <?php if ($page == $current_page): ?>
                        <span class="active"><?= $page ?></span>
                    <?php else: ?>
                        <a href="?page=<?= $page ?>"><?= $page ?></a>
                    <?php endif; ?>
                <?php endfor; ?>

                <!-- Tombol Next -->
                <?php if ($current_page < $total_pages): ?>
                    <a href="?page=<?= $current_page + 1 ?>">Selanjutnya &raquo;</a>
                <?php else: ?>
                    <span class="disabled">Selanjutnya &raquo;</span>
                <?php endif; ?>
            </div>
            
            <p class="page-info">Halaman <?= $current_page ?> dari <?= $total_pages ?></p>
        <?php endif; ?>
    </main>
</body>
</html>