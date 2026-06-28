<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\RecaptchaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // ── reCAPTCHA v3 verification ──────────────────────────
        $recaptcha = new RecaptchaService();

        if (!$recaptcha->verify($request->recaptcha_token ?? '', 'admin_login')) {
            return back()
                ->with('recaptcha_error', 'Verifikasi keamanan gagal. Silakan coba lagi.')
                ->withInput($request->only('email'));
        }
        // ──────────────────────────────────────────────────────

        $request->authenticate();
        $request->session()->regenerate();

        // Redirect berdasarkan role
        $user = Auth::user();

        if ($user->role === 'admin' || $user->role === 'super_admin') {
            return redirect()->intended(route('admin.dashboard'));
        } elseif ($user->role === 'dosen') {
            return redirect()->intended(route('lecturers.index'));
        } else {
            return redirect()->intended(route('home'));
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}