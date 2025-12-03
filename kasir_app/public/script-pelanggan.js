// public/script-pelanggan.js
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('edit-modal');
    const editForm = document.getElementById('edit-customer-form');
    const closeBtn = document.querySelector('.close-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const editButtons = document.querySelectorAll('.btn-edit');

    // --- Event Listeners untuk Modal ---
    
    // Buka modal saat tombol Edit diklik
    editButtons.forEach(button => {
        button.addEventListener('click', () => {
            // Ambil data dari atribut data-*
            const id = button.dataset.id;
            const nama = button.dataset.nama;
            const alamat = button.dataset.alamat;
            const telepon = button.dataset.telepon;

            // Isi form di modal dengan data tersebut
            document.getElementById('edit-id').value = id;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-alamat').value = alamat;
            document.getElementById('edit-telepon').value = telepon;

            // Tampilkan modal
            modal.style.display = 'block';
        });
    });

    // Tutup modal saat tombol 'x' atau 'Batal' diklik
    closeBtn.onclick = () => {
        modal.style.display = 'none';
    };
    cancelBtn.onclick = () => {
        modal.style.display = 'none';
    };

    // Tutup modal saat klik di luar area modal
    window.onclick = (event) => {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    };
});