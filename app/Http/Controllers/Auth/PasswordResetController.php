<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetMail;
use App\Models\Alumni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Self-service password reset for alumni.
 *
 * Mirrors the legacy flow: a hashed, time-limited token is stored on the
 * alumni row and emailed as a link.
 */
class PasswordResetController extends Controller
{
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        $alumni = Alumni::where('email', $data['email'])->first();

        if ($alumni) {
            $token = Str::random(64);

            $alumni->forceFill([
                'reset_token_hash' => hash('sha256', $token),
                'reset_token_expires_at' => now()->addHour(),
            ])->save();

            Mail::to($alumni->email)->send(new PasswordResetMail($alumni, $token));
        }

        // Same response whether or not the address exists.
        return back()->with('status', 'If an account matches that email, a reset link is on its way.');
    }

    public function showResetForm(string $token): View
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $alumni = Alumni::where('email', $data['email'])
            ->where('reset_token_hash', hash('sha256', $data['token']))
            ->where('reset_token_expires_at', '>', now())
            ->first();

        if (! $alumni) {
            throw ValidationException::withMessages([
                'email' => 'That reset link is invalid or has expired.',
            ]);
        }

        $alumni->forceFill([
            'password' => Hash::make($data['password']),
            'reset_token_hash' => null,
            'reset_token_expires_at' => null,
        ])->save();

        return redirect()->route('login')->with('status', 'Your password has been reset. You can sign in now.');
    }
}
