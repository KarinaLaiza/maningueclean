<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Mostrar dashboard do admin
     */
    public function dashboard()
    {
        // Verifica se o admin passou pela verificação de código
        if (!session('admin_verified')) {
            return redirect()->route('admin.verify');
        }

        // Aqui você carrega os dados do dashboard
        return view('admin.dashboard');
    }

    /**
     * Mostrar formulário de verificação de código
     */
    public function showVerifyForm(Request $request)
    {
        // Gerar código aleatório e salvar na sessão (ou enviar por e-mail/SMS)
        $this->sendCode();

        return view('admin.verify');
    }

    /**
     * Gera e envia o código para o admin
     */
    private function sendCode()
    {
        $code = rand(100000, 999999); // código de 6 dígitos
        session(['admin_code' => $code]);

        // Aqui você pode enviar por e-mail ou SMS
        // Para teste, vamos apenas logar
        \Log::info("Código do admin: $code");
    }

    /**
     * Checar se o código inserido está correto
     */
    public function checkCode(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $code = session('admin_code');

        if ($request->code == $code) {
            session(['admin_verified' => true]);
            session()->forget('admin_code'); // remove o código antigo

            return redirect()->route('admin.dashboard')->with('success', 'Código verificado com sucesso!');
        }

        return back()->withErrors(['code' => 'Código incorreto, tente novamente.']);
    }

    /**
     * Exemplo: lista de pedidos
     */
    public function orders()
    {
        // Somente admins verificados conseguem acessar
        if (!session('admin_verified')) {
            return redirect()->route('admin.verify');
        }

        // Aqui você pode buscar os pedidos
        return view('admin.orders');
    }

    public function orderDetail($id)
    {
        if (!session('admin_verified')) {
            return redirect()->route('admin.verify');
        }

        // Buscar detalhes do pedido $id
        return view('admin.order_detail', compact('id'));
    }

    public function updateStatus(Request $request, $id)
    {
        if (!session('admin_verified')) {
            return redirect()->route('admin.verify');
        }

        // Atualizar status do pedido $id
        return back()->with('success', 'Status atualizado!');
    }
}
