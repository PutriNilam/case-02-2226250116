{{-- Modal: ditampilkan saat tamu (belum login) menekan tombol pesan tiket --}}
<div id="loginAlert" class="login-alert" hidden>
    <div class="login-alert-box" role="alertdialog" aria-modal="true"
         aria-labelledby="loginAlertTitle" aria-describedby="loginAlertDesc">
        <button type="button" class="login-alert-close" data-login-alert-close aria-label="Tutup">&times;</button>
        <h2 id="loginAlertTitle">Login Diperlukan</h2>
        <p id="loginAlertDesc">Anda harus login terlebih dahulu untuk memesan tiket.</p>
        <div class="login-alert-actions">
            <a id="loginAlertLogin" href="{{ route('login') }}" class="btn btn-primary">Login</a>
            <a id="loginAlertRegister" href="{{ route('register') }}" class="btn btn-outline">Register</a>
        </div>
    </div>
</div>
