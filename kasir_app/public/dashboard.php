<?php
// public/dashboard.php

// Include file koneksi database
require_once '../config/database.php';

// --- LOGIKA UNTUK MENGAMBIL DATA DASHBOARD ---

// 1. Pendapatan Hari Ini
 $stmt_income = $conn->prepare("SELECT COALESCE(SUM(TotalHarga), 0) as total FROM kasir_transaksi WHERE DATE(TanggalTransaksi) = CURDATE()");
 $stmt_income->execute();
 $result_income = $stmt_income->get_result();
 $today_income = $result_income->fetch_assoc()['total'];
 $stmt_income->close();

// 2. Jumlah Transaksi Hari Ini
 $stmt_count = $conn->prepare("SELECT COUNT(*) as count FROM kasir_transaksi WHERE DATE(TanggalTransaksi) = CURDATE()");
 $stmt_count->execute();
 $result_count = $stmt_count->get_result();
 $transaction_count = $result_count->fetch_assoc()['count'];
 $stmt_count->close();

// 3. Data Penjualan 7 Hari Terakhir untuk Grafik
 $chart_labels = [];
 $chart_data = [];
 $stmt_chart = $conn->prepare("SELECT DATE(TanggalTransaksi) as sale_date, SUM(TotalHarga) as total_sales FROM kasir_transaksi WHERE TanggalTransaksi >= CURDATE() - INTERVAL 7 DAY GROUP BY sale_date ORDER BY sale_date ASC");
 $stmt_chart->execute();
 $result_chart = $stmt_chart->get_result();
while ($row = $result_chart->fetch_assoc()) {
    // Format tanggal menjadi 'd/m' (contoh: 25/05)
    $chart_labels[] = date('d/m', strtotime($row['sale_date']));
    $chart_data[] = $row['total_sales'];
}
 $stmt_chart->close();

// 4. 5 Transaksi Terbaru Hari Ini
 $recent_transactions = [];
 $stmt_recent = $conn->prepare("
   SELECT t.NomorFaktur, p.NamaPelanggan, t.TotalHarga, t.TanggalTransaksi 
   FROM kasir_transaksi t
   JOIN kasir_pelanggan p ON t.PelangganID = p.PelangganID
   WHERE DATE(t.TanggalTransaksi) = CURDATE()
   ORDER BY t.TanggalTransaksi DESC 
   LIMIT 5
");
 $stmt_recent->execute();
 $result_recent = $stmt_recent->get_result();
while ($row = $result_recent->fetch_assoc()) {
    $recent_transactions[] = $row;
}
 $stmt_recent->close();

 $conn->close();

// Format data untuk ditampilkan
 $today_income_formatted = 'Rp ' . number_format($today_income, 0, ',', '.');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Aplikasi Kasir</title>
    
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
        Halaman Dashboard
        ========================================================================== */
        .dashboard-container {
            display: flex;
            gap: 20px;
            padding: 20px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Gaya untuk Setiap Section/Card */
        .stats-section, .chart-section, .transactions-section {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        }

        /* Kolom Kiri: Statistik */
        .stats-section {
            flex: 1; /* Mengambil ruang yang sama */
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .stat-card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 5px solid var(--primary-color);
        }

        .stat-label {
            font-size: 0.9em;
            color: #777;
            margin: 0 0 10px 0;
        }

        .stat-value {
            font-size: 2em;
            font-weight: 700;
            margin: 0;
            color: #333;
        }

        /* Kolom Tengah: Grafik */
        .chart-section {
            flex: 2; /* Mengambil ruang 2x lebih besar */
        }

        .chart-section h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.2em;
            color: #555;
        }

        #salesChart {
            max-height: 300px;
        }

        /* Kolom Kanan: Tabel Transaksi */
        .transactions-section {
            flex: 2;
        }

        .transactions-section h2 {
            margin-top: 0;
            margin-bottom: 20px;
            font-size: 1.2em;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            text-align: left;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
            color: #777;
            font-weight: 600;
        }

        tbody td {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.9em;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .no-data {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        /* Responsif untuk Layar Kecil */
        @media (max-width: 992px) {
            .dashboard-container {
                flex-direction: column;
            }
            .stats-section {
                flex-direction: row;
            }
            .stat-card {
                flex: 1;
            }
        }

        @media (max-width: 600px) {
            .stats-section {
                flex-direction: column;
            }
            header {
                flex-direction: column;
                gap: 15px;
            }
            header nav {
                width: 100%;
                display: flex;
                justify-content: space-around;
            }
            header nav a {
                padding: 1rem;
            }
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

    <main class="dashboard-container">
        
        <!-- Kolom Kiri: Statistik Hari Ini -->
        <section class="stats-section">
            <div class="stat-card">
                <p class="stat-label">Pendapatan Hari Ini</p>
                <p class="stat-value" id="today-income"><?= $today_income_formatted ?></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Jumlah Transaksi</p>
                <p class="stat-value" id="transaction-count"><?= $transaction_count ?></p>
            </div>
        </section>

        <!-- Kolom Tengah: Grafik Penjualan -->
        <section class="chart-section">
            <h2>Penjualan 7 Hari Terakhir</h2>
            <canvas id="salesChart"></canvas>
        </section>

        <!-- Kolom Kanan: Tabel Transaksi Terbaru -->
        <section class="transactions-section">
            <h2>Transaksi Terbaru Hari Ini</h2>
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>No. Faktur</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody id="transaction-table-body">
                    <!-- Data akan diisi oleh JavaScript -->
                </tbody>
            </table>
        </section>

    </main>

    <!-- Data dari PHP di-passing ke JavaScript -->
    <script>
        const chartLabels = <?= json_encode($chart_labels); ?>;
        const chartData = <?= json_encode($chart_data); ?>;
        const recentTransactions = <?= json_encode($recent_transactions); ?>;
    </script>

    <!-- Panggil file JavaScript -->
    <script src="script_dashboard.js"></script>
</body>

</html>