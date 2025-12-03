// public/script-manajemen-stok.js
document.addEventListener('DOMContentLoaded', () => {
    const stockForm = document.getElementById('stock-update-form');
    
    // Event delegation untuk tombol + dan -
    stockForm.addEventListener('click', (e) => {
        if (e.target.classList.contains('stock-btn')) {
            const input = e.target.parentElement.querySelector('.stock-input');
            const currentValue = parseInt(input.value) || 0;
            
            if (e.target.classList.contains('increment')) {
                input.value = currentValue + 1;
            } else if (e.target.classList.contains('decrement')) {
                if (currentValue > 0) {
                    input.value = currentValue - 1;
                }
            }
            
            // Cek apakah nilai berubah dari nilai asli
            checkForChanges(input);
        }
    });

    // Event listener untuk perubahan langsung di input field
    stockForm.addEventListener('input', (e) => {
        if (e.target.classList.contains('stock-input')) {
            checkForChanges(e.target);
        }
    });

    /**
     * Fungsi untuk memeriksa perubahan nilai stok
     * dan mengaktifkan/menonaktifkan tombol simpan di baris yang sama.
     */
    function checkForChanges(input) {
        const originalValue = parseInt(input.dataset.original);
        const currentValue = parseInt(input.value) || 0;
        const saveButton = input.closest('tr').querySelector('.save-row-btn');

        if (currentValue !== originalValue) {
            saveButton.disabled = false;
        } else {
            saveButton.disabled = true;
        }
    }
});