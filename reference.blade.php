{{-- resources/views/layouts/arka.blade.php --}}
<!DOCTYPE html>
<html lang="sq">
<head>
 <meta charset="utf-8"/>
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('assets/img/apple-icon.png') }}">
 <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
 <title>@yield('title','Fletëdërgesat') — Kastrioti OP</title>

 <link rel="preconnect" href="https://fonts.googleapis.com">
 <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
 <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
 <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

 <style>
 *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

 :root {
 --sidebar-w: 256px;
 --topbar-h: 60px;
 --brand: #1d4ed8;
 --brand-dark: #1e3a8a;
 --brand-light: #dbeafe;
 --sb-bg: #0f172a;
 --sb-hover: #1e293b;
 --sb-active: #1d4ed8;
 --sb-text: #94a3b8;
 --sb-text-hi: #f1f5f9;
 --bg: #f1f5f9;
 --surface: #ffffff;
 --border: #e2e8f0;
 --text: #0f172a;
 --text-muted: #64748b;
 --green: #16a34a; --green-bg: #dcfce7;
 --red: #dc2626; --red-bg: #fee2e2;
 --yellow: #d97706; --yellow-bg: #fef3c7;
 --blue: #2563eb; --blue-bg: #dbeafe;
 --shadow-sm: 0 1px 3px rgba(0,0,0,.07);
 --shadow-md: 0 4px 12px rgba(0,0,0,.10);
 --shadow-lg: 0 10px 30px rgba(0,0,0,.14);
 --radius: 10px; --radius-lg: 14px; --radius-sm: 6px;
 }

 html, body {
 height: 100%;
 font-family: 'Plus Jakarta Sans', sans-serif;
 font-size: 14px; color: var(--text); background: var(--bg);
 -webkit-font-smoothing: antialiased;
 }

 .app-shell { display: flex; height: 100vh; overflow: hidden; }

 .sidebar {
 width: var(--sidebar-w); min-width: var(--sidebar-w);
 background: var(--sb-bg); display: flex; flex-direction: column;
 height: 100vh; overflow-y: auto; overflow-x: hidden;
 transition: transform .25s ease; z-index: 1000; scrollbar-width: none;
 flex-shrink: 0;
 }
 .sidebar::-webkit-scrollbar { display: none; }

 .sidebar-logo {
 display: flex; align-items: center; gap: 10px;
 padding: 18px 16px 16px;
 border-bottom: 1px solid rgba(255,255,255,.07);
 flex-shrink: 0;
 }
 .sidebar-logo-icon {
 width: 36px; height: 36px; border-radius: 8px;
 background: var(--brand); display: flex; align-items: center;
 justify-content: center; color: #fff; font-weight: 800; font-size: 15px; flex-shrink: 0;
 }
 .sidebar-logo-text { font-size: 14px; font-weight: 800; color: #fff; }
 .sidebar-logo-sub { font-size: 11px; color: var(--sb-text); }

 .sidebar-nav { padding: 12px 10px; flex: 1; }
 .sidebar-nav-label {
 font-size: 9.5px; font-weight: 700; letter-spacing: .08em;
 text-transform: uppercase; color: var(--sb-text);
 padding: 0 8px; margin-bottom: 5px; margin-top: 14px;
 }
 .sidebar-nav-label:first-child { margin-top: 0; }

 .nav-link {
 display: flex; align-items: center; gap: 9px;
 padding: 8px 10px; border-radius: 7px;
 color: var(--sb-text); text-decoration: none;
 font-weight: 500; font-size: 13px;
 transition: background .12s, color .12s; margin-bottom: 2px;
 }
 .nav-link:hover { background: var(--sb-hover); color: var(--sb-text-hi); text-decoration: none; }
 .nav-link.active { background: var(--sb-active); color: #fff; }
 .nav-link-icon {
 width: 28px; height: 28px; border-radius: 6px;
 display: flex; align-items: center; justify-content: center;
 font-size: 12px; flex-shrink: 0; background: rgba(255,255,255,.07);
 }
 .nav-link.active .nav-link-icon { background: rgba(255,255,255,.2); }

 .sidebar-footer {
 padding: 12px 10px; border-top: 1px solid rgba(255,255,255,.07); flex-shrink: 0;
 }
 .sidebar-user {
 display: flex; align-items: center; gap: 9px; padding: 6px 8px; margin-bottom: 8px;
 }
 .sidebar-user-av {
 width: 30px; height: 30px; border-radius: 50%;
 background: var(--brand); display: flex; align-items: center;
 justify-content: center; color: #fff; font-weight: 700; font-size: 11px; flex-shrink: 0;
 }
 .sidebar-user-name { font-size: 12.5px; font-weight: 600; color: #fff; line-height: 1.2; }
 .sidebar-user-role { font-size: 10.5px; color: var(--sb-text); }
 .btn-logout {
 display: flex; align-items: center; justify-content: center; gap: 7px;
 width: 100%; padding: 8px 12px;
 background: rgba(239,68,68,.12); border: 1px solid rgba(239,68,68,.22);
 border-radius: 7px; color: #f87171; font-size: 12.5px; font-weight: 600;
 cursor: pointer; transition: background .12s; font-family: inherit;
 }
 .btn-logout:hover { background: rgba(239,68,68,.22); color: #fca5a5; }

 .content-area {
 flex: 1; display: flex; flex-direction: column; min-width: 0; overflow: hidden;
 }

 .topbar {
 height: var(--topbar-h); min-height: var(--topbar-h);
 background: var(--surface); border-bottom: 1px solid var(--border);
 display: flex; align-items: center; padding: 0 20px; gap: 10px;
 z-index: 100; flex-shrink: 0; flex-wrap: nowrap;
 }
 .topbar-title { font-size: 15px; font-weight: 700; color: var(--text); white-space: nowrap; }
 .topbar-sub { font-size: 11px; color: var(--text-muted); margin-top: 1px; }
 .topbar-right {
 margin-left: auto; display: flex; align-items: center; gap: 6px; flex-wrap: wrap;
 }
 .topbar-divider { width: 1px; height: 24px; background: var(--border); flex-shrink: 0; }

 .icon-btn {
 width: 34px; height: 34px; border-radius: 7px; border: 1px solid var(--border);
 background: var(--surface); display: flex; align-items: center; justify-content: center;
 color: var(--text-muted); cursor: pointer; transition: all .12s; flex-shrink: 0;
 }
 .icon-btn:hover { background: var(--bg); color: var(--text); }
 .hamburger { display: none; }

 .page-body { flex: 1; overflow-y: auto; padding: 20px; }

 .card {
 background: var(--surface); border: 1px solid var(--border);
 border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);
 }
 .card-header {
 padding: 14px 18px; border-bottom: 1px solid var(--border);
 display: flex; align-items: center; justify-content: space-between;
 gap: 10px; flex-wrap: wrap;
 }
 .card-title { font-size: 14px; font-weight: 700; color: var(--text); }
 .card-sub { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }
 .card-body { padding: 18px; }

 .btn {
 display: inline-flex; align-items: center; gap: 6px;
 padding: 8px 14px; border-radius: 7px;
 font-size: 13px; font-weight: 600; font-family: inherit;
 border: none; cursor: pointer; transition: all .12s;
 text-decoration: none; line-height: 1.4; white-space: nowrap; flex-shrink: 0;
 }
 .btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-md); text-decoration: none; }
 .btn:active { transform: none; box-shadow: none; }
 .btn-primary { background: var(--brand); color: #fff; }
 .btn-primary:hover { background: #1e40af; color: #fff; }
 .btn-success { background: var(--green); color: #fff; }
 .btn-success:hover { background: #15803d; color: #fff; }
 .btn-danger { background: var(--red); color: #fff; }
 .btn-danger:hover { background: #b91c1c; color: #fff; }
 .btn-warning { background: var(--yellow); color: #fff; }
 .btn-warning:hover { background: #b45309; color: #fff; }
 .btn-secondary { background: var(--bg); color: var(--text); border: 1.5px solid var(--border); }
 .btn-secondary:hover { background: #e2e8f0; }
 .btn-ghost { background: transparent; color: var(--text-muted); border: 1.5px solid var(--border); }
 .btn-ghost:hover { background: var(--bg); color: var(--text); }
 .btn-sm { padding: 5px 11px; font-size: 12px; }
 .btn-lg { padding: 10px 20px; font-size: 14px; }
 .btn-icon { padding: 6px; width: 30px; height: 30px; justify-content: center; }

 .data-table { width: 100%; border-collapse: collapse; }
 .data-table thead th {
 padding: 9px 14px; font-size: 10.5px; font-weight: 700;
 letter-spacing: .05em; text-transform: uppercase;
 color: var(--text-muted); background: #f8fafc;
 border-bottom: 1px solid var(--border); white-space: nowrap;
 }
 .data-table tbody tr {
 border-bottom: 1px solid var(--border); transition: background .1s;
 }
 .data-table tbody tr:last-child { border-bottom: none; }
 .data-table tbody tr:hover { background: #f8fafc; }
 .data-table tbody td { padding: 11px 14px; font-size: 13px; color: var(--text); vertical-align: middle; }

 .badge {
 display: inline-flex; align-items: center; gap: 3px;
 padding: 2px 8px; border-radius: 20px; font-size: 11px; font-weight: 700;
 }
 .badge-green { background: var(--green-bg); color: var(--green); }
 .badge-red { background: var(--red-bg); color: var(--red); }
 .badge-yellow { background: var(--yellow-bg); color: var(--yellow); }
 .badge-blue { background: var(--blue-bg); color: var(--blue); }
 .badge-gray { background: #f1f5f9; color: #475569; }

 .form-group { margin-bottom: 14px; }
 .form-label { display: block; font-size: 12.5px; font-weight: 600; color: var(--text); margin-bottom: 5px; }
 .form-control {
 width: 100%; padding: 8px 11px;
 border: 1.5px solid var(--border); border-radius: 7px;
 font-size: 13px; font-family: inherit; color: var(--text);
 background: var(--surface); transition: border-color .12s, box-shadow .12s; outline: none;
 }
 .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(29,78,216,.1); }
 .form-control.is-invalid { border-color: var(--red); }
 .invalid-feedback { font-size: 11.5px; color: var(--red); margin-top: 4px; }
 textarea.form-control { resize: vertical; min-height: 72px; }
 select.form-control {
 appearance: none;
 background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.5'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
 background-repeat: no-repeat; background-position: right 10px center; padding-right: 30px;
 }

 .stat-card {
 background: var(--surface); border: 1px solid var(--border);
 border-radius: var(--radius-lg); padding: 16px 18px; box-shadow: var(--shadow-sm);
 }
 .stat-icon {
 width: 40px; height: 40px; border-radius: 10px;
 display: flex; align-items: center; justify-content: center;
 font-size: 16px; color: #fff; margin-bottom: 10px;
 }
 .stat-value { font-size: 22px; font-weight: 800; color: var(--text); line-height: 1; }
 .stat-label { font-size: 11.5px; font-weight: 600; color: var(--text-muted); margin-top: 4px; }
 .stat-trend { display: inline-flex; align-items: center; gap: 3px;
 font-size: 11.5px; font-weight: 700; margin-top: 5px; }
 .trend-up { color: var(--green); }
 .trend-down { color: var(--red); }

 .alert {
 display: flex; align-items: center; gap: 10px;
 padding: 11px 14px; border-radius: 7px;
 font-size: 13px; font-weight: 500; margin-bottom: 18px;
 }
 .alert-success { background: var(--green-bg); color: var(--green); border: 1px solid #bbf7d0; }
 .alert-error { background: var(--red-bg); color: var(--red); border: 1px solid #fecaca; }
 .alert-warning { background: var(--yellow-bg);color: var(--yellow);border: 1px solid #fde68a; }
 .alert-close {
 margin-left: auto; background: none; border: none; cursor: pointer;
 opacity: .6; font-size: 16px; color: inherit; padding: 0; line-height: 1;
 }

 .page-header {
 display: flex; align-items: flex-start; justify-content: space-between;
 flex-wrap: wrap; gap: 10px; margin-bottom: 18px;
 }
 .page-header-title { font-size: 19px; font-weight: 800; color: var(--text); }
 .page-header-sub { font-size: 12.5px; color: var(--text-muted); margin-top: 3px; }

 .grid { display: grid; gap: 14px; }
 .grid-2 { grid-template-columns: repeat(2,1fr); }
 .grid-3 { grid-template-columns: repeat(3,1fr); }
 .grid-4 { grid-template-columns: repeat(4,1fr); }

 .search-wrap { position: relative; }
 .search-wrap i {
 position: absolute; left: 10px; top: 50%; transform: translateY(-50%);
 color: var(--text-muted); font-size: 12px; pointer-events: none;
 }
 .search-wrap .form-control { padding-left: 30px; }

 .flex { display: flex; } .items-center { align-items: center; }
 .justify-between { justify-content: space-between; }
 .gap-2 { gap: 8px; } .gap-3 { gap: 12px; }
 .mt-4 { margin-top: 14px; } .mt-6 { margin-top: 20px; }
 .mb-4 { margin-bottom: 14px; } .mb-6 { margin-bottom: 20px; }
 .text-muted { color: var(--text-muted); }
 .text-sm { font-size: 12px; } .font-bold { font-weight: 700; }
 .w-full { width: 100%; }

 @media (max-width: 1024px) {
 :root { --sidebar-w: 230px; }
 .grid-4 { grid-template-columns: repeat(2,1fr); }
 .topbar { padding: 0 16px; }
 .page-body { padding: 16px; }
 }

 @media (max-width: 768px) {
 .sidebar {
 position: fixed; left: 0; top: 0;
 transform: translateX(-100%);
 box-shadow: var(--shadow-lg);
 }
 .sidebar.open { transform: translateX(0); }
 .hamburger { display: flex !important; }
 .page-body { padding: 14px; }
 .grid-4 { grid-template-columns: repeat(2,1fr); }
 .grid-3 { grid-template-columns: repeat(2,1fr); }
 .grid-2 { grid-template-columns: 1fr; }
 .topbar { padding: 0 14px; gap: 8px; }
 .topbar-right { gap: 4px; }
 .page-header { flex-direction: column; align-items: stretch; }
 .page-header > div:last-child { flex-wrap: wrap; }
 .search-wrap .form-control { width: 100% !important; }
 .card-header { flex-direction: column; align-items: flex-start; }
 .card-header > *:last-child { width: 100%; }
 }

 @media (max-width: 480px) {
 .grid-4, .grid-3, .grid-2 { grid-template-columns: 1fr; }
 .stat-card { padding: 12px 14px; }
 .stat-value { font-size: 19px; }
 .topbar-title { font-size: 13px; }
 .page-header-title { font-size: 16px; }
 .btn { padding: 7px 12px; font-size: 12px; }
 .btn-lg { padding: 9px 16px; font-size: 13px; }
 .data-table tbody td, .data-table thead th { padding: 8px 10px; font-size: 12px; }
 .page-body { padding: 10px; }
 .card-header { padding: 12px 14px; }
 .card-body { padding: 14px; }
 }

 @media (max-width: 768px) {
 .hide-mobile { display: none !important; }
 }
 @media (max-width: 480px) {
 .hide-xs { display: none !important; }
 }

 .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
 .action-row { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
 </style>

 @stack('styles')
</head>

<body>
<div class="app-shell">
 <aside class="sidebar" id="sidebar">

 <div class="sidebar-logo">
 <div class="sidebar-logo-icon">
 <i class="fa fa-file-alt"></i>
 </div>
 <div>
 <div class="sidebar-logo-text">Fletëdërgesat</div>
 <div class="sidebar-logo-sub">Shitja e Zallit</div>
 </div>
 </div>

 <nav class="sidebar-nav">

 <div class="sidebar-nav-label">Kryesore</div>

 <a href="{{ route('dashboard') }}"
 class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
 <span class="nav-link-icon"><i class="fa fa-home"></i></span>
 <span class="nav-link-text">Paneli Kryesor</span>
 </a>

 <a href="{{ route('arka.index') }}"
 class="nav-link {{ request()->routeIs('arka.index') ? 'active' : '' }}">
 <span class="nav-link-icon"><i class="fa fa-file-alt"></i></span>
 <span class="nav-link-text">Fletëdërgesat</span>
 </a>

 <div class="sidebar-nav-label">Klientët</div>

 <a href="{{ route('arka.historia-klienteve') }}"
 class="nav-link {{ request()->routeIs('arka.historia-klienteve') || request()->routeIs('arka.historia-klientit') ? 'active' : '' }}">
 <span class="nav-link-icon"><i class="fa fa-users"></i></span>
 <span class="nav-link-text">Historia e Klientëve</span>
 </a>

 <div class="sidebar-nav-label">Financiar</div>

 <a href="{{ route('arka.arka-kryesore') }}"
 class="nav-link {{ request()->routeIs('arka.arka-kryesore') ? 'active' : '' }}">
 <span class="nav-link-icon"><i class="fa fa-wallet"></i></span>
 <span class="nav-link-text">Arka Kryesore</span>
 </a>

 <a href="{{ route('arka.te-gjitha-transaksionet') }}"
 class="nav-link {{ request()->routeIs('arka.te-gjitha-transaksionet') ? 'active' : '' }}">
 <span class="nav-link-icon"><i class="fa fa-list-alt"></i></span>
 <span class="nav-link-text">Të Gjitha Tx</span>
 </a>

 @if(Route::has('arka.transfers.all'))
 <a href="{{ route('arka.transfers.all') }}"
 class="nav-link {{ request()->routeIs('arka.transfers.all') ? 'active' : '' }}">
 <span class="nav-link-icon"><i class="fa fa-exchange-alt"></i></span>
 <span class="nav-link-text">Transferimet</span>
 </a>
 <a href="{{ route('arka.produktet-raport') }}"
 class="nav-link {{ request()->routeIs('arka.produktet-raport') ? 'active' : '' }}">
 <span class="nav-link-icon"><i class="fa fa-box"></i></span>
 <span class="nav-link-text">Raporti Produkteve</span>
</a>
 @endif

 </nav>

 <div class="sidebar-footer">
 @auth
 <div class="sidebar-user">
 <div class="sidebar-user-av">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
 <div>
 <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
 <div class="sidebar-user-role">{{ Auth::user()->email }}</div>
 </div>
 </div>
 <form method="POST" action="{{ route('logout') }}">
 @csrf
 <button type="submit" class="btn-logout">
 <i class="fa fa-sign-out-alt"></i> Dil (Logout)
 </button>
 </form>
 @endauth
 </div>

 </aside>

 <div class="content-area">

 <header class="topbar">
 <button class="icon-btn hamburger" id="hamburgerBtn">
 <i class="fa fa-bars"></i>
 </button>
 <div style="min-width:0;">
 <div class="topbar-title">@yield('page-title','Paneli Kryesor')</div>
 <div class="topbar-sub hide-mobile">Fletëdërgesat / @yield('breadcrumb','Paneli')</div>
 </div>
 <div class="topbar-right">
 @yield('topbar-actions')
 <div class="topbar-divider hide-mobile"></div>
 @auth
 <div style="position:relative;">
 <button onclick="toggleUD()" id="udBtn"
 style="display:flex;align-items:center;gap:7px;background:none;
 border:1px solid var(--border);border-radius:7px;
 padding:5px 10px 5px 6px;cursor:pointer;font-family:inherit;white-space:nowrap;">
 <div style="width:26px;height:26px;border-radius:50%;background:var(--brand);flex-shrink:0;
 display:flex;align-items:center;justify-content:center;
 color:#fff;font-weight:700;font-size:11px;">
 {{ strtoupper(substr(Auth::user()->name,0,1)) }}
 </div>
 <span class="hide-mobile" style="font-size:12.5px;font-weight:600;color:var(--text);">
 {{ Auth::user()->name }}
 </span>
 <i class="fa fa-chevron-down hide-mobile" style="font-size:9px;color:var(--text-muted);"></i>
 </button>
 <div id="ud" style="display:none;position:absolute;right:0;top:calc(100% + 6px);
 background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);
 box-shadow:var(--shadow-lg);min-width:190px;z-index:9999;overflow:hidden;">
 <div style="padding:12px 14px;border-bottom:1px solid var(--border);">
 <div style="font-size:13px;font-weight:700;">{{ Auth::user()->name }}</div>
 <div style="font-size:11px;color:var(--text-muted);">{{ Auth::user()->email }}</div>
 </div>
 <div style="padding:6px;">
 <form method="POST" action="{{ route('logout') }}">@csrf
 <button type="submit"
 style="width:100%;padding:8px 10px;background:none;border:none;border-radius:6px;
 text-align:left;font-size:13px;font-weight:600;color:var(--red);
 cursor:pointer;display:flex;align-items:center;gap:8px;font-family:inherit;">
 <i class="fa fa-sign-out-alt"></i> Dil (Logout)
 </button>
 </form>
 </div>
 </div>
 </div>
 @endauth
 </div>
 </header>

 <main class="page-body">
 @if(session('success'))
 <div class="alert alert-success" id="flashMsg">
 <i class="fa fa-check-circle"></i><span>{{ session('success') }}</span>
 <button class="alert-close" onclick="this.closest('.alert').remove()">&times;</button>
 </div>
 @endif
 @if(session('error'))
 <div class="alert alert-error" id="flashMsg">
 <i class="fa fa-exclamation-circle"></i><span>{{ session('error') }}</span>
 <button class="alert-close" onclick="this.closest('.alert').remove()">&times;</button>
 </div>
 @endif
 @if($errors->any())
 <div class="alert alert-error">
 <i class="fa fa-exclamation-circle"></i>
 <div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
 <button class="alert-close" onclick="this.closest('.alert').remove()">&times;</button>
 </div>
 @endif
 @yield('content')
 </main>
 </div>
</div>

<div id="sbOverlay" onclick="closeSB()"
 style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;"></div>

<script>
 function toggleUD(){const d=document.getElementById('ud');d.style.display=d.style.display==='none'?'block':'none';}
 document.addEventListener('click',e=>{if(!document.getElementById('udBtn')?.contains(e.target))document.getElementById('ud')&&(document.getElementById('ud').style.display='none');});
 document.getElementById('hamburgerBtn')?.addEventListener('click',()=>{
 document.querySelector('.sidebar').classList.add('open');
 document.getElementById('sbOverlay').style.display='block';
 });
 function closeSB(){document.querySelector('.sidebar').classList.remove('open');document.getElementById('sbOverlay').style.display='none';}
 setTimeout(()=>document.getElementById('flashMsg')?.remove(),4000);
</script>

@stack('scripts')
</body>
</html>