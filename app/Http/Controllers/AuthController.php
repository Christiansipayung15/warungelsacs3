<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

public function login(Request $request)
{
    $credentials = $request->validate([
        'username' => ['required', 'string'],
        'password' => ['required', 'string'],
    ], [
        'username.required' => 'Username wajib diisi.',
        'password.required' => 'Password wajib diisi.',
    ]);

    $user = User::where('username', $credentials['username'])->first();

    if (! $user) {
        return back()
            ->withInput($request->only('username'))
            ->with('auth_mode', 'login')
            ->withErrors([
                'username' => 'Username tidak ditemukan.',
            ]);
    }

    // Mendukung password hash ($2y$...) maupun teks biasa jika diubah manual di database
    $isHash = str_starts_with((string) $user->password, '$2y$')
        || str_starts_with((string) $user->password, '$2a$')
        || str_starts_with((string) $user->password, '$argon2');

    $passwordValid = $isHash
        ? Hash::check($credentials['password'], $user->password)
        : hash_equals((string) $user->password, (string) $credentials['password']);

    if (! $passwordValid) {
        return back()
            ->withInput($request->only('username'))
            ->with('auth_mode', 'login')
            ->withErrors([
                'password' => 'Password salah.',
            ]);
    }

   Auth::login($user, $request->boolean('remember'));
$request->session()->regenerate();

return redirect()->route('dashboard')
    ->with('status', 'Hallo, selamat datang ' . $user->username . '!');
}
    public function register(Request $request)
    {
        $data =$request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Registrasi gagal: username "' . $request->input('username') . '" sudah digunakan.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Registrasi gagal: email tersebut sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Registrasi gagal: password minimal 6 karakter.',
            'password.confirmed' => 'Registrasi gagal: konfirmasi password tidak sama.',
        ]);

        $email = $data['email'] ?: ($data['username'] . '@warungcs.local');
        if (User::where('email', $email)->exists()) {
            $email =$data['username'] . '+' . Str::lower(Str::random(4)) . '@warungcs.local';
        }

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $email,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);$request->session()->regenerate();

        return back()
            ->with('auth_mode', 'login')
            ->with('status', 'Registrasi benar! Akun "' . $user->username . '" tersimpan di database dan kamu sudah login.');
    }

    public function resetPassword(Request $request)
    {
        $data =$request->validate([
            'username' => ['required', 'string', 'exists:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.exists' => 'Reset password gagal: username "' . $request->input('username') . '" tidak ditemukan di database.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Reset password gagal: password baru minimal 6 karakter.',
            'password.confirmed' => 'Reset password gagal: konfirmasi password baru tidak sama.',
        ]);

        $user = User::where('username', $data['username'])->firstOrFail();$user->update([
            'password' => Hash::make($data['password']),
        ]);

        return back()
            ->withInput(['username' => $data['username']])
            ->with('auth_mode', 'login')
            ->with('status', 'Password benar-benar diperbarui di database untuk username "' . $user->username . '". Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Kamu sudah logout dari WarungCS.');
    }
}