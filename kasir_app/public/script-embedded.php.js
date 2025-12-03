// script-embedded.php.js

// --- VARIABEL GLOBAL & ELEMEN DOM ---
let cart = []; // Variabel ini akan menyimpan item di keranjang. Pastikan logika 'Tambah' produk Anda memperbarui variabel ini.

const customerSelect = document.getElementById('customer-select');
const customerIdInput = document.getElementById('customer-id-input');
const cartItemsContainer = document.getElementById('cart-items');
const cartTotalSpan = document.getElementById('cart-total');
const checkoutForm = document.querySelector('form'); // Form yang mengelilingi tombol bayar
const checkoutBtn = document.getElementById('checkout-btn');

// Elemen untuk notifikasi
const notificationModal = document.getElementById('notification-modal');
const notificationMessage = document.getElementById('notification-message');
const closeBtn = document.querySelector('.close-btn');

// --- LOGIKA KERANJANG (Contoh Dasar) ---
// Anda mungkin sudah memiliki logika ini. Pastikan variabel `cart` terupdate.
function addToCart(button) {
    const productId = button.dataset.id;
    const productName = button.dataset.name;
    const productPrice = parseFloat(button.dataset.price);
    const productStock = parseInt(button.dataset.stock);

    if (productStock === 0) return;

    const existingItem = cart.find(item => item.id == productId);

    if (existingItem) {
        if (existingItem.quantity < productStock) {
            existingItem.quantity++;
        } else {
            showNotification(`Stok untuk ${productName} tidak mencukupi.`, 'error');
            return;
        }
    } else {
        cart.push({ id: productId, name: productName, price: productPrice, quantity: 1 });
    }
    
    updateCartUI();
}

function updateCartUI() {
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p class="empty-cart-message">Keranjang kosong.</p>';
        checkoutBtn.disabled = true;
    } else {
        let cartHTML = '';
        let total = 0;

        cart.forEach(item => {
            const subtotal = item.price * item.quantity;
            total += subtotal;
            cartHTML += `
                <div class="cart-item" data-id="${item.id}">
                    <span>${item.name}</span>
                    <div class="cart-item-controls">
                        <button onclick="changeQuantity('${item.id}', -1)">-</button>
                        <span>${item.quantity}</span>
                        <button onclick="changeQuantity('${item.id}', 1)">+</button>
                    </div>
                    <span>Rp ${subtotal.toLocaleString('id-ID')}</span>
                </div>
            `;
        });

        cartItemsContainer.innerHTML = cartHTML;
        cartTotalSpan.textContent = `Rp ${total.toLocaleString('id-ID')}`;
        checkoutBtn.disabled = false;
    }
}

function changeQuantity(productId, delta) {
    const item = cart.find(item => item.id == productId);
    if (item) {
        item.quantity += delta;
        if (item.quantity <= 0) {
            cart = cart.filter(i => i.id != productId);
        }
        updateCartUI();
    }
}

// Event Listener untuk tombol "Tambah" pada setiap produk
document.addEventListener('DOMContentLoaded', () => {
    const productButtons = document.querySelectorAll('.product-card button:not([disabled])');
    productButtons.forEach(button => {
        button.addEventListener('click', () => addToCart(button));
    });
    updateCartUI(); // Inisialisasi tampilan keranjang
});

// --- LOGIKA PEMBAYARAN (INTI DARI PERMINTAAN ANDA) ---

checkoutForm.addEventListener('submit', function(event) {
    // 1. CEGAH FORM DIKIRIM SECARA BIASA
    event.preventDefault();

    // 2. VALIDASI DATA
    const customerId = customerSelect.value;
    if (!customerId) {
        showNotification('Silakan pilih pelanggan terlebih dahulu.', 'error');
        return;
    }
    if (cart.length === 0) {
        showNotification('Keranjang belanja masih kosong.', 'error');
        return;
    }

    // 3. SIAPKAN DATA YANG AKAN DIKIRIM
    const finalTotalText = cartTotalSpan.textContent;
    // Ubah "Rp 1.234.567" menjadi angka 1234567
    const finalTotal = parseFloat(finalTotalText.replace(/[^\d]/g, ''));

    const paymentData = {
        customerId: parseInt(customerId),
        cartItems: cart, // Asumsi struktur cart: [{id, name, price, quantity}]
        finalTotal: finalTotal
    };

    // 4. TAMPILKAN INDIKATOR PROSES
    checkoutBtn.disabled = true;
    checkoutBtn.textContent = 'Memproses...';

    // 5. KIRIM DATA KE process_payment.php MENGGUNAKAN FETCH
    fetch('process_payment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(paymentData)
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Jaringan bermasalah. Silakan coba lagi.');
        }
        return response.json();
    })
    .then(result => {
        // 6. TANGANI RESPONS DARI SERVER
        if (result.success) {
            // JIKA SUKSES, TAMPILKAN NOTIFIKASI DAN REDIRECT
            showNotification(result.message, 'success');
            // Arahkan ke halaman struk dengan ID penjualan
            setTimeout(() => {
                window.location.href = `receipt.php?id=${result.penjualanId}`;
            }, 1500); // Tunggu 1.5 detik agar notifikasi terbaca
        } else {
            // JIKA GAGAL, TAMPILKAN PESAN ERROR
            showNotification(result.message, 'error');
        }
    })
    .catch(error => {
        // TANGANI ERROR JARINGAN ATAU LAINNYA
        console.error('Fetch Error:', error);
        showNotification(error.message, 'error');
    })
    .finally(() => {
        // 7. KEMBALIKAN TOMBOL KE KEADAAN SEMULA
        checkoutBtn.disabled = false;
        checkoutBtn.textContent = 'Bayar';
    });
});

// --- FUNGSI NOTIFIKASI ---
function showNotification(message, type = 'info') {
    notificationMessage.textContent = message;
    notificationModal.style.display = 'block';
    notificationModal.className = `modal ${type}`; // Tambahkan class untuk styling berbeda (success/error)
}

closeBtn.onclick = function() {
    notificationModal.style.display = 'none';
}

window.onclick = function(event) {
    if (event.target == notificationModal) {
        notificationModal.style.display = 'none';
    }
}

// Update customer ID saat pelanggan dipilih
customerSelect.addEventListener('change', () => {
    customerIdInput.value = customerSelect.value;
});