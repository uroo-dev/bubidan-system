<?php

namespace App\Http\Controllers\Portal;

use App\Actions\Portal\ActivatePatientAccountAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\ActivateAccountRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller untuk aktivasi akun portal pasien.
 */
class ActivationController extends Controller
{
    /**
     * Show the activation form.
     */
    public function show(string $token): View
    {
        $user = User::where('activation_token', $token)
            ->where('activation_expires_at', '>', now())
            ->where('is_active', false)
            ->first();

        if (! $user) {
            abort(404, 'Token aktivasi tidak valid atau telah kadaluarsa.');
        }

        return view('portal.aktivasi', [
            'token' => $token,
        ]);
    }

    /**
     * Activate the patient account.
     */
    public function activate(ActivateAccountRequest $request, ActivatePatientAccountAction $action): RedirectResponse
    {
        try {
            $action->execute($request->validated());
        } catch (\RuntimeException $e) {
            return redirect()
                ->route('portal.aktivasi.show', ['token' => $request->input('token')])
                ->withErrors(['token' => $e->getMessage()]);
        }

        return redirect()
            ->route('portal.login')
            ->with('success', 'Akun berhasil diaktifkan. Silakan masuk dengan nomor HP dan password Anda.');
    }
}
