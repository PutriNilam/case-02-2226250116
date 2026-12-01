<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** User yang pendaftarannya belum disetujui admin diarahkan ke halaman status akun. */
class EnsureRegistrationApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ! $user->isApproved()) {
            $message = $user->isRejected()
                ? 'Pendaftaran Anda tidak disetujui, sehingga belum bisa memesan tiket.'
                : 'Pendaftaran Anda masih menunggu verifikasi admin, sehingga belum bisa memesan tiket.';

            return redirect()->route('akun.status')->with('status', $message);
        }

        return $next($request);
    }
}
