<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Tareas</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar">
    <div class="nav-left">
        <a href="{{ route('tareas.cards') }}" class="nav-link">Tareas</a>
        @auth
            <a href="{{ route('tareas.index') }}" class="nav-link"> Gestionar Tareas</a>
        @endauth
    </div>
    <div>
        @guest
            <a href="{{ route('login') }}" class="nav-link">Iniciar Sesión</a>
        @else
            <form action="{{ route('logout') }}" class="nav-link" method="POST" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-logout btn-sm">Cerrar Sesion</button>
            </form>
        @endguest
    </div>
</nav>
<div class="container">
    <div class="card">
        <div class="row" style="justify-content:space-between;align-items:center">
            <h2 style="margin:0">CRUD de Tareas</h2>
            <div class="row">
                <a class="btn" href="{{ route('tareas.index') }}">Listado</a>
                <a class="btn btn-primary" href="{{ route('tareas.create') }}">Nueva</a>
            </div>
        </div>

        <hr style="border:none;border-top:1px solid #eee;margin:16px 0">

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        @yield('content')
    </div>
</div>
</body>
</html>