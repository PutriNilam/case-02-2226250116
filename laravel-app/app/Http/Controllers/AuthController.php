<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        $this->rememberNext($request);

        return view('auth.login', ['cities' => config('locations.cities')]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::validate($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ]);
        }

        if (! $user->isApproved()) {
            $message = $user->isRejected()
                ? 'Pendaftaran Anda tidak disetujui admin, sehingga Anda tidak dapat login.'
                : 'Pendaftaran Anda masih menunggu persetujuan admin. Anda dapat login setelah akun disetujui.';

            throw ValidationException::withMessages(['email' => $message]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->user()->isAdmin()) {
            $request->session()->forget('url.intended');

            return redirect()->route('admin.registrations')->with('status', 'Login admin berhasil.');
        }

        return redirect()->intended(route('akun.status'))->with('status', 'Login berhasil.');
    }

    public function showRegister(Request $request): View
    {
        $this->rememberNext($request);

        return view('auth.register', ['cities' => config('locations.cities')]);
    }

    public function showRegistrationPending(Request $request): View
    {
        return view('auth.registration-pending', [
            'cities' => config('locations.cities'),
            'email' => $request->session()->get('registration_email'),
        ]);
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = User::create($validated);
        $request->session()->regenerate();

        return redirect()->route('register.pending')
            ->with('registration_email', $user->email);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Anda telah keluar.');
    }

    /**
     * Simpan halaman tujuan (?next=/path) agar setelah login/register
     * user kembali ke halaman semula. Hanya path internal yang diterima.
     */
    private function rememberNext(Request $request): void
    {
        $next = $request->query('next');

        if (is_string($next) && str_starts_with($next, '/') && ! str_starts_with($next, '//') && ! str_contains($next, '\\')) {
            $request->session()->put('url.intended', url($next));
        }
    }
}
