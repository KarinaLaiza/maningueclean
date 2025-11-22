<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Painel ManingueClean</title>
    <link href="https://fonts.googleapis.com/css2?family=HK+Grotesk&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'HK Grotesk', sans-serif; background: #f5f5f5; margin:0; }
        header { background:#0a57a2; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
        nav a { color:#fff; margin:0 10px; text-decoration:none; font-weight:bold; }
        main { padding:20px; }
        table { width:100%; border-collapse: collapse; }
        table, th, td { border:1px solid #ddd; }
        th, td { padding:10px; text-align:left; }
        th { background:#1e3f69; color:#fff; }
    </style>
</head>
<body>
<header>
    <div><h1>Painel ManingueClean</h1></div>
    <nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <a href="{{ route('admin.orders') }}">Pedidos</a>
        <a href="{{ route('admin.clients') }}">Clientes</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" style="background:none;border:none;color:#fff;cursor:pointer;">Sair</button>
        </form>
    </nav>
</header>
<main>
    @yield('content')
</main>
</body>
</html>
