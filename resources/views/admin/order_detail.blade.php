@extends('layouts.admin')

@section('content')

<h1>Detalhes do Pedido</h1>

<div class="card">
    <p><strong>Cliente:</strong> {{ $order->client_name }}</p>
    <p><strong>Serviços:</strong> {{ $order->service_type }}</p>
    <p><strong>Total:</strong> {{ $order->total_price }} MZN</p>
    <p><strong>Status atual:</strong> {{ $order->status }}</p>

    <form action="{{ route('admin.order.update', $order->id) }}" method="POST">
        @csrf

        <label>Atualizar Status:</label><br>
        <select name="status">
            <option value="pending">Pendente</option>
            <option value="processing">Em processamento</option>
            <option value="completed">Concluído</option>
        </select>

        <button class="btn" type="submit">Atualizar</button>
    </form>
</div>

@endsection
