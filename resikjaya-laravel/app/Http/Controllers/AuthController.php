<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        return view('auth.login', [
            'redirect' => $request->query('redirect', ''),
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'redirect' => ['nullable', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password_hash)) {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Email atau password salah.',
            ]);
        }

        if ($user->status !== 'active') {
            return back()->withInput($request->only('email'))->withErrors([
                'email' => 'Akun belum aktif atau sedang dinonaktifkan.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put([
            'user_id' => $user->id,
            'nama_lengkap' => $user->nama_lengkap,
            'role' => $user->role,
        ]);

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        }

        if ($user->role === 'worker') {
            return redirect()->route('worker.dashboard');
        }

        if ($user->role === 'customer' && !empty($data['redirect'])) {
            return redirect($data['redirect']);
        }

        return redirect()->route('home');
    }

    public function showRegister(Request $request)
    {
        return view('auth.register', [
            'redirect' => $request->query('redirect', ''),
        ]);
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'umur' => ['nullable', 'integer', 'min:1', 'max:120'],
            'no_telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
            'jenis_kelamin' => ['nullable', 'in:laki-laki,perempuan'],
            'tanggal_lahir' => ['nullable', 'date'],
            'redirect' => ['nullable', 'string'],
        ]);

        User::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'email' => $data['email'],
            'password_hash' => Hash::make($data['password']),
            'umur' => $data['umur'] ?? null,
            'no_telepon' => $data['no_telepon'] ?? null,
            'alamat' => $data['alamat'] ?? null,
            'jenis_kelamin' => $data['jenis_kelamin'] ?? null,
            'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
            'role' => 'customer',
            'status' => 'active',
        ]);

        $query = !empty($data['redirect']) ? ['redirect' => $data['redirect']] : [];

        return redirect()->route('login', $query)->with('success', 'Pendaftaran berhasil. Silakan login.');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
