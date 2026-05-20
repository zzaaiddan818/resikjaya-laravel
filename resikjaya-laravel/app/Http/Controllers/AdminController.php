<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\WorkerApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'users' => User::latest()->get(),
            'totalAkun' => User::count(),
            'totalCustomer' => User::where('role', 'customer')->count(),
            'totalPekerja' => User::where('role', 'worker')->count(),
        ]);
    }

    public function customers()
    {
        return view('admin.customers', [
            'customers' => User::where('role', 'customer')->latest()->get(),
            'totalCustomer' => User::where('role', 'customer')->count(),
        ]);
    }

    public function workers()
    {
        return view('admin.workers', [
            'workerUsers' => User::where('role', 'worker')->latest()->get(),
            'applications' => WorkerApplication::latest()->get(),
            'totalWorkerUsers' => User::where('role', 'worker')->count(),
            'totalApplications' => WorkerApplication::count(),
        ]);
    }

    public function approveWorker(Request $request)
    {
        $data = $request->validate([
            'application_id' => ['required', 'integer', 'exists:worker_applications,id'],
        ]);

        $application = WorkerApplication::findOrFail($data['application_id']);

        if ($application->user_id) {
            return back()->with('flash', 'Akun pekerja untuk data ini sudah pernah dibuat.');
        }

        if (User::where('email', $application->email_pekerja)->exists()) {
            return back()->with('flash', 'Email ini sudah dipakai pada tabel users. Tidak bisa membuat akun pekerja baru.');
        }

        DB::transaction(function () use ($application) {
            $user = User::create([
                'nama_lengkap' => $application->nama_pekerja,
                'email' => $application->email_pekerja,
                'password_hash' => $application->password_hash,
                'no_telepon' => $application->telepon_pekerja,
                'alamat' => $application->alamat_pekerja,
                'role' => 'worker',
                'status' => 'active',
            ]);

            $application->update([
                'status' => 'approved',
                'user_id' => $user->id,
            ]);
        });

        return back()->with('flash', 'Akun pekerja berhasil dibuat.');
    }

    public function destroyUser(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        if ((int) $request->session()->get('user_id') === (int) $data['user_id']) {
            return back()->with('flash', 'Akun admin yang sedang login tidak bisa dihapus.');
        }

        $user = User::findOrFail($data['user_id']);
        $name = $user->nama_lengkap;
        $user->delete();

        return back()->with('flash', 'Akun '.$name.' berhasil dihapus.');
    }

    public function destroyWorkerApplication(Request $request)
    {
        $data = $request->validate([
            'application_id' => ['required', 'integer', 'exists:worker_applications,id'],
        ]);

        $application = WorkerApplication::findOrFail($data['application_id']);
        $name = $application->nama_pekerja;
        $application->delete();

        return back()->with('flash', 'Data calon pekerja '.$name.' berhasil dihapus.');
    }
}
