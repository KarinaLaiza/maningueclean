@extends('layouts.main')

@section('title', 'Verificação Admin')

@section('content')
<div style="max-width:400px;margin:50px auto;background:#fff;padding:20px;border-radius:8px;">
    <h2>Verificação do Código de Admin</h2>

    <p>Insira o código que foi enviado para você (verifique o log durante os testes).</p>

    @if ($errors->any())
        <div style="color:red;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('admin.verify.check') }}" method="POST">
        @csrf
        <input type="text" name="code" placeholder="Código de 6 dígitos" style="width:100%;padding:8px;margin-bottom:10px;" required>
        <button type="submit" style="width:100%;padding:10px;background:#0a57a2;color:white;border:none;border-radius:6px;">Verificar Código</button>
    </form>
</div>
@endsection
