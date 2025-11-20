<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão - Maningue Clean</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            display: flex;
            background: #f5f5f5;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #0a57a2;
            height: 100vh;
            color: #fff;
            padding: 20px;
            position: fixed;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 10px;
        }

        .sidebar a:hover {
            background: #1995ed;
        }

        /* Conteúdo */
        .content {
            margin-left: 260px;
            padding: 30px;
            width: 100%;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        table th, table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        table th {
            background: #1995ed;
            color: #fff;
        }

        .btn {
            padding: 6px 12px;
            background: #0a57a2;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn:hover {
            background: #1995ed;
        }
    </style>

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>Maningue Clean</h2>

    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
    <a href="{{ route('admin.orders') }}">Pedidos</a>
    <a href="{{ route('admin.clients') }}">Clientes</a>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn" type="submit" style="margin-top:20px; width:100%;">Sair</button>
    </form>
</div>

<!-- Conteúdo -->
<div class="content">
    @yield('content')
</div>

</body>
</html>
