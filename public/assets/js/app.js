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

    // Isi modal Edit Supplier
    document.querySelectorAll('.edit-supplier-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editSupplierId').value = btn.dataset.id || '';
            document.getElementById('editSupplierName').value = btn.dataset.name || '';
            document.getElementById('editSupplierContact').value = btn.dataset.contactPerson || '';
            document.getElementById('editSupplierPhone').value = btn.dataset.phone || '';
            document.getElementById('editSupplierEmail').value = btn.dataset.email || '';
            document.getElementById('editSupplierAddress').value = btn.dataset.address || '';
        });
    });

    // Tampilkan/sembunyikan pilihan Supplier sesuai Jenis Transaksi (Masuk vs Keluar)
    function toggleSupplierField(selectEl) {
        const groupId = selectEl.dataset.supplierGroup;
        const groupEl = groupId ? document.getElementById(groupId) : null;
        if (!groupEl) return;
        groupEl.style.display = selectEl.value === 'in' ? '' : 'none';
    }

    document.querySelectorAll('.tx-type-select').forEach(function (selectEl) {
        toggleSupplierField(selectEl);
        selectEl.addEventListener('change', function () {
            toggleSupplierField(selectEl);
        });
    });

    // Isi modal Edit Transaksi Pending
    document.querySelectorAll('.edit-tx-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const typeSelect = document.getElementById('editTxType');
            document.getElementById('editTxId').value = btn.dataset.id || '';
            typeSelect.value = btn.dataset.type || 'in';
            toggleSupplierField(typeSelect);
            document.getElementById('editTxItemId').value = btn.dataset.itemId || '';
            document.getElementById('editTxSupplierId').value = btn.dataset.supplierId && btn.dataset.supplierId !== '0' ? btn.dataset.supplierId : '';
            document.getElementById('editTxQuantity').value = btn.dataset.quantity || '1';
            document.getElementById('editTxDate').value = btn.dataset.date || '';
            document.getElementById('editTxNote').value = btn.dataset.note || '';
        });
    });

    // Isi modal Konfirmasi Approve / Reject Transaksi
    document.querySelectorAll('.tx-decision-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const isApprove = btn.dataset.decision === 'approve';
            document.getElementById('txDecisionForm').action = btn.dataset.action || '';
            document.getElementById('txDecisionId').value = btn.dataset.id || '';
            document.getElementById('txDecisionTitle').textContent = isApprove ? 'Setujui Transaksi?' : 'Tolak Transaksi?';
            document.getElementById('txDecisionDesc').textContent = isApprove
                ? 'Menyetujui transaksi ini akan langsung memperbarui jumlah stok barang di gudang:'
                : 'Transaksi akan ditandai sebagai REJECTED dan stok barang tidak akan berubah:';
            document.getElementById('txDecisionLabel').textContent = btn.dataset.label || '';

            const submitBtn = document.getElementById('txDecisionSubmitBtn');
            submitBtn.className = isApprove ? 'btn btn-success px-4' : 'btn btn-danger px-4';
            submitBtn.textContent = isApprove ? 'Ya, Approve' : 'Ya, Reject';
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

    // Isi modal Edit User
    document.querySelectorAll('.edit-user-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editUserId').value = btn.dataset.id || '';
            document.getElementById('editUserFullName').value = btn.dataset.fullName || '';
            document.getElementById('editUserUsername').value = btn.dataset.username || '';
            document.getElementById('editUserEmail').value = btn.dataset.email || '';
            document.getElementById('editUserRoleId').value = btn.dataset.roleId || '';
            document.getElementById('editUserActive').checked = btn.dataset.isActive === '1';
        });
    });

    // Isi modal Edit Role
    document.querySelectorAll('.edit-role-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('editRoleId').value = btn.dataset.id || '';
            document.getElementById('editRoleName').value = btn.dataset.name || '';
            document.getElementById('editRoleDescription').value = btn.dataset.description || '';
        });
    });

    // Centang / kosongkan semua izin pada satu kolom Role di Matriks RBAC
    document.querySelectorAll('.rbac-select-all').forEach(function (masterCheckbox) {
        masterCheckbox.addEventListener('change', function () {
            const roleId = masterCheckbox.dataset.roleId;
            document.querySelectorAll('.rbac-role-' + roleId).forEach(function (cb) {
                if (!cb.disabled) {
                    cb.checked = masterCheckbox.checked;
                }
            });
        });
    });
});
