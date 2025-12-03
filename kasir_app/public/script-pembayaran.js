document.addEventListener('DOMContentLoaded', function() {
    // Ambil elemen-elemen yang diperlukan dari DOM
    const discountInput = document.getElementById('discount');
    const totalEl = document.getElementById('payment-total');
    const cashInput = document.getElementById('cash');
    const changeEl = document.getElementById('change');
    const processPaymentBtn = document.getElementById('process-payment-btn');
    const printReceiptBtn = document.getElementById('print-receipt-btn');
    const notificationModal = document.getElementById('notification-modal');
    const notificationMessage = document.getElementById('notification-message');
    const closeBtn = document.querySelector('.close-btn');

    // Fungsi untuk menampilkan notifikasi
    function showNotification(message, type = 'info') {
        notificationMessage.textContent = message;
        notificationModal.style.display = 'block';
    }

    // Fungsi untuk menutup notifikasi
    if (closeBtn) {
        closeBtn.onclick = function() {
            notificationModal.style.display = 'none';
        }
    }
    window.onclick = function(event) {
        if (event.target == notificationModal) {
            notificationModal.style.display = 'none';
        }
    }

    // Ambil nilai subtotal dari elemen yang sudah ada
    const subtotalText = document.getElementById('payment-subtotal').textContent;
    const subtotal = parseFloat(subtotalText.replace(/[^0-9.-]+/g, ""));

    // Fungsi untuk menghitung total berdasarkan diskon
    function calculateTotal() {
        const discount = parseFloat(discountInput.value) || 0;
        const total = subtotal - (subtotal * (discount / 100));
        totalEl.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        calculateChange(total);
        return total;
    }

    // Fungsi untuk menghitung kembalian
    function calculateChange(total) {
        const cash = parseFloat(cashInput.value) || 0;
        const change = cash - total;
        changeEl.textContent = `Rp ${change.toLocaleString('id-ID')}`;
        changeEl.style.color = change < 0 ? 'red' : 'black';
    }

    // Event listener untuk perubahan diskon dan uang tunai
    discountInput.addEventListener('input', calculateTotal);
    cashInput.addEventListener('input', () => calculateChange(parseFloat(totalEl.textContent.replace(/[^0-9.-]+/g, ""))));

    // Event listener untuk tombol "Bayar"
    processPaymentBtn.addEventListener('click', async function() {
        const finalTotal = parseFloat(totalEl.textContent.replace(/[^0-9.-]+/g, ""));
        const cash = parseFloat(cashInput.value) || 0;

        // Validasi sederhana
        if (cash < finalTotal) {
            showNotification('Jumlah tunai tidak cukup!', 'error');
            return;
        }

        // Nonaktifkan tombol untuk mencegah klik ganda
        processPaymentBtn.disabled = true;
        processPaymentBtn.textContent = 'Memproses...';

        const paymentData = {
            customerId: customerIdFromPHP,
            cartItems: cartDataFromPHP,
            finalTotal: finalTotal,
            cashAmount: cash,
            discountAmount: parseFloat(discountInput.value) || 0
        };

        try {
            // Kirim data ke server menggunakan fetch API
            const response = await fetch('process_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(paymentData),
            });

            const result = await response.json();

            if (result.success) {
                // Jika berhasil, tampilkan notifikasi dan siapkan cetak nota
                showNotification(result.message, 'success');
                populateReceipt(result.penjualanId);
                
                // Tampilkan tombol cetak, sembunyikan tombol bayar
                printReceiptBtn.style.display = 'inline-block';
                processPaymentBtn.style.display = 'none';

            } else {
                // Jika gagal, tampilkan pesan error
                throw new Error(result.message);
            }
        } catch (error) {
            showNotification(`Terjadi kesalahan: ${error.message}`, 'error');
            console.error('Payment Error:', error);
            // Aktifkan kembali tombol jika terjadi error
            processPaymentBtn.disabled = false;
            processPaymentBtn.textContent = 'Bayar';
        }
    });

    // Fungsi untuk mengisi data pada nota yang akan dicetak
    function populateReceipt(penjualanId) {
        const customerName = document.querySelector('.payment-details p strong').nextSibling.textContent.trim();
        const finalTotal = parseFloat(totalEl.textContent.replace(/[^0-9.-]+/g, ""));
        const cash = parseFloat(cashInput.value) || 0;
        const discount = parseFloat(discountInput.value) || 0;
        const discountAmount = subtotal * (discount / 100);
        const change = cash - finalTotal;

        document.getElementById('receipt-id').textContent = `INV-${String(penjualanId).padStart(6, '0')}`;
        document.getElementById('receipt-date').textContent = new Date().toLocaleString('id-ID');
        document.getElementById('receipt-customer').textContent = customerName;

        const receiptItemsEl = document.getElementById('receipt-items');
        receiptItemsEl.innerHTML = ''; // Kosongkan dulu
        cartDataFromPHP.forEach(item => {
            const itemTotal = item.price * item.quantity;
            receiptItemsEl.innerHTML += `
                <div class="receipt-item-row">
                    <span>${item.name} x ${item.quantity}</span>
                    <span>Rp ${itemTotal.toLocaleString('id-ID')}</span>
                </div>
            `;
        });

        document.getElementById('receipt-subtotal').textContent = `Rp ${subtotal.toLocaleString('id-ID')}`;
        document.getElementById('receipt-discount').textContent = `${discount}% (Rp ${discountAmount.toLocaleString('id-ID')})`;
        document.getElementById('receipt-total').textContent = `Rp ${finalTotal.toLocaleString('id-ID')}`;
        document.getElementById('receipt-cash').textContent = `Rp ${cash.toLocaleString('id-ID')}`;
        document.getElementById('receipt-change').textContent = `Rp ${change.toLocaleString('id-ID')}`;
    }

    // Event listener untuk tombol "Cetak Nota"
    printReceiptBtn.addEventListener('click', function() {
        window.print();
    });

    // Hitung total awal saat halaman dimuat
    calculateTotal();
});