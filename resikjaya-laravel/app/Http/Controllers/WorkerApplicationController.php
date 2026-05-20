<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class WorkerApplicationController extends Controller
{
    public function create()
    {
        return view('worker.join');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pekerja' => ['required', 'string', 'max:255'],
            'nik_pekerja' => ['required', 'string', 'max:32'],
            'alamat_pekerja' => ['required', 'string'],
            'email_pekerja' => ['required', 'email', 'max:255', 'unique:worker_applications,email_pekerja'],
            'telepon_pekerja' => ['required', 'string', 'max:30'],
            'password_pekerja' => ['required', 'string', 'min:8', 'confirmed'],
            'sumber_lowongan' => ['required', 'string', 'max:255'],
        ], [
            'password_pekerja.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        if (User::where('email', $data['email_pekerja'])->exists()) {
            return back()->withInput()->withErrors([
                'email_pekerja' => 'Email ini sudah terdaftar sebagai akun pengguna.',
            ]);
        }

        WorkerApplication::create([
            'nama_pekerja' => $data['nama_pekerja'],
            'nik_pekerja' => $data['nik_pekerja'],
            'alamat_pekerja' => $data['alamat_pekerja'],
            'email_pekerja' => $data['email_pekerja'],
            'telepon_pekerja' => $data['telepon_pekerja'],
            'password_hash' => Hash::make($data['password_pekerja']),
            'sumber_lowongan' => $data['sumber_lowongan'],
            'status' => 'pending',
        ]);

        return redirect()->route('workers.join')->with('success', 'Terima kasih telah mendaftar. Admin akan memverifikasi data Anda.');
    }
}
