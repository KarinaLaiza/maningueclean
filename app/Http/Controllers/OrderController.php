<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use PDF;

class OrderController extends Controller {

    /**
     * FORMULÁRIOS
     * ----------------------------------------------------------------
     */

    // Formulário de Cotação
    public function formCotacao() {
        $services = Service::where('active', true)->get();

        return view('order.form', [
            'tipo' => 'cotacao',
            'services' => $services,
        ]);
    }

    // Formulário de Pedido
    public function formPedido() {
        $services = Service::where('active', true)->get();

        return view('order.form', [
            'tipo' => 'pedido',
            'services' => $services,
        ]);
    }



    /**
     * GERAR COTAÇÃO (criando PDF, mas sem criar pedido real)
     * ----------------------------------------------------------------
     */
    public function gerarCotacao(Request $request) {
        $rules = [
            'services' => 'required|array|min:1',
            'nome' => 'required|string',
            'email' => 'required|email',
            'telefone' => 'required|string',
            'quantidade' => 'required|integer|min:1',
        ];

        $v = Validator::make($request->all(), $rules);
        if ($v->fails()) return back()->withErrors($v)->withInput();

        $services = Service::whereIn('id', $request->services)->get();

        // Calcular total
        $total = 0;
        foreach ($services as $s) {
            $total += ($s->price_per_kg ?? $s->price_per_piece);
        }
        $total *= (int)$request->quantidade;

        // Gerar PDF da cotação
        $pdf = \PDF::loadView('pdf.cotacao', [
            'nome' => $request->nome,
            'email' => $request->email,
            'telefone' => $request->telefone,
            'endereco' => $request->endereco,
            'services' => $services,
            'quantidade' => $request->quantidade,
            'total' => $total,
        ]);

        return $pdf->download('cotacao-maningueclean.pdf');
    }



    /**
     * ENVIAR PEDIDO PARA ANÁLISE (admin aprova/recusa)
     * ----------------------------------------------------------------
     */
    public function enviarPedido(Request $request) {
        $rules = [
            'services' => 'required|array|min:1',
            'nome' => 'required|string',
            'email' => 'required|email',
            'telefone' => 'required|string',
            'quantidade' => 'required|integer|min:1',
        ];

        $v = Validator::make($request->all(), $rules);
        if ($v->fails()) return back()->withErrors($v)->withInput();

        // Carregar serviços
        $services = Service::whereIn('id', $request->services)->get();

        $total = 0;
        $servicesArray = [];

        foreach ($services as $s) {
            $price = $s->price_per_kg ?? $s->price_per_piece;
            $total += $price;

            $servicesArray[] = [
                'id' => $s->id,
                'name' => $s->name,
                'price' => $price
            ];
        }

        $total *= (int)$request->quantidade;

        // Criar pedido no banco
        $order = Order::create([
            'user_id' => Auth::id(),
            'client_name' => $request->nome,
            'email' => $request->email,
            'phone' => $request->telefone,
            'address' => $request->endereco ?? 'Não informado',
            'services' => $servicesArray,
            'quantity' => (int)$request->quantidade,
            'total_price' => $total,

            // Status especiais
            'request_type' => 'pedido',
            'admin_status' => 'pending',
            'client_status' => 'waiting',

            'pickup' => (bool)$request->pickup,
            'delivery' => (bool)$request->delivery,
        ]);

        return redirect()->route('dashboard')->with('success','Pedido enviado para análise!');
    }



    /**
     * STORE ORIGINAL DO TEU SISTEMA
     * (mantido exatamente como estava)
     * ----------------------------------------------------------------
     */
    public function store(Request $request) {

        $rules = [
            'services' => 'required|array|min:1',
            'quantity' => 'required|integer|min:1',
            'pickup' => 'sometimes|boolean',
            'delivery' => 'sometimes|boolean',
        ];

        $v = Validator::make($request->all(), $rules);
        if ($v->fails()) return back()->withErrors($v)->withInput();

        $services = Service::whereIn('id', $request->services)->get();

        $total = 0;
        $estimated_minutes = 0;
        $servicesArray = [];

        foreach ($services as $s) {
            $price = $s->price_per_kg ?? $s->price_per_piece ?? 0;
            $total += $price;
            $estimated_minutes += (int)$s->time_minutes;

            $servicesArray[] = [
                'id' => $s->id,
                'name' => $s->name,
                'price' => $price,
                'time_minutes' => $s->time_minutes
            ];
        }

        $total *= (int)$request->quantity;

        Order::create([
            'user_id' => Auth::id(),
            'client_name' => Auth::user()->name,
            'address' => Auth::user()->address ?? $request->address ?? 'Não informado',
            'services' => $servicesArray,
            'quantity' => (int)$request->quantity,
            'total_price' => $total,
            'estimated_minutes' => $estimated_minutes,
            'status' => 'pending',
            'pickup' => (bool)$request->pickup,
            'delivery' => (bool)$request->delivery,
        ]);

        return redirect()->route('dashboard')->with('success','Pedido enviado com sucesso!');

// enviar SMS (Twilio)
$twilioSid = config('services.twilio.sid');
$twilioToken = config('services.twilio.token');
$twilioFrom = config('services.twilio.from');
$client = new \Twilio\Rest\Client($twilioSid, $twilioToken);
$client->messages->create($userPhone, [
  'from' => $twilioFrom,
  'body' => "Pedido #{$order->id} recebido. Tempo estimado: {$order->estimated_minutes} minutos."
]);

}

}
