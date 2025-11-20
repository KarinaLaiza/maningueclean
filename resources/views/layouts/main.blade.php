<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ManingueClean</title>
    <link href="https://fonts.googleapis.com/css2?family=HK+Grotesk&display=swap" rel="stylesheet">
    <style>
        /* Reset básico */
        * { margin:0; padding:0; box-sizing:border-box; }

        /* Corpo da página */
        body { 
            font-family: 'HK Grotesk', sans-serif; 
            background:#fff; 
            color:#000; 
            scroll-behavior: smooth;
        }

        /* Header */
        header {
            background:#0a57a2;
            color:#fff;
            padding:15px 30px;
            display:flex;
            align-items:center;
            position:fixed;
            width:100%;
            top:0;
            z-index:999;
        }

        /* Logo */
        header img {
            height:50px;
            margin-right:20px;
        }

        /* Navegação */
        nav {
            display:flex;
            justify-content:center; /* centraliza os links */
            flex:1;
        }
        nav a {
            color:#fff;
            margin:0 15px; /* espaçamento entre links */
            text-decoration:none;
            font-weight:bold;
            transition: color 0.3s;
        }
        nav a:hover { color:#1995ed; }

        /* Botão Login/Registro */
        nav a.login-btn {
            border:1px solid #fff;
            padding:5px 10px;
            border-radius:5px;
        }

        /* Main */
        main { padding-top:100px; }

        /* Seções */
        section { 
            padding:80px 30px; 
            margin-bottom:50px; 
            border-bottom:1px solid #eee; 
        }
        h1,h2 { color:#1e3f69; margin-bottom:20px; }

        /* Serviços */
        .service-card {
            border:1px solid #ddd;
            padding:15px;
            margin-bottom:15px;
            border-radius:8px;
            transition: box-shadow 0.3s;
        }
        .service-card:hover { box-shadow:0 4px 10px rgba(0,0,0,0.2); }

        /* Footer */
        footer {
            background:#1995ed;
            color:#fff;
            text-align:center;
            padding:20px;
        }

        /* Responsivo simples */
        @media (max-width:768px){
            nav { flex-direction:column; }
            nav a { margin:10px 0; }
        }
    </style>
</head>
<body>
<header class="bg-[#0a57a2] text-white p-4 flex justify-between items-center">
    <!-- Logo -->
    <div class="logo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('ManingueClean_page-0001.jpg') }}" alt="Logo" class="h-12">
        </a>
    </div>

    <!-- Navegação -->
    <nav class="flex-1 flex justify-center">
        <a href="{{ route('home') }}#sobre">Sobre Nós</a>
<a href="{{ route('home') }}#servicos">Serviços</a>
<a href="{{ route('home') }}#orcamento">Orçamento</a>
<a href="{{ route('home') }}#contacto">Contacto</a>

    </nav>

    <!-- Botões de Login/Registro -->
    <div>
        @guest
            <a href="{{ route('login') }}" class="mx-2">Login</a>
            <a href="{{ route('register') }}" class="mx-2">Registrar</a>
        @else
            <span class="mx-2">Olá, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="mx-2">Sair</button>
            </form>
        @endguest
    </div>
</header>



<main>
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} - Criado por Karina Mapanduque - Direitos Autorais
</footer>
</body>
</html>
