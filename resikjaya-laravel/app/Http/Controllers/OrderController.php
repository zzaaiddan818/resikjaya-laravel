<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private array $services = [
        'ART Harian',
        'ART Bulanan',
        'Deep Cleaning',
        'Paket Hemat',
        'Paket Reguler',
        'Paket Super',
    ];

    public function index(Request $request)
    {
        $user = User::findOrFail($request->session()->get('user_id'));
        $orders = Order::where('user_id', $user->id)->latest()->get();
        $editOrder = null;

        if ($request->filled('edit')) {
            $editOrder = Order::where('user_id', $user->id)
                ->where('id', $request->query('edit'))
                ->first();
        }

        return view('orders.index', [
            'user' => $user,
            'orders' => $orders,
            'editOrder' => $editOrder,
            'services' => $this->services,
            'selectedService' => $request->query('service', ''),
        ]);
    }

    public function store(Request $request)
    {
        $userId = $request->session()->get('user_id');

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'layanan' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required'],
            'catatan' => ['nullable', 'string'],
        ]);

        Order::create($data + ['user_id' => $userId]);

        return redirect()->route('orders.index')->with('success', 'Data order berhasil disimpan.');
    }

    public function update(Request $request, Order $order)
    {
        $this->authorizeOwner($request, $order);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
            'layanan' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'tanggal' => ['required', 'date'],
            'waktu' => ['required'],
            'catatan' => ['nullable', 'string'],
        ]);

        $order->update($data);

        return redirect()->route('orders.index')->with('success', 'Data order berhasil diperbarui.');
    }

    public function destroy(Request $request, Order $order)
    {
        $this->authorizeOwner($request, $order);
        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Data order berhasil dihapus.');
    }

    private function authorizeOwner(Request $request, Order $order): void
    {
        abort_if($order->user_id !== (int) $request->session()->get('user_id'), 403);
    }
}
