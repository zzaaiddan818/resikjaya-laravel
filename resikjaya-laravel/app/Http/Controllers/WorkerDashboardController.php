<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class WorkerDashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $worker = $this->worker($request);

        return view('worker.dashboard', compact('worker'));
    }

    public function activities(Request $request)
    {
        $worker = $this->worker($request);

        return view('worker.activities', compact('worker'));
    }

    public function updateProfile(Request $request)
    {
        $worker = $this->worker($request);

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$worker->id],
            'no_telepon' => ['required', 'string', 'max:30'],
            'alamat' => ['required', 'string'],
            'nik_pekerja' => ['required', 'string', 'max:32'],
            'sumber_lowongan' => ['required', 'string', 'max:255'],
        ]);

        $worker->update([
            'nama_lengkap' => $data['nama_lengkap'],
            'email' => $data['email'],
            'no_telepon' => $data['no_telepon'],
            'alamat' => $data['alamat'],
        ]);

        $worker->workerApplication()->updateOrCreate(
            ['user_id' => $worker->id],
            [
                'nama_pekerja' => $data['nama_lengkap'],
                'email_pekerja' => $data['email'],
                'telepon_pekerja' => $data['no_telepon'],
                'alamat_pekerja' => $data['alamat'],
                'nik_pekerja' => $data['nik_pekerja'],
                'sumber_lowongan' => $data['sumber_lowongan'],
                'status' => 'approved',
                'password_hash' => $worker->password_hash,
            ]
        );

        $request->session()->put('nama_lengkap', $data['nama_lengkap']);

        return back()->with('flash_worker', 'Data diri pekerja berhasil diperbarui.');
    }

    private function worker(Request $request): User
    {
        return User::with('workerApplication')->findOrFail($request->session()->get('user_id'));
    }
}
