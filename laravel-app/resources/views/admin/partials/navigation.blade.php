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
</nav>
