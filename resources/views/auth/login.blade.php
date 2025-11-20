@extends('layouts.main')

@section('title', 'Login')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Login</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email -->
        <div class="mb-4">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full border px-3 py-2 rounded mt-1">
            @error('email')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-4">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required
                   class="w-full border px-3 py-2 rounded mt-1">
            @error('password')
                <span class="text-red-500 text-sm">{{ $message }}</span>
            @enderror
        </div>

        <!-- Remember -->
        <div class="mb-4 flex items-center">
            <input type="checkbox" name="remember" id="remember" class="mr-2">
            <label for="remember">Lembrar-me</label>
        </div>

        <div>
            <button type="submit" class="bg-[#0a57a2] text-white px-4 py-2 rounded hover:bg-[#084b8a]">
                Entrar
            </button>
        </div>

        <p class="mt-4 text-sm">
            Não tem conta? <a href="{{ route('register') }}" class="text-blue-500">Registrar</a>
        </p>
    </form>
</div>
@endsection
