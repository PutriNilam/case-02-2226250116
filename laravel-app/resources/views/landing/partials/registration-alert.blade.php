{{-- Alert hasil verifikasi pendaftaran. Diisi middleware ShareRegistrationNotice
     ('approved' / 'rejected') hanya satu kali setelah admin memutuskan. --}}
@php $registrationNotice = request()->attributes->get('registrationNotice'); @endphp
@if ($registrationNotice && ! request()->attributes->get('ticketBookingNotice'))
    @php $approved = $registrationNotice === 'approved'; @endphp

    <div id="registrationAlert" class="login-alert" {{ $approved ? 'data-auto-dismiss' : '' }}>
        <div class="login-alert-box {{ $approved ? 'is-success' : 'is-error' }}" role="alertdialog" aria-modal="true"
             aria-labelledby="registrationAlertTitle" aria-describedby="registrationAlertDesc">
            <form method="POST" action="{{ route('akun.registration-notice.dismiss') }}">
                @csrf
                <button type="submit" class="login-alert-close" aria-label="Tutup pemberitahuan">&times;</button>
            </form>

            <div class="alert-icon" aria-hidden="true">{{ $approved ? '✓' : '!' }}</div>

            @if ($approved)
                <h2 id="registrationAlertTitle">Pendaftaran Berhasil</h2>
                <p id="registrationAlertDesc">Selamat! Pendaftaran akun Anda telah disetujui admin. Sekarang Anda dapat memesan tiket.</p>
            @else
                <h2 id="registrationAlertTitle">Pendaftaran Tidak Disetujui</h2>
                <p id="registrationAlertDesc">Mohon maaf, pendaftaran akun Anda tidak disetujui oleh admin.</p>
            @endif
        </div>
    </div>
@endif
