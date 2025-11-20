<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalOrders' => Order::count(),
            'pendingOrders' => Order::where('status', 'pending')->count(),
            'completedOrders' => Order::where('status', 'completed')->count(),
            'totalClients' => User::count(),
        ]);
    }

    public function orders()
    {
        return view('admin.orders', [
            'orders' => Order::orderBy('id', 'desc')->get()
        ]);
    }

    public function orderDetail($id)
    {
        return view('admin.order_detail', [
            'order' => Order::findOrFail($id)
        ]);
    }

    public function updateStatus($id)
    {
        $order = Order::findOrFail($id);
        $order->status = request('status');
        $order->save();

        return redirect()->back()->with('success', 'Status atualizado com sucesso!');
    }

    public function clients()
    {
        return view('admin.clients', [
            'clients' => User::all()
        ]);
    }
}
