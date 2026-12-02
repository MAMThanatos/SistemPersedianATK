document.addEventListener('DOMContentLoaded', function () {
    // Tombol isi cepat akun demo pada halaman Login
    document.querySelectorAll('.demo-fill-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const usernameInput = document.getElementById('username');
            const passwordInput = document.getElementById('password');
            if (usernameInput && passwordInput) {
                usernameInput.value = btn.dataset.username || '';
                passwordInput.value = btn.dataset.password || '';
                usernameInput.focus();
            }
        });
    });

    // Tombol lihat / sembunyikan password pada halaman Login
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const passwordInput = document.getElementById('password');
    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';
            const icon = togglePasswordBtn.querySelector('i');
            if (icon) {
                icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    }

    // Toggle sidebar pada layar kecil (mobile/tablet)
    const sidebar = document.getElementById('appSidebar');
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    const closeBtn = document.getElementById('sidebarCloseBtn');

    if (sidebar && toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
        });
    }

    if (sidebar && closeBtn) {
        closeBtn.addEventListener('click', function () {
            sidebar.classList.remove('show');
        });
    }

    // Isi modal Edit Barang
    document.querySelectorAll('.edit-item-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editItemId').value = btn.dataset.id || '';
            document.getElementById('editItemCode').value = btn.dataset.code || '';
            document.getElementById('editItemName').value = btn.dataset.name || '';
            document.getElementById('editItemCategoryId').value = btn.dataset.categoryId || '';
            document.getElementById('editItemUnitId').value = btn.dataset.unitId || '';
            document.getElementById('editItemStock').value = btn.dataset.stock || '0';
            document.getElementById('editItemMinStock').value = btn.dataset.minStock || '0';
            document.getElementById('editItemLocation').value = btn.dataset.location || '';
            document.getElementById('editItemDescription').value = btn.dataset.description || '';
        });
    });

    // Isi modal Edit Kategori
    document.querySelectorAll('.edit-category-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editCategoryId').value = btn.dataset.id || '';
            document.getElementById('editCategoryName').value = btn.dataset.name || '';
            document.getElementById('editCategoryDescription').value = btn.dataset.description || '';
        });
    });

    // Isi modal Edit Satuan
    document.querySelectorAll('.edit-unit-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editUnitId').value = btn.dataset.id || '';
            document.getElementById('editUnitName').value = btn.dataset.name || '';
            document.getElementById('editUnitSymbol').value = btn.dataset.symbol || '';
        });
    });

    // Isi modal Konfirmasi Hapus (umum untuk semua modul)
    document.querySelectorAll('.delete-confirm-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const form = document.getElementById('deleteConfirmForm');
            const idInput = document.getElementById('deleteConfirmId');
            const labelEl = document.getElementById('deleteConfirmLabel');
            if (form) form.action = btn.dataset.action || '';
            if (idInput) idInput.value = btn.dataset.id || '';
            if (labelEl) labelEl.textContent = btn.dataset.label || '';
        });
    });
});
