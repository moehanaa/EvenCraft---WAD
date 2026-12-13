<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman formulir login.
     */
    public function showLoginForm()
    {
        // Jika pengguna sudah login, langsung arahkan ke modul tiket
        if (Auth::check()) {
            return redirect()->route('tickets.index');
        }

        return view('auth.login');
    }

    /**
     * Memproses autentikasi pengguna (Login).
     */
    public function login(Request $request)
    {
        // 1. Validasi input form
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Alamat email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        // 2. Percobaan autentikasi (Auth::attempt)
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $roleLabel = ($user->role === 'admin') ? 'Administrator' : 'Staff Tiket';

            return redirect()->intended(route('tickets.index'))
                ->with('success', "Selamat datang, {$user->name}! Anda berhasil login sebagai {$roleLabel}.");
        }

        // 3. Jika autentikasi gagal
        return back()->withErrors([
            'email' => 'Kombinasi email dan password yang Anda masukkan tidak cocok.',
        ])->onlyInput('email');
    }

    /**
     * Menampilkan formulir pendaftaran akun baru (Register).
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('tickets.index');
        }

        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun baru (Register).
     */
    public function register(Request $request)
    {
        // 1. Validasi input formulir
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role'     => ['required', 'in:admin,staff'],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.unique'      => 'Email ini sudah terdaftar. Silakan gunakan email lain atau login.',
            'password.required' => 'Password wajib diisi.',
            'password.min'      => 'Password minimal harus 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok dengan password di atas.',
            'role.required'     => 'Pilihan role akun wajib dipilih.',
            'role.in'           => 'Pilihan role hanya boleh Admin atau Staff.',
        ]);

        // 2. Buat akun baru di database
        $user = User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role'              => $validated['role'],
            'email_verified_at' => now(),
        ]);

        // 3. Otomatis login setelah registrasi berhasil
        Auth::login($user);
        $request->session()->regenerate();

        $roleLabel = ($user->role === 'admin') ? 'Administrator' : 'Staff Tiket';

        return redirect()->route('tickets.index')
            ->with('success', "Akun Anda berhasil didaftarkan! Selamat datang, {$user->name} ({$roleLabel}).");
    }

    /**
     * Menampilkan halaman pengaturan akun (Ganti Email & Password).
     */
    public function showProfile()
    {
        return view('auth.profile', [
            'user' => Auth::user(),
        ]);
    }

    /**
     * Memproses pembaruan email dan password akun.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'email.required'    => 'Alamat email wajib diisi.',
            'email.unique'      => 'Alamat email ini sudah digunakan oleh akun lain.',
            'password.min'      => 'Password baru minimal harus 6 karakter.',
            'password.confirmed'=> 'Konfirmasi password baru tidak cocok.',
        ]);

        // 2. Update data
        $user->name  = $validated['name'];
        $user->email = $validated['email'];

        // Update password jika diisi
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profile')
            ->with('success', 'Email dan data akun Anda berhasil diperbarui!');
    }

    /**
     * Memproses keluar sistem (Logout).
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout dari sistem EventCraft.');
    }
}
