<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SupabaseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function __construct(
        protected SupabaseService $supabase
    ) {}

    /**
     * Handle login request
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            // Authenticate via Supabase
            $authResult = $this->supabase->signIn(
                $credentials['email'],
                $credentials['password']
            );

            // Store tokens in session
            Session::put('supabase_access_token', $authResult['access_token']);
            Session::put('supabase_refresh_token', $authResult['refresh_token'] ?? null);
            Session::put('supabase_user', $authResult['user']);

            return redirect()->intended(route('admin.dashboard'));

        } catch (\Exception $e) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Invalid credentials.']);
        }
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request): RedirectResponse
    {
        $accessToken = Session::get('supabase_access_token');

        if ($accessToken) {
            try {
                $this->supabase->signOut($accessToken);
            } catch (\Exception $e) {
                // Continue with logout even if Supabase call fails
            }
        }

        Session::forget(['supabase_access_token', 'supabase_refresh_token', 'supabase_user']);
        Session::invalidate();
        Session::regenerateToken();

        return redirect('/');
    }
}
