document.addEventListener('DOMContentLoaded', () => {
    // ... (semua variabel DOM dan state tetap sama) ...
    const productContainer = document.getElementById('product-container');
    const cartItemsContainer = document.getElementById('cart-items');
    const cartTotalElement = document.getElementById('cart-total');
    const checkoutBtn = document.getElementById('checkout-btn');
    const customerSelect = document.getElementById('customer-select');
    const notificationModal = document.getElementById('notification-modal');
    const notificationMessage = document.getElementById('notification-message');
    const closeBtn = document.querySelector('.close-btn');

    let cart = [];
    let products = [];
    let customers = [];

    // --- Fungsi Fetch Data dari Backend (URL DIUBAH) ---
    const fetchProducts = async () => {
        try {
            // URL diubah ke endpoint PHP
            const response = await fetch('../api/products.php'); 
            if (!response.ok) throw new Error('Gagal memuat produk.');
            products = await response.json();
            renderProducts();
        } catch (error) {
            showNotification(error.message);
        }
    };

    const fetchCustomers = async () => {
        try {
            // URL diubah ke endpoint PHP
            const response = await fetch('../api/customers.php');
            if (!response.ok) throw new Error('Gagal memuat pelanggan.');
            customers = await response.json();
            renderCustomers();
        } catch (error) {
            showNotification(error.message);
        }
    };

    // ... (semua fungsi render, handler interaksi, dan event listener tetap sama) ...
    const renderProducts = () => { /* ... */ };
    const renderCustomers = () => { /* ... */ };
    const renderCart = () => { /* ... */ };
    const updateCartTotal = () => { /* ... */ };
    const addToCart = (productId) => { /* ... */ };
    const updateCart = (productId, change) => { /* ... */ };
    const removeFromCart = (productId) => { /* ... */ };

    const handleCheckout = async () => {
        const customerId = customerSelect.value;
        if (!customerId) {
            showNotification('Silakan pilih pelanggan terlebih dahulu.');
            return;
        }

        checkoutBtn.disabled = true;
        checkoutBtn.textContent = 'Memproses...';

        const payload = { cart, customerId };

        try {
            // URL diubah ke endpoint PHP
            const response = await fetch('../api/checkout.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            const result = await response.json();

            if (response.ok) {
                showNotification(result.message);
                cart = [];
                renderCart();
                fetchProducts();
            } else {
                showNotification(`Error: ${result.message}`);
            }
        } catch (error) {
            showNotification('Terjadi kesalahan saat memproses pembayaran.');
        } finally {
            checkoutBtn.disabled = false;
            checkoutBtn.textContent = 'Bayar';
        }
    };
    
    const showNotification = (message) => { /* ... */ };
    
    // Event Listeners
    productContainer.addEventListener('click', (e) => { /* ... */ });
    cartItemsContainer.addEventListener('click', (e) => { /* ... */ });
    checkoutBtn.addEventListener('click', handleCheckout);
    closeBtn.onclick = () => notificationModal.style.display = 'none';
    window.onclick = (event) => { /* ... */ };

    // --- Inisialisasi ---
    fetchProducts();
    fetchCustomers();
});
// Tunggu hingga seluruh halaman HTML dimuat
document.addEventListener('DOMContentLoaded', function () {

    // --- FUNGSI UNTUK GENERATE DATA CONTOH ---
    
    // Fungsi untuk membuat data transaksi palsu
    function generateMockTransactions(count) {
        const transactions = [];
        const customers = ["Pelanggan Umum", "Budi Santoso", "Siti Nurhaliza", "Ahmad Fadli"];
        for (let i = 0; i < count; i++) {
            const hour = 10 + Math.floor(Math.random() * 10);
            const minute = Math.floor(Math.random() * 60);
            transactions.push({
                waktu: `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`,
                noFaktur: `TRX-00${Math.floor(Math.random() * 900) + 100}`,
                pelanggan: customers[Math.floor(Math.random() * customers.length)],
                total: Math.floor(Math.random() * 100000) + 10000 // Total antara 10k - 110k
            });
        }
        return transactions;
    }

    // --- ISI TABEL TRANSAKSI ---
    
    const transactionTableBody = document.getElementById('transaction-table-body');
    const mockTransactions = generateMockTransactions(10); // Generate 10 transaksi

    let totalIncome = 0;
    mockTransactions.forEach(trans => {
        const row = document.createElement('tr');
        
        row.innerHTML = `
            <td>${trans.waktu}</td>
            <td>${trans.noFaktur}</td>
            <td>${trans.pelanggan}</td>
            <td>Rp ${trans.total.toLocaleString('id-ID')}</td>
        `;
        
        transactionTableBody.appendChild(row);
        totalIncome += trans.total;
    });

    // --- UPDATE STATISTIK ---
    
    document.getElementById('today-income').textContent = `Rp ${totalIncome.toLocaleString('id-ID')}`;
    document.getElementById('transaction-count').textContent = mockTransactions.length;


    // --- BUAT GRAFIK PENJUALAN ---
    
    const ctx = document.getElementById('salesChart').getContext('2d');
    
    // Data untuk 7 hari terakhir
    const salesData = {
        labels: [], // Label akan diisi dengan nama hari
        datasets: [{
            label: 'Penjualan',
            data: [], // Data akan diisi dengan nilai penjualan acak
            borderColor: '#ff7f50',
            backgroundColor: 'rgba(255, 127, 80, 0.2)', // Warna oranye dengan transparansi
            borderWidth: 2,
            fill: true, // Mengisi area di bawah garis
            tension: 0.4 // Membuat garis sedikit melengkung
        }]
    };

    // Generate label hari dan data penjualan untuk 7 hari ke belakang
    for (let i = 6; i >= 0; i--) {
        const date = new Date();
        date.setDate(date.getDate() - i);
        salesData.labels.push(date.toLocaleDateString('id-ID', { weekday: 'short' }));
        salesData.datasets[0].data.push(Math.floor(Math.random() * 500000) + 200000); // Penjualan antara 200k - 700k
    }

    // Konfigurasi grafik
    const salesConfig = {
        type: 'line', // Tipe grafik garis
        data: salesData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // Sembunyikan legenda
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value, index, values) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    };

    // Membuat instance grafik baru
    new Chart(ctx, salesConfig);
});
