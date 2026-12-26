<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SsoQcController extends Controller
{
    /** Redirect the user to the QC Cikarang SSO login page. */
    public function login(Request $request)
    {
        $serverUrl = rtrim((string) config('services.qc.url'), '/');
        $clientSlug = (string) config('services.qc.client_slug');
        $redirectUri = $this->redirectUri();

        if ($serverUrl === '' || $clientSlug === '' || $redirectUri === '') {
            return redirect()->route('login')
                ->with('loginError', 'Konfigurasi SSO QC belum lengkap. Hubungi administrator.');
        }

        $state = bin2hex(random_bytes(32));
        $request->session()->put('qc_sso_expected_state', $state);

        $query = http_build_query([
            'client' => $clientSlug,
            'redirect_uri' => $redirectUri,
            'state' => $state,
        ]);

        return redirect()->away($serverUrl . '/sso/redirect.php?' . $query);
    }

    public function callback(Request $request)
    {
        $expectedState = (string) $request->session()->pull('qc_sso_expected_state', '');
        $receivedState = (string) $request->query('state', '');

        if ($expectedState === '' || $receivedState === '' || !hash_equals($expectedState, $receivedState)) {
            return redirect()->route('login')
                ->with('loginError', 'Login SSO gagal: state tidak valid atau sesi telah kedaluwarsa.');
        }

        if ($request->filled('error')) {
            return redirect()->route('login')->with('loginError', 'Login SSO dibatalkan atau ditolak oleh server QC.');
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return redirect()->route('login')->with('loginError', 'Login SSO gagal: code tidak diterima.');
        }

        $serverUrl = rtrim((string) config('services.qc.url'), '/');
        $clientSlug = (string) config('services.qc.client_slug');
        $secret = config('services.qc.secret');
        $redirectUri = $this->redirectUri();

        if ($serverUrl === '' || $clientSlug === '' || !$secret || $redirectUri === '') {
            Log::error('QC SSO configuration is incomplete.');
            return redirect()->route('login')
                ->with('loginError', 'Login SSO gagal: konfigurasi server belum lengkap.');
        }

        try {
            $response = Http::asForm()->timeout(10)->post($serverUrl . '/sso/verify.php', [
                'code' => $code,
                'client_slug' => $clientSlug,
                'client_secret' => $secret,
                'redirect_uri' => $redirectUri,
            ]);
        } catch (\Throwable $exception) {
            Log::warning('QC SSO verification request failed.', ['exception' => $exception->getMessage()]);
            return redirect()->route('login')->with('loginError', 'Login SSO gagal: server QC tidak dapat dihubungi.');
        }

        $result = $response->json();
        if ($response->failed() || !is_array($result) || ($result['success'] ?? false) !== true) {
            $message = is_array($result) && is_string($result['message'] ?? null)
                ? $result['message']
                : 'verifikasi code ditolak.';
            Log::notice('QC SSO rejected code verification.', ['status' => $response->status()]);
            return redirect()->route('login')->with('loginError', 'Login SSO gagal: ' . $message);
        }

        $payload = $result['data'] ?? null;

        if (!is_array($payload) || empty($payload['username'])) {
            return redirect()->route('login')->with('loginError', 'Login SSO gagal: data user QC tidak valid.');
        }

        $username = trim((string) $payload['username']);
        $email = trim((string) ($payload['email'] ?? ''));
        if ($username === '') {
            return redirect()->route('login')->with('loginError', 'Login SSO gagal: username QC kosong.');
        }

        // Match a known user by email first, then by username (the local app uses GUID primary keys).
        $user = $email !== '' ? User::where('email', $email)->first() : null;
        if (!$user) {
            $user = User::where('username', $username)->first();
        }

        if ($user && $email !== '' && strcasecmp((string) $user->email, $email) !== 0) {
            return redirect()->route('login')
                ->with('loginError', 'Login SSO gagal: email QC tidak cocok dengan akun lokal. Hubungi administrator.');
        }

        // Auto-provision with least-privilege role; never trust a remote role for access elevation.
        if (!$user) {
            $localEmail = $email !== '' ? $email : $this->uniquePlaceholderEmail($username);
            try {
                $user = User::create([
                    'name' => trim((string) ($payload['name'] ?? $username)),
                    'username' => $username,
                    'email' => $localEmail,
                    'password' => Hash::make(Str::random(48)),
                    'is_active' => true,
                    'role' => config('sso.default_role', 'Analis'),
                ]);
            } catch (\Illuminate\Database\QueryException $exception) {
                // Handle concurrent first-login provisioning without creating duplicate identities.
                $user = $email !== '' ? User::where('email', $email)->first() : null;
                $user ??= User::where('username', $username)->first();
                if (!$user) {
                    Log::error('QC SSO user provisioning failed.', ['exception' => $exception->getMessage()]);
                    return redirect()->route('login')->with('loginError', 'Login SSO gagal: akun tidak dapat dibuat.');
                }
            }
        }

        if (!$user->is_active) {
            return redirect()->route('login')->with('loginError', 'Akun Anda tidak aktif. Hubungi administrator.');
        }

        if (!in_array(strtolower($user->role), ['admin', 'pic', 'analis', 'superadmin'], true)) {
            return redirect()->route('login')->with('loginError', 'Role akun tidak dikenali. Hubungi administrator.');
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return $this->redirectByRole($user);
    }

    private function redirectUri(): string
    {
        return (string) (config('services.qc.redirect_uri') ?: route('sso.qc.callback'));
    }

    private function uniquePlaceholderEmail(string $username): string
    {
        $base = Str::slug($username) ?: 'qc-user';
        $candidate = $base . '@qc.local';
        $suffix = 1;
        while (User::where('email', $candidate)->exists()) {
            $candidate = $base . $suffix++ . '@qc.local';
        }

        return $candidate;
    }

    private function redirectByRole(User $user)
    {
        return match (strtolower($user->role)) {
            'admin', 'pic' => redirect()->intended(route('dashboard.index')),
            'analis' => redirect()->intended(route('logbook.index')),
            'superadmin' => redirect()->intended(route('superadmin.index')),
            default => redirect()->route('login')->with('loginError', 'Role akun tidak dikenali. Hubungi administrator.'),
        };
    }
}