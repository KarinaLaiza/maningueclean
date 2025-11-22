<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller {
    public function dashboard(){
        $totalOrders = Order::count();
        $pending = Order::where('status','pending')->count();
        $accepted = Order::where('status','accepted')->count();
        $monthlyRevenue = Order::whereYear('created_at', now()->year)
                               ->whereMonth('created_at', now()->month)
                               ->sum('total_price');

        return view('admin.dashboard', compact('totalOrders','pending','accepted','monthlyRevenue'));
    }

    public function orders(){
        $orders = Order::latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function orderDetail($id){
        $order = Order::findOrFail($id);
        return view('admin.order_detail', compact('order'));
    }

    public function updateStatus(Request $r, $id){
        $order = Order::findOrFail($id);
        $order->status = $r->status;
        $order->admin_note = $r->admin_note;
        $order->save();

        // notificar user (ex: email, SMS etc.)
        return redirect()->back()->with('success','Status atualizado.');
    }

    // Service management
    public function services(){
        $services = Service::all();
        return view('admin.services', compact('services'));
    }
    public function saveService(Request $r){
        $data = $r->validate([
            'name'=>'required',
            'description'=>'nullable',
            'price_per_kg'=>'nullable|numeric',
            'price_per_piece'=>'nullable|numeric',
            'time_minutes'=>'nullable|integer'
        ]);
        Service::updateOrCreate(['id'=>$r->id], $data);
        return redirect()->back()->with('success','Serviço salvo.');
    }
}
