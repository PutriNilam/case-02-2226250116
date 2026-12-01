(function () {
    // Server mengisi window.MYTIKET_AUTH. Jika sudah login, tidak ada yang dilakukan.
    if (window.MYTIKET_AUTH) return;

    const modal = document.getElementById('loginAlert');
    if (!modal) return;

    const loginBtn = document.getElementById('loginAlertLogin');
    const registerBtn = document.getElementById('loginAlertRegister');
    const loginBase = loginBtn.getAttribute('href');
    const registerBase = registerBtn.getAttribute('href');
    let lastFocus = null;

    // Link pesan tiket: /film/{slug}/pesan
    const isOrderLink = (a) => /\/film\/[^/]+\/pesan\/?$/.test(a.pathname);

    function open(targetPath) {
        const next = encodeURIComponent(targetPath);
        loginBtn.href = loginBase + '?next=' + next;
        registerBtn.href = registerBase + '?next=' + next;
        lastFocus = document.activeElement;
        modal.hidden = false;
        loginBtn.focus();
    }

    function close() {
        modal.hidden = true;
        if (lastFocus) lastFocus.focus();
    }

    // Delegasi klik: mencakup tombol hero, kartu film, dan hasil pencarian.
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (a && isOrderLink(a)) {
            e.preventDefault();
            open(a.pathname + a.search);
            return;
        }
        if (e.target === modal || e.target.closest('[data-login-alert-close]')) close();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.hidden) close();
    });
})();
