(function () {
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');
    const message = document.getElementById('passwordMatchMessage');

    if (!password || !confirmation || !message) return;

    function updatePasswordMatch() {
        const mismatch = confirmation.value.length > 0 && password.value !== confirmation.value;

        message.hidden = !mismatch;
        confirmation.setAttribute('aria-invalid', mismatch ? 'true' : 'false');
    }

    password.addEventListener('input', updatePasswordMatch);
    confirmation.addEventListener('input', updatePasswordMatch);
})();
