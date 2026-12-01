@php $ticketBookingNotice = request()->attributes->get('ticketBookingNotice'); @endphp
@if ($ticketBookingNotice)
    @php
        $noticeContent = match ($ticketBookingNotice->status) {
            'pending_review' => ['Pemesanan Tiket Berhasil', 'Permintaan pemesanan tiket Anda berhasil dikirim dan sedang menunggu verifikasi admin.'],
            'awaiting_payment' => ['Pemesanan Disetujui', 'Kursi Anda telah disetujui. Selesaikan pembayaran sebelum waktu penahanan habis.'],
            'payment_pending' => ['Pembayaran Sedang Diverifikasi', 'Bukti pembayaran telah diterima dan sedang diperiksa oleh admin.'],
            'paid' => ['Pembayaran Berhasil', 'Pembayaran Anda telah disetujui. E-ticket dapat dilihat di riwayat pembayaran.'],
            'booking_rejected' => ['Pemesanan Tidak Disetujui', $ticketBookingNotice->admin_note ?: 'Kursi tidak tersedia untuk jadwal tersebut.'],
            'payment_rejected' => ['Pembayaran Tidak Disetujui', $ticketBookingNotice->admin_note ?: 'Bukti pembayaran tidak sesuai.'],
            default => ['Waktu Pembayaran Habis', 'Batas waktu pembayaran telah berakhir. Silakan pesan kursi kembali.'],
        };
        [$noticeTitle, $noticeMessage] = $noticeContent;
    @endphp
    <div id="ticketBookingAlert" class="booking-alert" role="status"
         {{ $ticketBookingNotice->status === 'paid' ? 'data-ticket-notice-auto-dismiss' : '' }}>
        <button type="button" class="booking-alert-close" aria-label="Tutup pemberitahuan"
                onclick="this.parentElement.remove()">&times;</button>
        <strong>{{ $noticeTitle }}</strong>
        <p>{{ $noticeMessage }}</p>
        @if ($ticketBookingNotice->status === 'awaiting_payment')
            <a class="btn btn-primary" href="{{ route('tiket.pembayaran', $ticketBookingNotice) }}">Lanjutkan Pembayaran</a>
        @elseif ($ticketBookingNotice->status === 'paid')
            <a class="booking-alert-link" href="{{ route('akun.status') }}#riwayat-pembayaran">Lihat e-ticket</a>
        @else
            <a class="booking-alert-link" href="{{ route('akun.status') }}">Lihat status pemesanan</a>
        @endif
    </div>
@endif
