<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifyEmailController extends Controller
{
    /**
     * Verifikasi email pelanggan melalui link dari email.
     */
    public function __invoke(Request $request, string $id, string $hash): RedirectResponse
    {
        // Cari akun berdasarkan ID.
        $user = User::findOrFail($id);

        // Pastikan hash email sesuai dengan akun yang dituju.
        if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
            abort(403, 'Link verifikasi email tidak valid.');
        }

        // Tandai email sebagai terverifikasi jika belum.
        if (! $user->hasVerifiedEmail()) {
            if ($user->markEmailAsVerified()) {
                event(new Verified($user));
            }
        }

        // Kembali ke halaman register dengan pemberitahuan sukses.
        return redirect()
            ->route('register')
            ->with('verification_success', true);
    }
}