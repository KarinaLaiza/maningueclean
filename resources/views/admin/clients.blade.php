@extends('layouts.admin')

@section('content')

<h1>Clientes</h1>

<div class="card">
<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Email</th>
    </tr>

    @foreach ($clients as $client)
    <tr>
        <td>{{ $client->id }}</td>
        <td>{{ $client->name }}</td>
        <td>{{ $client->email }}</td>
    </tr>
    @endforeach
</table>
</div>

@endsection
