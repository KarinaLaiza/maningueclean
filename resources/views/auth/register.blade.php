@extends('layouts.main')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow-md mt-8">
    <h1 class="text-2xl font-bold mb-4 text-center">Registrar-se</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Nome -->
        <div class="mb-4">
            <label for="name" class="block font-medium">Nome</label>
            <input id="name" class="block mt-1 w-full border rounded px-2 py-1" type="text" name="name" value="{{ old('name') }}" required autofocus>
            @error('name')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="block font-medium">Email</label>
            <input id="email" class="block mt-1 w-full border rounded px-2 py-1" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <!-- Senha -->
        <div class="mb-4">
            <label for="password" class="block font-medium">Senha</label>
            <input id="password" class="block mt-1 w-full border rounded px-2 py-1" type="password" name="password" required>
            @error('password')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <!-- Confirmar Senha -->
        <div class="mb-4">
            <label for="password_confirmation" class="block font-medium">Confirmar Senha</label>
            <input id="password_confirmation" class="block mt-1 w-full border rounded px-2 py-1" type="password" name="password_confirmation" required>
            @error('password_confirmation')<span class="text-red-500 text-sm">{{ $message }}</span>@enderror
        </div>

        <div class="flex justify-between items-center mt-4">
            <a href="{{ route('login') }}" class="underline text-sm text-blue-700 hover:text-blue-900">Já possui conta?</a>
            <button type="submit" class="bg-[#0a57a2] text-white px-4 py-2 rounded hover:bg-[#1995ed]">Registrar</button>
        </div>
    </form>
</div>
@endsection
