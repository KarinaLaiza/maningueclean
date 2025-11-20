@extends('layouts.admin')

@section('content')

<h1>Lista de Pedidos</h1>

<div class="card">
<table>
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Serviços</th>
        <th>Total</th>
        <th>Status</th>
        <th>Ações</th>
    </tr>

    @foreach ($orders as $order)
    <tr>
        <td>{{ $order->id }}</td>
        <td>{{ $order->client_name }}</td>
        <td>{{ $order->service_type }}</td>
        <td>{{ $order->total_price }} MZN</td>
        <td>{{ $order->status }}</td>
        <td>
            <a class="btn" href="{{ route('admin.order.detail', $order->id) }}">Ver</a>
        </td>
    </tr>
    @endforeach
</table>
</div>

@endsection
