(function () {
    const successNotices = document.querySelectorAll('.auth-success-notice');

    successNotices.forEach(notice => {
        const closeButton = notice.querySelector('[data-auth-success-close]');

        const dismiss = () => {
            notice.hidden = true;
        };

        if (closeButton) {
            closeButton.addEventListener('click', dismiss);
        }

        window.setTimeout(dismiss, 60 * 1000);
    });

    document.querySelectorAll('[data-auto-dismiss]').forEach(notice => {
        window.setTimeout(() => {
            const form = notice.querySelector('form');

            if (form) {
                notice.hidden = true;
                form.submit();
                return;
            }

            notice.hidden = true;
        }, 60 * 1000);
    });
})();
