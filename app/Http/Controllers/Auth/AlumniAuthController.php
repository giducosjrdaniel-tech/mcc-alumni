<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\AlumniVerificationMail;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Support\SafeMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Alumni sign-in and account claiming.
 *
 * Alumni records are created in bulk by the admin (manually or via the Excel
 * import). An alumni "signs up" by proving they own an existing record — last
 * name plus student id — and then sets a password and verifies their email.
 */
class AlumniAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $alumni = Alumni::where('email', $credentials['email'])->first();

        if (! $alumni || ! $alumni->password || ! Hash::check($credentials['password'], $alumni->password)) {
            ActivityLog::record('login_attempt', [
                'username' => $credentials['email'],
                'attempts' => $request->session()->increment('login_attempts'),
            ]);

            throw ValidationException::withMessages([
                'email' => 'Incorrect email or password.',
            ]);
        }

        if (! $alumni->verified) {
            throw ValidationException::withMessages([
                'email' => 'Please verify your account before signing in.',
            ]);
        }

        Auth::guard('web')->login($alumni, $request->boolean('remember'));
        $request->session()->regenerate();
        $request->session()->forget('login_attempts');

        // Alumni who have not filled in the profile questionnaire are sent
        // there first; the rest land on the feed.
        return $alumni->forms_completed
            ? redirect()->intended(route('portal.feed'))
            : redirect()->route('portal.profile.complete');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    // ------------------------------------------------------------- claiming

    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Claim a pre-existing alumni record and send the verification email.
     */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'lastname' => ['required', 'string'],
            'studentid' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $taken = Alumni::where('email', $data['email'])->where('verified', true)->exists();

        if ($taken) {
            throw ValidationException::withMessages([
                'email' => 'This email is already associated with a verified account.',
            ]);
        }

        $alumni = Alumni::whereRaw('LOWER(lastname) = ?', [mb_strtolower($data['lastname'])])
            ->where('studentid', $data['studentid'])
            ->first();

        if (! $alumni) {
            throw ValidationException::withMessages([
                'studentid' => 'No matching alumni record was found for that last name and student ID.',
            ]);
        }

        if ($alumni->verified) {
            throw ValidationException::withMessages([
                'studentid' => 'That alumni record has already been claimed.',
            ]);
        }

        $alumni->forceFill([
            'email' => $data['email'],
            'password' => $data['password'],
            'verification_token' => Str::random(64),
            'otp_code' => (string) random_int(100000, 999999),
            'otp_expires_at' => now()->addMinutes(15),
            'verified' => false,
            'email_verified' => false,
        ])->save();

        $sent = SafeMail::send($alumni->email, new AlumniVerificationMail($alumni));

        // The account exists either way, so send them to the verification
        // screen regardless and be honest about whether the mail went out.
        return redirect()
            ->route('verification.notice', ['email' => $alumni->email])
            ->with('status', $sent
                ? 'We sent a verification code to '.$alumni->email
                : 'Your account was created, but we could not send the verification email. Use "resend" below, or contact the alumni office.');
    }

    // --------------------------------------------------------- verification

    public function showVerificationNotice(Request $request): View
    {
        return view('auth.verify', ['email' => $request->query('email')]);
    }

    /**
     * Verify via the emailed link.
     */
    public function verifyLink(string $token): RedirectResponse
    {
        $alumni = Alumni::where('verification_token', $token)->first();

        if (! $alumni) {
            return redirect()->route('login')->withErrors(['email' => 'That verification link is no longer valid.']);
        }

        $this->markVerified($alumni);

        return redirect()->route('login')->with('status', 'Your account is verified. You can sign in now.');
    }

    /**
     * Verify via the 6-digit code, for people who cannot open the link.
     */
    public function verifyCode(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'otp_code' => ['required', 'string'],
        ]);

        $alumni = Alumni::where('email', $data['email'])
            ->where('otp_code', $data['otp_code'])
            ->where('otp_expires_at', '>', now())
            ->first();

        if (! $alumni) {
            throw ValidationException::withMessages([
                'otp_code' => 'That code is incorrect or has expired.',
            ]);
        }

        $this->markVerified($alumni);

        return redirect()->route('login')->with('status', 'Your account is verified. You can sign in now.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => ['required', 'email']]);

        $alumni = Alumni::where('email', $data['email'])->where('verified', false)->first();

        if ($alumni) {
            $alumni->forceFill([
                'otp_code' => (string) random_int(100000, 999999),
                'otp_expires_at' => now()->addMinutes(15),
                'verification_token' => Str::random(64),
            ])->save();

            SafeMail::send($alumni->email, new AlumniVerificationMail($alumni));
        }

        // Always report success so this cannot be used to enumerate accounts.
        return back()->with('status', 'If that account is awaiting verification, a new code is on its way.');
    }

    protected function markVerified(Alumni $alumni): void
    {
        $alumni->forceFill([
            'verified' => true,
            'email_verified' => true,
            'verification_token' => null,
            'otp_code' => null,
            'otp_expires_at' => null,
        ])->save();
    }
}
