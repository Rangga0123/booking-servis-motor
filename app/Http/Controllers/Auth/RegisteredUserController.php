<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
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
     */
    public function store(Request $request): RedirectResponse
    {
        // Rapikan nomor HP.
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
            'role' => 'pelanggan',
        ]);

        // Jalankan event pendaftaran.
        event(new Registered($user));

        // Login otomatis.
        Auth::login($user);

        // Regenerasi session.
        $request->session()->regenerate();

        // Arahkan langsung ke dashboard pelanggan.
        return redirect()->route('dashboard');
    }
}