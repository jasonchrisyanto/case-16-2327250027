<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * AUTENTIKASI: pendaftaran akun, login, logout,
 * dan cek status pendaftaran (tanpa login).
 */
class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'max:100', 'unique:users,email'],
            'nik'       => ['required', 'digits:16', 'unique:users,nik'],
            'phone'     => ['required', 'string', 'max:20'],
            'address'   => ['required', 'string', 'max:500'],
            'ktp_photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nik.digits'         => 'NIK harus terdiri dari 16 digit angka.',
            'ktp_photo.max'      => 'Ukuran foto KTP maksimal 2 MB.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Simpan foto KTP ke storage/app/public/ktp
        $data['ktp_photo'] = $request->file('ktp_photo')->store('ktp', 'public');
        $data['role']      = 'anggota';
        $data['status']    = 'pending';

        User::create($data);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi admin. '
                .'Anda bisa login untuk memantau statusnya.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Email atau password salah.');
        }

        // Cegah session fixation
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, '.Auth::user()->name.'!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }

    /** Use case "Melihat status pendaftaran akun" — bisa tanpa login. */
    public function showStatusForm()
    {
        return view('auth.status', ['user' => null]);
    }

    public function checkStatus(Request $request)
    {
        // Wajib email + NIK, dikirim via POST (tidak muncul di URL/riwayat browser)
        $data = $request->validate([
            'email' => ['required', 'email'],
            'nik'   => ['required', 'digits:16'],
        ]);

        $user = User::where('email', $data['email'])
            ->where('nik', $data['nik'])
            ->where('role', 'anggota')
            ->first();

        if (! $user) {
            return back()->withInput()
                ->with('error', 'Data tidak ditemukan. Periksa kembali email dan NIK Anda.');
        }

        return view('auth.status', compact('user'));
    }
}
