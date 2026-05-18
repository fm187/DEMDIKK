<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin — DEMDIKK')</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --vert:  #00853F;
            --jaune: #FDEF42;
            --rouge: #E31B23;
        }
        body { font-family: Arial, sans-serif; display: flex; min-height: 100vh; background: #f5f5f5; }

        /* Sidebar */
        .sidebar { width: 240px; background: var(--vert); color: white; display: flex; flex-direction: column; flex-shrink: 0; }
        .sidebar-logo { padding: 20px 16px; border-bottom: 1px solid rgba(255,255,255,0.15); display: flex; align-items: center; gap: 10px; }
        .sidebar-logo img { height: 36px; }
        .sidebar-logo span { font-size: 15px; font-weight: 600; }
        .sidebar-menu { padding: 16px 0; flex: 1; }
        .sidebar-menu a { display: flex; align-items: center; gap: 10px; padding: 11px 20px; color: rgba(255,255,255,0.85); text-decoration: none; font-size: 14px; transition: all .15s; }
        .sidebar-menu a:hover, .sidebar-menu a.active { background: rgba(255,255,255,0.15); color: white; }
        .sidebar-menu .menu-label { font-size: 10px; text-transform: uppercase; letter-spacing: .08em; color: rgba(255,255,255,0.5); padding: 12px 20px 4px; }
        .sidebar-footer { padding: 16px; border-top: 1px solid rgba(255,255,255,0.15); }
        .sidebar-footer form button { width: 100%; padding: 8px; background: rgba(255,255,255,0.15); color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; }

        /* Main */
        .main { flex: 1; display: flex; flex-direction: column; overflow: hidden; }
        .topbar { background: white; padding: 14px 24px; border-bottom: 1px solid #e5e5e5; display: flex; justify-content: space-between; align-items: center; }
        .topbar-title { font-size: 16px; font-weight: 600; color: #1a1a1a; }
        .topbar-user { font-size: 13px; color: #666; }
        .content { padding: 24px; flex: 1; overflow-y: auto; }

        /* Cards */
        .card { background: white; border-radius: 10px; border: 1px solid #e5e5e5; padding: 20px; margin-bottom: 20px; }
        .card-title { font-size: 15px; font-weight: 600; margin-bottom: 16px; color: #1a1a1a; }

        /* Boutons */
        .btn { padding: 8px 18px; border-radius: 6px; font-size: 13px; font-weight: 500; cursor: pointer; border: none; text-decoration: none; display: inline-block; }
        .btn-vert  { background: var(--vert); color: white; }
        .btn-rouge { background: var(--rouge); color: white; }
        .btn-outline { background: transparent; border: 1px solid #ccc; color: #555; }

        /* Table */
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: var(--vert); color: white; padding: 10px 14px; text-align: left; }
        td { padding: 10px 14px; border-bottom: 1px solid #f0f0f0; color: #333; }
        tr:hover td { background: #f9f9f9; }

        /* Alertes */
        .alert { padding: 10px 16px; border-radius: 6px; font-size: 13px; margin-bottom: 16px; }
        .alert-success { background: #E8F5EE; color: var(--vert); border-left: 3px solid var(--vert); }
        .alert-error   { background: #FDECEA; color: var(--rouge); border-left: 3px solid var(--rouge); }

        /* Formulaires */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 500; margin-bottom: 6px; color: #333; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 9px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; outline: none; }
        .form-group input:focus, .form-group select:focus { border-color: var(--vert); }
        .error-msg { font-size: 11px; color: var(--rouge); margin-top: 4px; }

        /* KPI cards */
        .kpi-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin-bottom: 24px; }
        .kpi-card { background: white; border-radius: 10px; padding: 16px 20px; border: 1px solid #e5e5e5; }
        .kpi-card .kpi-label { font-size: 11px; color: #888; margin-bottom: 6px; }
        .kpi-card .kpi-value { font-size: 22px; font-weight: 600; }

        /* Stripe tricolore */
        .tricolor { height: 4px; background: linear-gradient(to right, var(--vert) 33.3%, var(--jaune) 33.3%, var(--jaune) 66.6%, var(--rouge) 66.6%); }
    </style>
</head>
<body>

<!-- Sidebar -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" onerror="this.style.display='none'">
        <span><i class="fas fa-bus"></i>DEMDIKK</span>
    </div>
    <nav class="sidebar-menu">
        <div class="menu-label">Général</div>
        <a href="/admin/dashboard" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
             <i class="fas fa-chart-bar"></i> Dashboard
        </a>
        <div class="menu-label">Gestion</div>
        <a href="/admin/vehicules" class="{{ request()->is('admin/vehicules*') ? 'active' : '' }}">
             <i class="fas fa-bus"></i> Véhicules
        </a>
        <a href="/admin/lignes" class="{{ request()->is('admin/lignes*') ? 'active' : '' }}">
             <i class="fas fa-road"></i> Lignes
        </a>
        <a href="/admin/sections" class="{{ request()->is('admin/sections*') ? 'active' : '' }}">
             <i class="fas fa-money-bill-1"></i> Sections
        </a>
        <div class="menu-label">Utilisateurs</div>
        <a href="/admin/receveurs" class="{{ request()->is('admin/receveurs*') ? 'active' : '' }}">
             <i class="fas fa-user"></i> Receveurs
        </a>
        <a href="/admin/rapports" class="{{ request()->is('admin/rapports*') ? 'active' : '' }}">
    <i class="fas fa-chart-bar"></i> Rapports
</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="/logout">
            @csrf
            <button type="submit"> <i class="fas fa-sign-out-alt"></i> Déconnexion</button>
        </form>
    </div>
</aside>

<!-- Main -->
<main class="main">
    <div class="tricolor"></div>
    <div class="topbar">
        <div class="topbar-title">@yield('title', 'Dashboard')</div>
        <div class="topbar-user"> {{ auth()->user()->name }}</div>
    </div>
    <div class="content">
        @if(session('success'))
            <div class="alert alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">✗ {{ session('error') }}</div>
        @endif
        @yield('content')
    </div>
</main>

</body>
</html>