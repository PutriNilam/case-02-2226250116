<header class="navbar" id="navbar">
    <div class="nav-inner">
        <a href="{{ route('home') }}" class="brand" aria-label="MyTiket">
            @if (file_exists(public_path('images/logo.png')))
                <img src="{{ asset('images/logo.png') }}" alt="MyTiket">
            @else
                <span class="logo-slot">LOGO</span>
                <span class="brand-text">My<span>Tiket</span></span>
            @endif
        </a>

        <button class="nav-toggle" id="navToggle" aria-label="Buka menu" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>

        <nav class="nav-menu" id="navMenu">
            <ul>
                <li class="has-dropdown">
                    <a href="{{ route('home') }}#now-showing" class="dd-trigger">Tiket <i class="chev"></i></a>
                    <ul class="dropdown">
                        <li><a href="{{ route('home') }}#now-showing">Sedang Tayang</a></li>
                        <li><a href="{{ route('home') }}#coming-soon">Coming Soon &amp; Presale</a></li>
                    </ul>
                </li>
                <li><a href="{{ route('home') }}#promo">Promo</a></li>
                <li class="has-dropdown">
                    <a href="{{ route('home') }}#info" class="dd-trigger">More <i class="chev"></i></a>
                    <ul class="dropdown">
                        <li><a href="{{ route('home') }}#info">Pengumuman</a></li>
                        <li><a href="{{ route('home') }}#cara-pesan">Cara Pemesanan</a></li>
                        <li><a href="{{ route('home') }}#kontak">Kontak</a></li>
                    </ul>
                </li>
                @auth
                    @unless (auth()->user()->isAdmin())
                        <li class="has-dropdown">
                            <a href="{{ route('akun.status') }}" class="dd-trigger">Riwayat <i class="chev"></i></a>
                            <ul class="dropdown">
                                <li><a href="{{ route('akun.status') }}#riwayat-pemesanan">Riwayat Pemesanan</a></li>
                                <li><a href="{{ route('akun.status') }}#riwayat-pembayaran">Riwayat Pembayaran</a></li>
                            </ul>
                        </li>
                    @endunless
                @endauth
            </ul>
        <form class="nav-search" id="navSearch" role="search" autocomplete="off" onsubmit="return false">
                <svg class="nav-search-icon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"/>
                    <path d="m20 20-3.5-3.5"/>
                </svg>
                <input type="search" id="navSearchInput" placeholder="Cari nama film..." aria-label="Cari film" aria-controls="navSearchResults">
                <ul class="nav-search-results" id="navSearchResults" hidden></ul>
            </form>
            {{-- ⬆⬆ --}}

            <div class="nav-actions">
                <div class="location" id="location"> ... </div>
                {{-- tombol kaca pembesar lama (#searchBtn) SUDAH DIHAPUS dari sini --}}
                @auth ... @else ... @endauth
            </div>
        </nav>
            <div class="nav-actions">
                <div class="location" id="location">
                    <button class="loc-btn" id="locBtn" aria-haspopup="listbox" aria-controls="locList" aria-expanded="false">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                            <path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6a2.5 2.5 0 0 1 0 5.5z"/>
                        </svg>
                        <span id="locLabel">{{ $cities[0] }}</span>
                        <i class="chev"></i>
                    </button>
                    <ul class="loc-list" id="locList" role="listbox" aria-label="Pilih kota">
                        @foreach ($cities as $city)
                            <li role="option" tabindex="-1" aria-selected="false" data-city="{{ $city }}">{{ $city }}</li>
                        @endforeach
                    </ul>
                </div>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.registrations') }}" class="btn btn-primary">Dashboard Admin</a>
                    @else
                        <a href="{{ route('akun.status') }}" class="nav-user" title="Lihat status akun">{{ auth()->user()->name }}</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="btn btn-outline">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Register</a>
                @endauth
            </div>
        </nav>
    </div>
</header>

@if (session('status'))
    <div class="auth-status container alert-dismissible" role="status">
        {{ session('status') }}
        <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Tutup notifikasi">&times;</button>
    </div>
@endif

@if (session('auth_success'))
    <div class="auth-status auth-success-notice container" role="status">
        <span>{{ session('auth_success') }}</span>
        <button type="button" class="auth-success-close" data-auth-success-close aria-label="Tutup pemberitahuan">&times;</button>
    </div>
@endif
<script src="{{ asset('js/auth-success-notice.js') }}" defer></script>
