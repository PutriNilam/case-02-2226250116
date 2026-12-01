<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Bagikan status persetujuan yang belum ditutup oleh user ke halaman landing. */
class ShareRegistrationNotice
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $notice = null;

        if ($user && ! $user->isAdmin() && $user->status_notified_at === null
            && in_array($user->registration_status, ['approved', 'rejected'], true)) {
            $notice = $user->registration_status;
            $request->attributes->set('registrationNotice', $notice);
        }

        return $next($request);
    }
}
