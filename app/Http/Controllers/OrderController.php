<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'quantidade' => 'required|integer|min:1',
            'servicos' => 'required|array|min:1',
        ]);

        $total = 0;

        $precos = [
            'lavagem_comum' => 100,
            'lavagem_delicada' => 150,
            'lavagem_pesada' => 300,
            'engomagem' => 50,
            'secagem' => 20,
        ];

        foreach ($request->servicos as $servico) {
            $total += $precos[$servico];
        }

        $total *= $request->quantidade;

        Order::create([
            'user_id' => Auth::id(),
            'client_name' => Auth::user()->name,
            'address' => Auth::user()->address ?? 'Não informado',
            'service_type' => implode(', ', $request->servicos),
            'total_price' => $total,
            'status' => 'pending',
            'estimated_time' => now()->addHours(4),
        ]);

        return redirect()->route('dashboard')->with('success', 'Pedido realizado com sucesso!');
    }
}
