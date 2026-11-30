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
});
