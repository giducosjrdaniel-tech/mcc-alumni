<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Admin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Admin console sign-in, plus the lock screen.
 *
 * The legacy app guarded admin pages with a rotating `token_url` query
 * parameter. That is replaced by Laravel's session guard and CSRF protection,
 * which cover the same threat without leaking a secret into every URL and the
 * browser history.
 */
class AdminAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $admin = Admin::where('user', $credentials['username'])->first();

        if (! $admin || ! Hash::check($credentials['password'], $admin->password)) {
            $attempts = $request->session()->increment('admin_login_attempts');

            // The legacy app only wrote forensics after three failures.
            if ($attempts >= 3) {
                ActivityLog::record('login_attempt', [
                    'username' => $credentials['username'],
                    'attempts' => $attempts,
                    'latitude' => $request->input('latitude'),
                    'longitude' => $request->input('longitude'),
                ]);
            }

            throw ValidationException::withMessages([
                'username' => 'Incorrect username or password.',
            ]);
        }

        Auth::guard('admin')->login($admin, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->forget('admin_login_attempts');
        $request->session()->forget('admin_locked');

        ActivityLog::record('login', [
            'username' => $admin->user,
            'details' => 'Admin signed in',
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        ActivityLog::record('logout', [
            'username' => Auth::guard('admin')->user()?->user,
            'details' => 'Admin signed out',
        ]);

        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    // ----------------------------------------------------------- lock screen

    public function lock(Request $request): RedirectResponse
    {
        $request->session()->put('admin_locked', true);

        return redirect()->route('admin.lock.show');
    }

    public function showLock(Request $request): View|RedirectResponse
    {
        if (! $request->session()->get('admin_locked')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.lock');
    }

    /**
     * Unlock by re-entering the signed-in admin's password.
     */
    public function unlock(Request $request): RedirectResponse
    {
        $request->validate(['password' => ['required', 'string']]);

        if (! Hash::check($request->input('password'), Auth::guard('admin')->user()->password)) {
            throw ValidationException::withMessages([
                'password' => 'That password is incorrect.',
            ]);
        }

        $request->session()->forget('admin_locked');

        return redirect()->route('admin.dashboard');
    }
}
