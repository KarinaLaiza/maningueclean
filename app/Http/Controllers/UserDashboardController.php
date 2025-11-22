<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller 
{
    public function index()
    {
        // Serviços ativos
        $services = Service::where('active', true)->get();

        // Todos pedidos do usuário
        $orders = Order::where('user_id', Auth::id())
                       ->latest()
                       ->get();

        // Contador de serviços concluídos (para promoções)
        $completedCount = Order::where('user_id', Auth::id())
                               ->where('status', 'completed')
                               ->count();

        // Lista detalhada dos pedidos concluídos (relatório)
        $completedServices = Order::where('user_id', Auth::id())
                                  ->where('status', 'completed')
                                  ->get();

        // Enviar tudo para a view
        return view('user.dashboard', [
            'services' => $services,
            'orders' => $orders,
            'completedCount' => $completedCount,
            'completedServices' => $completedServices,
        ]);
    }
}
