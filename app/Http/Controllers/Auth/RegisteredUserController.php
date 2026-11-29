<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Menampilkan halaman register.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun pelanggan.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Rapikan nomor HP dan ubah awalan 62 menjadi 0.
        // Contoh: +62 812-3456-7890 menjadi 081234567890.
        $phone = preg_replace('/\D+/', '', (string) $request->phone);

        if (str_starts_with($phone, '62')) {
            $phone = '0' . substr($phone, 2);
        }

        $request->merge([
            'email' => strtolower(trim((string) $request->email)),
            'phone' => $phone,
        ]);

        // Validasi data pendaftaran.
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => [
                'required',
                'regex:/^08[0-9]{8,12}$/',
                'unique:users,phone',
            ],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                'unique:' . User::class,
            ],
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
            ],
        ], [
            'phone.required' => 'Nomor HP wajib diisi.',
            'phone.regex' => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'phone.unique' => 'Nomor HP ini sudah terdaftar. Gunakan nomor lain atau login.',
            'email.unique' => 'Gmail ini sudah terdaftar. Silakan login.',
        ]);

        // Buat akun pelanggan.
        $user = User::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Kirim email verifikasi melalui Laravel.
        event(new Registered($user));

        // Kembali ke halaman register dengan pemberitahuan email terkirim.
        return redirect()
            ->route('register')
            ->with('verification_pending', true)
            ->with('registered_email', $user->email);
    }
}