<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\PortalLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller untuk login portal dengan nomor HP.
 */
class PortalLoginController extends Controller
{
    /**
     * Show the portal login form.
     */
    public function show(): View
    {
        return view('auth.portal-login');
    }

    /**
     * Handle portal login with phone number.
     */
    public function login(PortalLoginRequest $request): RedirectResponse
    {
        $credentials = [
            'phone' => $request->input('phone'),
            'password' => $request->input('password'),
            'is_active' => true,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect portal users to portal dashboard, staff to regular dashboard
            if ($user->hasRole('pasien') && ! $user->isStaff()) {
                return redirect()->route('portal.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors([
            'password' => 'Nomor HP atau password salah.',
        ])->onlyInput('phone');
    }
}
