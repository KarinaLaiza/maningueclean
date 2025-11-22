<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ManingueClean</title>
    <link href="https://fonts.googleapis.com/css2?family=HK+Grotesk&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

        section { 
    padding: 50px 30px; 
    margin-bottom: 30px; 
    border-bottom:1px solid #eee; 
}
        h1,h2 { color:#1e3f69; margin-bottom:30px; }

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

.service-grid {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

/* Cada card */
.service-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 15px;
    background-color: #f9f9f9;
    transition: box-shadow 0.3s, transform 0.3s;
}

.service-card:hover {
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    transform: translateY(-3px);
}

/* Conteúdo interno do card */
.service-content {
    display: flex;
    align-items: center;
    gap: 15px;
}

/* Imagem do serviço */
.service-img {
    flex-shrink: 0;
    width: 100px;
    height: 100px;
    overflow: hidden;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.service-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Texto do serviço */
.service-text h3 {
    margin-bottom: 10px;
    color: #1e3f69;
}

.service-text p {
    margin-bottom: 8px;
}

/* Botão */
.service-text a.btn {
    display: inline-block;
    margin-top: 5px;
    padding: 8px 15px;
    background-color: #0a57a2;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s;
}

.service-text a.btn:hover {
    background-color: #1995ed;
}

/* Responsivo */
@media (max-width:768px){
    .service-content {
        flex-direction: column;
        text-align: center;
    }

    .service-img {
        width: 150px;
        height: 150px;
        margin-bottom: 10px;
    }
}

#sobre {
    position: relative;
    background: 
        linear-gradient(rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.8)), /* camada branca semi-transparente */
        url('{{ asset("imagens/pexels-ekaterina-belinskaya-4700613.jpg") }}') center/cover no-repeat; /* imagem de fundo */
    padding: 80px 30px;
    border-bottom: 1px solid #eee;
    color: #000;
}

#contacto i {
    margin-right: 10px;
    color: #0a57a2;
}

/* Botões de Login e Registrar */
.login-btn, .register-btn {
    display: inline-block;
    padding: 6px 14px;
    margin-left: 5px;
    margin-right: 5px;
    border-radius: 5px;
    font-weight: bold;
    text-decoration: none;
    transition: all 0.3s;
}

/* Login - fundo azul escuro */
.login-btn {
    background-color: #0a57a2;
    color: #fff;
    border: 1px solid #0a57a2;
}

.login-btn:hover {
    background-color: #1995ed;
    border-color: #1995ed;
}

/* Registrar - fundo branco com borda azul */
.register-btn {
    background-color: #fff;
    color: #0a57a2;
    border: 1px solid #0a57a2;
}

.register-btn:hover {
    background-color: #0a57a2;
    color: #fff;
}

#sobre h1, #servicos h1, #orcamento h1, h2, #contacto h1 {
    text-align: center;
}

/* Títulos principais das seções */
h1 {
    font-size: 50px; /* tamanho maior */
    font-weight: bold;
    line-height: 1.2; /* ajusta altura da linha para não parecer espaçado demais */
    color: #1e3f69;
    margin-bottom: 22px; /* espaço entre título e descrição */
}

/* Títulos dos cards */
.service-text h3, h2 {
    font-size: 28px; /* um pouco menor que o h2 */
    font-weight: bold;
    margin-bottom: 10px;
    color: #1e3f69;
}

    </style>
</head>
<body>

<header class="bg-[#0a57a2] text-white p-4 flex justify-between items-center">

    <!-- Logo -->
    <div class="logo">
        <a href="{{ url('/') }}">
            <img src="{{ asset('ManingueClean_page-0001.png') }}" alt="Logo" class="h-12">
        </a>
    </div>

    <!-- Navegação -->
    <nav class="flex-1 flex justify-center">
        <a href="{{ route('home') }}#sobre">Sobre Nós</a>
        <a href="{{ route('home') }}#servicos">Serviços</a>
        <a href="{{ route('home') }}#orcamento">Orçamento</a>
        <a href="{{ route('home') }}#contacto">Contacto</a>
    </nav>

    <!-- Área do Usuário -->
    <div style="text-align:right;">

       @guest
    <a href="{{ route('login') }}" class="login-btn">Login</a>
    <a href="{{ route('register') }}" class="register-btn">Registrar</a>

        @else
            <span class="mx-2" style="font-weight:bold;">
                Olá, {{ Auth::user()->name }}
            </span>

            <br>

            <!-- Botão Dashboard -->
            <a href="{{ route('dashboard') }}"
               style="display:inline-block; margin-top:5px; padding:6px 12px; background:#000000; color:#ffffff; border-radius:4px; text-decoration:none; font-weight:bold;">
                Dashboard
            </a>

            <!-- Botão Sair -->
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit"
                    style="padding:6px 12px; background:#c0392b; color:white; border:none; border-radius:4px; cursor:pointer; font-weight:bold;">
                    Sair
                </button>
            </form>
        @endguest

    </div>
</header>

<main>
    <div class="container">
        @yield('content')
    </div>
</main>


<footer>
    &copy; {{ date('Y') }} - Criado por Karina Mapanduque - Direitos Autorais
</footer>

</body>
</html>
