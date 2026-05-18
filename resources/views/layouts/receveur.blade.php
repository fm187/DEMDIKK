<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Espace Receveur')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root { --vert: #00853F; --jaune: #FDEF42; --rouge: #E31B23; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; min-height: 100vh; }

        /* Navbar */
        .navbar { background: var(--vert); padding: 0 24px; height: 56px; display: flex; align-items: center; justify-content: space-between; }
        .navbar-left { display: flex; align-items: center; gap: 12px; }
        .navbar-left img { height: 34px; }
        .navbar-brand { color: white; font-size: 15px; font-weight: 600; }
        .navbar-right { display: flex; align-items: center; gap: 16px; }
        .navbar-user { color: rgba(255,255,255,0.85); font-size: 13px; }
        .navbar-right form button { background: rgba(255,255,255,0.15); color: white; border: none; padding: 6px 14px; border-radius: 6px; cursor: pointer; font-size: 13px; }

        /* Tricolor */
        .tricolor { height: 4px; background: linear-gradient(to right, var(--vert) 33.3%, var(--jaune) 33.3%, var(--jaune) 66.6%, var(--rouge) 66.6%); }

        /* Nav tabs */
        .nav-tabs { background: white; border-bottom: 1px solid #e5e5e5; padding: 0 24px; display: flex; gap: 4px; }
        .nav-tabs a { padding: 12px 18px; font-size: 13px; text-decoration: none; color: #666; border-bottom: 2px solid transparent; }
        .nav-tabs a.active, .nav-tabs a:hover { color: var(--vert); border-bottom-color: var(--vert); }

        /* Content */
        .content { padding: 24px; max-width: 900px; margin: 0 auto; }

        /* Alerts */
        .alert { padding: 10px 16px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
        .alert-success { background: #E8F5EE; color: var(--vert); border-left: 3px solid var(--vert); }
        .alert-info    { background: #EFF6FF; color: #1D6FA8; border-left: 3px solid #1D6FA8; }

        /* Boutons */
        .btn { padding: 10px 20px; border-radius: 8px; font-size: 14px; font-weight: 500; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-vert  { background: var(--vert); color: white; }
        .btn-rouge { background: var(--rouge); color: white; }

        /* Sections grid */
        .sections-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 24px; }
        .btn-section { width: 100%; padding: 20px; background: white; border: 2px solid var(--vert); border-radius: 10px; cursor: pointer; text-align: center; transition: all .15s; }
        .btn-section:hover { background: var(--vert); color: white; }
        .btn-section .sect-nom { font-size: 15px; font-weight: 600; margin-bottom: 6px; }
        .btn-section .sect-prix { font-size: 20px; font-weight: 700; color: var(--vert); }
        .btn-section:hover .sect-prix { color: white; }

        /* Cards */
        .card { background: white; border-radius: 10px; border: 1px solid #e5e5e5; padding: 20px; margin-bottom: 16px; }
        .card-title { font-size: 14px; font-weight: 600; margin-bottom: 14px; color: #333; }

        /* Table */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: var(--vert); color: white; padding: 9px 14px; text-align: left; }
        td { padding: 9px 14px; border-bottom: 1px solid #f0f0f0; }

        /* Stats */
        .stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 20px; }
        .stat-card { background: white; border-radius: 8px; padding: 14px 18px; border: 1px solid #e5e5e5; }
        .stat-label { font-size: 11px; color: #888; margin-bottom: 4px; }
        .stat-value { font-size: 20px; font-weight: 600; }

        /* Formulaires */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; }
        .form-group input { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; }
        .form-group input:focus { border-color: var(--vert); outline: none; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="navbar-left">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.style.display='none'">
        <span class="navbar-brand">DEMDIKK</span>
    </div>
    <div class="navbar-right">
        <span class="navbar-user"> {{ auth()->user()->name }}</span>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit"> <i class="fas fa-sign-out-alt"></i>Déconnexion</button>
        </form>
    </div>
</nav>
<div class="tricolor"></div>

<div class="nav-tabs">
    <a href="/receveur/ticket" class="{{ request()->is('receveur/ticket*') ? 'active' : '' }}"> Vendre ticket</a>
    <a href="/receveur/journal" class="{{ request()->is('receveur/journal*') ? 'active' : '' }}"> Mon journal</a>
</div>

<div class="content">
    @if(session('success'))
        <div class="alert alert-success"> {{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif
    @yield('content')
</div>
</body>
</html>