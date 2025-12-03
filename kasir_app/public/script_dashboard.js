// public/script.js

document.addEventListener('DOMContentLoaded', function() {

    // --- Memperbarui Tabel Transaksi Terbaru ---
    const transactionTableBody = document.getElementById('transaction-table-body');
    // Data recentTransactions sudah di-inject oleh PHP
    if (recentTransactions.length > 0) {
        recentTransactions.forEach(trans => {
            const row = document.createElement('tr');
            
            // Format waktu menjadi H:i (contoh: 14:30)
            const time = new Date(trans.TanggalTransaksi).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            
            // Format total harga
            const total = 'Rp ' + parseInt(trans.TotalHarga).toLocaleString('id-ID');

            row.innerHTML = `
                <td>${time}</td>
                <td>${trans.NomorFaktur}</td>
                <td>${trans.NamaPelanggan}</td>
                <td>${total}</td>
            `;
            transactionTableBody.appendChild(row);
        });
    } else {
        transactionTableBody.innerHTML = '<tr><td colspan="4" style="text-align:center;">Belum ada transaksi hari ini.</td></tr>';
    }


    // --- Merender Grafik Penjualan ---
    const ctx = document.getElementById('salesChart').getContext('2d');
    // Data chartLabels dan chartData sudah di-inject oleh PHP
    new Chart(ctx, {
        type: 'line', // Bisa diganti dengan 'bar'
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Total Penjualan (Rp)',
                data: chartData,
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                borderColor: 'rgba(0, 123, 255, 1)',
                borderWidth: 2,
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        // Format angka di sumbu Y
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + parseInt(context.parsed.y).toLocaleString('id-ID');
                            }
                            return label;
                        }
                    }
                }
            }
        }
    });
});