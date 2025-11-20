@extends('layouts.admin')

@section('content')

<h1>Bem-vindo ao Sistema de Gestão ManingueClean</h1>
    <p>Escolha um item no menu para começar.</p>

</section>

<div class="card">
    <h3>Total de Pedidos: {{ $totalOrders }}</h3>
</div>

<div class="card">
    <h3>Pedidos Pendentes: {{ $pendingOrders }}</h3>
</div>

<div class="card">
    <h3>Pedidos Concluídos: {{ $completedOrders }}</h3>
</div>

<div class="card">
    <h3>Total de Clientes: {{ $totalClients }}</h3>
</div>

@endsection

