<footer class="footer">
    <div class="container footer-grid">
        <div>
            <div class="brand brand-footer">
                @if (file_exists(public_path('images/logo.png')))
                    <img src="{{ asset('images/logo.png') }}" alt="MyTiket">
                @else
                    <span class="brand-text">My<span>Tiket</span></span>
                @endif
            </div>
            <p>Pesan tiket bioskop online, cepat dan tanpa membership.</p>
        </div>

        <div>
            <h4>Tiket</h4>
            <a href="{{ route('home') }}#now-showing">Sedang Tayang</a>
            <a href="{{ route('home') }}#coming-soon">Coming Soon</a>
            <a href="{{ route('home') }}#promo">Promo</a>
        </div>

        <div>
            <h4>Informasi</h4>
            <a href="{{ route('home') }}#info">Pengumuman</a>
            <a href="{{ route('home') }}#cara-pesan">Cara Pemesanan</a>
            <a href="{{ route('home') }}#kontak">Kontak</a>
        </div>

        <div>
            <h4>Akun</h4>
            @auth
                <form action="{{ route('logout') }}" method="POST" class="footer-logout">
                    @csrf
                    <button type="submit">Logout ({{ auth()->user()->name }})</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </div>

    <div class="copyright">
        &copy; {{ date('Y') }} MyTiket. Semua hak dilindungi.
    </div>
</footer>
