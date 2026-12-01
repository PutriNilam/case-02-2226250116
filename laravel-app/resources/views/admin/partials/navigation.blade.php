<nav class="admin-navigation" aria-label="Fitur dashboard admin">
    <a href="{{ route('admin.registrations') }}"
       class="{{ $active === 'registrations' ? 'active' : '' }}"
       @if ($active === 'registrations') aria-current="page" @endif>
        Verifikasi akun
    </a>
    <a href="{{ route('admin.bookings') }}"
       class="{{ $active === 'bookings' ? 'active' : '' }}"
       @if ($active === 'bookings') aria-current="page" @endif>
        Pemesanan tiket
    </a>
    <a href="{{ route('admin.payments') }}"
       class="{{ $active === 'payments' ? 'active' : '' }}"
       @if ($active === 'payments') aria-current="page" @endif>
        Verifikasi pembayaran
    </a>
    <a href="{{ route('admin.pengumuman.index') }}"
       class="{{ $active === 'announcements' ? 'active' : '' }}"
       @if ($active === 'announcements') aria-current="page" @endif>
        Pengumuman
    </a>
    <a href="{{ route('admin.films.index') }}"
       class="{{ $active === 'films' ? 'active' : '' }}"
       @if ($active === 'films') aria-current="page" @endif>
        Film
    </a>
    <a href="{{ route('admin.studios.index') }}"
       class="{{ $active === 'studios' ? 'active' : '' }}"
       @if ($active === 'studios') aria-current="page" @endif>
        Studio &amp; kursi
    </a>
    <a href="{{ route('admin.schedules.index') }}"
       class="{{ $active === 'schedules' ? 'active' : '' }}"
       @if ($active === 'schedules') aria-current="page" @endif>
        Jadwal
    </a>
</nav>
