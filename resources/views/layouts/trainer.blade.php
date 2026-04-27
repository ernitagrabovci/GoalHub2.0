<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Trajner') — GoalHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak]{display:none!important;}
        *{box-sizing:border-box;margin:0;padding:0;}
        html{-webkit-font-smoothing:antialiased;}
        body{font-family:-apple-system,BlinkMacSystemFont,'Inter','Segoe UI',sans-serif;font-size:13px;background:#f4f5f7;color:#111827;line-height:1.5;}
        :root{
            --green:#1a9e5c;--green-dark:#0d6b3e;--green-light:#ecfdf5;--green-mid:#d1fae5;
            --blue:#185fa5;--blue-light:#eff6ff;--red:#dc2626;--red-light:#fef2f2;
            --orange:#d97706;--orange-light:#fffbeb;--purple:#534ab7;--purple-light:#f0f0ff;
            --gray-50:#f9fafb;--gray-100:#f3f4f6;--gray-200:#e5e7eb;--gray-300:#d1d5db;
            --gray-400:#9ca3af;--gray-500:#6b7280;--gray-600:#4b5563;--gray-700:#374151;--gray-900:#111827;
            --shadow-xs:0 1px 2px rgba(0,0,0,.05);
            --shadow-sm:0 1px 3px rgba(0,0,0,.08),0 1px 2px rgba(0,0,0,.04);
            --shadow-md:0 4px 6px rgba(0,0,0,.07),0 2px 4px rgba(0,0,0,.04);
            --shadow-lg:0 10px 15px rgba(0,0,0,.08),0 4px 6px rgba(0,0,0,.04);
            --shadow-xl:0 20px 25px rgba(0,0,0,.1),0 10px 10px rgba(0,0,0,.04);
            --radius-sm:6px;--radius:8px;--radius-md:10px;--radius-lg:12px;
        }
        .topnav{background:#fff;border-bottom:1px solid var(--gray-200);padding:0 20px;display:flex;align-items:center;gap:2px;height:52px;position:sticky;top:0;z-index:200;box-shadow:var(--shadow-xs);}
        .logo{font-size:15px;font-weight:700;color:var(--gray-900);display:flex;align-items:center;gap:8px;margin-right:16px;flex-shrink:0;text-decoration:none;letter-spacing:-.3px;}
        .logo-box{width:28px;height:28px;background:linear-gradient(135deg,#1a9e5c,#0d6b3e);border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 4px rgba(26,158,92,.3);}
        .logo-box svg{width:15px;height:15px;}
        .role-badge{padding:3px 10px;border-radius:20px;font-size:10.5px;font-weight:600;background:var(--green-light);color:var(--green-dark);border:1px solid var(--green-mid);flex-shrink:0;margin-right:8px;}
        .ntab{padding:5px 11px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:500;color:var(--gray-500);cursor:pointer;border:none;background:none;white-space:nowrap;transition:all .15s;text-decoration:none;display:inline-flex;align-items:center;position:relative;}
        .ntab:hover{background:var(--gray-100);color:var(--gray-700);}
        .ntab.act{background:var(--green-light);color:var(--green);font-weight:600;}
        .ntab.act::after{content:'';position:absolute;bottom:-13px;left:50%;transform:translateX(-50%);width:24px;height:2px;background:var(--green);border-radius:2px 2px 0 0;}
        .nav-right{margin-left:auto;display:flex;align-items:center;gap:6px;flex-shrink:0;}
        .av-nav{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,var(--green-light),var(--green-mid));color:var(--green-dark);font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid var(--green-mid);cursor:pointer;flex-shrink:0;text-decoration:none;transition:box-shadow .15s;}
        .av-nav:hover{box-shadow:0 0 0 3px var(--green-mid);}
        .layout{display:grid;grid-template-columns:200px 1fr;min-height:calc(100vh - 52px);}
        .sidebar{background:#fff;border-right:1px solid var(--gray-200);padding:12px 10px;display:flex;flex-direction:column;position:sticky;top:52px;height:calc(100vh - 52px);overflow-y:auto;}
        .sidebar::-webkit-scrollbar{width:3px;}
        .sidebar::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:10px;}
        .club-block{display:flex;align-items:center;gap:9px;padding:10px 10px 12px;margin-bottom:6px;border-bottom:1px solid var(--gray-100);}
        .club-logo{width:34px;height:34px;border-radius:var(--radius-sm);background:linear-gradient(135deg,var(--green-light),var(--green-mid));border:1px solid var(--green-mid);display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:var(--green-dark);flex-shrink:0;}
        .club-name{font-size:12px;font-weight:700;color:var(--gray-900);}
        .module-label{font-size:10px;color:var(--gray-400);margin-top:1px;}
        .shead{font-size:9.5px;font-weight:600;color:var(--gray-400);text-transform:uppercase;letter-spacing:.08em;padding:8px 10px 4px;margin-top:6px;}
        .sitem{display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:var(--radius-sm);font-size:12.5px;color:var(--gray-500);cursor:pointer;border:none;background:none;width:100%;text-align:left;transition:all .14s;text-decoration:none;position:relative;}
        .sitem:hover{background:var(--gray-50);color:var(--gray-700);}
        .sitem.act{background:var(--green-light);color:var(--green);font-weight:600;}
        .sitem.act::before{content:'';position:absolute;left:0;top:4px;bottom:4px;width:3px;background:var(--green);border-radius:0 3px 3px 0;}
        .sitem svg{width:14px;height:14px;flex-shrink:0;opacity:.5;transition:opacity .14s;}
        .sitem:hover svg,.sitem.act svg{opacity:1;}
        .sbadge{margin-left:auto;background:var(--red);color:#fff;font-size:9px;border-radius:20px;padding:1px 6px;font-weight:700;flex-shrink:0;}
        .sbadge-g{margin-left:auto;background:var(--green);color:#fff;font-size:9px;border-radius:20px;padding:1px 6px;font-weight:700;flex-shrink:0;}
        .sidebar-spacer{flex:1;}
        .user-block{border-top:1px solid var(--gray-100);padding-top:10px;margin-top:8px;}
        .user-row{display:flex;align-items:center;gap:8px;padding:7px 8px;border-radius:var(--radius-sm);}
        .user-av{width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,var(--green-light),var(--green-mid));color:var(--green-dark);font-size:9.5px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1.5px solid var(--green-mid);}
        .user-name{font-size:11.5px;font-weight:600;color:var(--gray-700);}
        .user-role{font-size:10px;color:var(--gray-400);}
        .logout-btn{display:flex;align-items:center;gap:8px;padding:6px 10px;border-radius:var(--radius-sm);font-size:12px;color:var(--red);cursor:pointer;border:none;background:none;width:100%;text-align:left;transition:background .14s;font-family:inherit;}
        .logout-btn:hover{background:var(--red-light);}
        .logout-btn svg{width:13px;height:13px;opacity:.8;}
        .content{padding:22px 24px;min-width:0;}
        .flash-ok{display:flex;align-items:center;gap:8px;background:var(--green-light);border:1px solid var(--green-mid);border-left:3px solid var(--green);border-radius:var(--radius);padding:10px 14px;font-size:12.5px;color:var(--green-dark);margin-bottom:16px;animation:slideDown .2s ease;}
        .flash-err{display:flex;align-items:flex-start;gap:8px;background:var(--red-light);border:1px solid #fecaca;border-left:3px solid var(--red);border-radius:var(--radius);padding:10px 14px;font-size:12.5px;color:#991b1b;margin-bottom:16px;animation:slideDown .2s ease;}
        @keyframes slideDown{from{opacity:0;transform:translateY(-6px);}to{opacity:1;transform:translateY(0);}}
        .card{background:#fff;border:1px solid var(--gray-200);border-radius:var(--radius-md);overflow:hidden;box-shadow:var(--shadow-xs);}
        .card-head{padding:12px 16px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;justify-content:space-between;background:var(--gray-50);}
        .card-title{font-size:12.5px;font-weight:600;color:var(--gray-700);}
        .stat-card{background:#fff;border:1px solid var(--gray-200);border-radius:var(--radius-md);padding:14px 16px;box-shadow:var(--shadow-xs);transition:box-shadow .2s,transform .2s;position:relative;overflow:hidden;}
        .stat-card:hover{box-shadow:var(--shadow-md);transform:translateY(-1px);}
        .stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--gray-100);border-radius:var(--radius-md) var(--radius-md) 0 0;}
        .stat-card.green::before{background:linear-gradient(90deg,var(--green),#34d399);}
        .stat-card.blue::before{background:linear-gradient(90deg,var(--blue),#60a5fa);}
        .stat-card.purple::before{background:linear-gradient(90deg,var(--purple),#a78bfa);}
        .stat-card.orange::before{background:linear-gradient(90deg,var(--orange),#fbbf24);}
        .stat-label{font-size:10.5px;color:var(--gray-400);text-transform:uppercase;letter-spacing:.07em;margin-bottom:6px;font-weight:600;}
        .stat-val{font-size:26px;font-weight:700;color:var(--gray-900);line-height:1;letter-spacing:-.5px;}
        .stat-sub{font-size:11px;margin-top:5px;color:var(--gray-400);}
        .tbl{width:100%;border-collapse:collapse;}
        .tbl thead{background:var(--gray-50);}
        .tbl th{font-size:10.5px;color:var(--gray-500);text-transform:uppercase;letter-spacing:.07em;padding:9px 14px;border-bottom:1px solid var(--gray-200);text-align:left;font-weight:600;white-space:nowrap;}
        .tbl td{padding:10px 14px;border-bottom:1px solid var(--gray-100);font-size:12.5px;color:var(--gray-500);vertical-align:middle;}
        .tbl tr:last-child td{border-bottom:none;}
        .tbl tbody tr{transition:background .1s;}
        .tbl tbody tr:hover td{background:var(--gray-50);color:var(--gray-700);}
        .tbl td.name{color:var(--gray-900);font-weight:600;}
        .pill{display:inline-flex;align-items:center;border-radius:20px;font-size:10.5px;font-weight:600;padding:2px 9px;white-space:nowrap;}
        .pill-g{background:var(--green-light);color:var(--green-dark);}
        .pill-r{background:var(--red-light);color:#991b1b;}
        .pill-y{background:var(--orange-light);color:#92400e;}
        .pill-b{background:var(--blue-light);color:#1e40af;}
        .pill-p{background:var(--purple-light);color:#3730a3;}
        .pill-gr{background:var(--gray-100);color:var(--gray-600);}
        .btn{padding:7px 16px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:600;background:var(--green);color:#fff;border:none;cursor:pointer;white-space:nowrap;text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:all .15s;box-shadow:0 1px 2px rgba(26,158,92,.25);font-family:inherit;}
        .btn:hover{background:var(--green-dark);box-shadow:0 2px 4px rgba(26,158,92,.3);transform:translateY(-1px);}
        .btn-o{padding:6px 13px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:500;background:#fff;color:var(--gray-600);border:1px solid var(--gray-300);cursor:pointer;white-space:nowrap;text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:all .15s;font-family:inherit;}
        .btn-o:hover{background:var(--gray-50);border-color:var(--gray-400);color:var(--gray-800);}
        .btn-r{padding:7px 14px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:600;background:var(--red);color:#fff;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:all .15s;font-family:inherit;}
        .btn-r:hover{background:#b91c1c;transform:translateY(-1px);}
        .input{width:100%;padding:8px 11px;border-radius:var(--radius-sm);border:1px solid var(--gray-300);background:#fff;color:var(--gray-900);font-size:12.5px;font-family:inherit;transition:all .15s;}
        .input:focus{outline:none;border-color:var(--green);box-shadow:0 0 0 3px rgba(26,158,92,.1);}
        .input::placeholder{color:var(--gray-400);}
        .select{padding:7px 10px;border-radius:var(--radius-sm);border:1px solid var(--gray-300);background:#fff;color:var(--gray-900);font-size:12.5px;font-family:inherit;transition:all .15s;cursor:pointer;}
        .select:focus{outline:none;border-color:var(--green);box-shadow:0 0 0 3px rgba(26,158,92,.1);}
        .modal-bg{display:none;position:fixed;inset:0;background:rgba(17,24,39,.45);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);align-items:center;justify-content:center;z-index:500;}
        .modal-bg.open{display:flex;}
        .modal{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--gray-200);padding:24px;width:440px;max-height:90vh;overflow-y:auto;box-shadow:var(--shadow-xl);animation:scaleIn .18s ease;}
        @keyframes scaleIn{from{opacity:0;transform:scale(.96) translateY(4px);}to{opacity:1;transform:scale(1) translateY(0);}}
        .modal h3{font-size:15px;font-weight:700;margin-bottom:16px;color:var(--gray-900);}
        .mactions{display:flex;gap:8px;justify-content:flex-end;margin-top:18px;padding-top:14px;border-top:1px solid var(--gray-100);}
        .field{margin-bottom:12px;}
        .field label{display:block;font-size:11.5px;font-weight:600;color:var(--gray-600);margin-bottom:4px;}
        .field-row{display:flex;gap:10px;}
        .field-row .field{flex:1;}
        ::-webkit-scrollbar{width:5px;height:5px;}
        ::-webkit-scrollbar-track{background:transparent;}
        ::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:10px;}
        ::-webkit-scrollbar-thumb:hover{background:var(--gray-300);}
        .acc-head{display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:500;color:var(--gray-500);cursor:pointer;border:none;background:none;width:100%;text-align:left;transition:all .14s ease;}
        .acc-head:hover{background:var(--gray-50);color:var(--gray-700);}
        .acc-head.open{color:var(--gray-800);}
        .acc-head.active{background:var(--green-light);color:var(--green);font-weight:600;}
        .acc-head.active:hover{background:#d1fae5;}
        .acc-icon{width:14px;height:14px;flex-shrink:0;opacity:.45;transition:opacity .14s;}
        .acc-head:hover .acc-icon,.acc-head.open .acc-icon,.acc-head.active .acc-icon{opacity:.85;}
        .acc-arrow{margin-left:auto;width:10px;height:10px;flex-shrink:0;opacity:.35;transition:transform .18s ease,opacity .14s;}
        .acc-head.open .acc-arrow,.acc-head.active .acc-arrow{transform:rotate(180deg);opacity:.6;}
        .acc-body{display:none;padding:2px 0 4px 22px;}
        .acc-body.open{display:block;}
        .acc-sub{display:flex;align-items:center;gap:6px;padding:5px 10px;border-radius:var(--radius-sm);font-size:12px;color:var(--gray-400);text-decoration:none;transition:all .12s;white-space:nowrap;}
        .acc-sub:hover{background:var(--gray-50);color:var(--gray-700);}
        .acc-sub.act{background:var(--gray-900);color:#fff;font-weight:600;}
        .btn-back{display:inline-flex;align-items:center;gap:4px;margin-bottom:10px;font-size:11px;font-weight:500;color:#0d5c36;background:#e8f7f0;border:1px solid #a8dfc4;border-radius:var(--radius-sm);padding:4px 10px;text-decoration:none;transition:background .12s,color .12s;}
        .btn-back:hover{background:#d0f0e2;color:#0d5c36;}
        /* ── Hamburger & Overlay ── */
        .hamburger{display:none;align-items:center;justify-content:center;width:32px;height:32px;border:1px solid var(--gray-200);background:var(--gray-50);border-radius:var(--radius-sm);cursor:pointer;flex-shrink:0;padding:0;color:var(--gray-600);}
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:190;}
        .sidebar-overlay.open{display:block;}
        @media(max-width:768px){
            .hamburger{display:flex;}
            .topnav{padding:0 14px;gap:8px;}
            .ntab{display:none;}
            .role-badge{display:none;}
            .layout{display:block;}
            .sidebar{position:fixed;left:0;top:52px;height:calc(100vh - 52px);z-index:200;transform:translateX(-100%);transition:transform .25s ease;box-shadow:4px 0 20px rgba(0,0,0,.12);}
            .sidebar.open{transform:translateX(0);}
            .content{padding:14px;}
            .card{overflow-x:auto;}
            .modal{width:calc(100vw - 32px);max-width:440px;}
            .field-row{flex-direction:column;gap:0;}
            [style*="repeat(3"],[style*="repeat(4"],[style*="repeat(5"],[style*="1fr 1fr 1fr"]{grid-template-columns:repeat(2,1fr)!important;}
            [style*="height:calc(100vh"]{height:auto!important;min-height:300px;}
            .tbl{min-width:500px;}
        }
        @media(max-width:480px){
            .content{padding:10px;}
            .topnav{padding:0 12px;}
            .stat-val{font-size:22px;}
            [style*="grid-template-columns"]{grid-template-columns:1fr!important;}
        }
    </style>
@stack('styles')
</head>
<body>

@php
$mod = match(true) {
    request()->routeIs('trainer.dashboard')       => 'dashboard',
    request()->routeIs('trainer.trainings.*')     => 'stervitjet',
    request()->routeIs('trainer.matches.*')       => 'ndeshjet',
    request()->routeIs('trainer.team.*')          => 'ekipi',
    request()->routeIs('trainer.medical.*')       => 'mjekesoria',
    request()->routeIs('trainer.academy.*')       => 'akademia',
    request()->routeIs('trainer.tactical.*')      => 'akademia',
    request()->routeIs('trainer.communication.*') => 'komunikimet',
    request()->routeIs('trainer.groups.*')        => 'komunikimet',
    request()->routeIs('trainer.settings.*')      => 'cilesimet',
    default                                       => 'dashboard',
};
$club = \App\Models\Club::first();
@endphp

<nav class="topnav">
    <a href="{{ route('trainer.dashboard') }}" class="logo">
        <div class="logo-box">
            <svg viewBox="0 0 13 13" fill="none">
                <circle cx="6.5" cy="6.5" r="5.5" fill="white" fill-opacity=".25"/>
                <circle cx="6.5" cy="6.5" r="2.8" fill="white"/>
                <path d="M6.5 1v1.8M6.5 10.2V12M1 6.5h1.8M10.2 6.5H12" stroke="white" stroke-width="1.4" stroke-linecap="round"/>
            </svg>
        </div>
        GoalHub
    </a>
    <button class="hamburger" id="sidebarToggle" aria-label="Menu">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2 4h12M2 8h12M2 12h12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
    </button>
    <span class="role-badge">{{ auth()->user()->role === 'assistant_trainer' ? 'Asistent Trajner' : 'Trajner' }}</span>

    <a href="{{ route('trainer.dashboard') }}" class="ntab {{ $mod==='dashboard' ? 'act':'' }}">Dashboard</a>

    <div class="nav-right">
        <a href="{{ route('trainer.settings.index') }}" class="av-nav">
            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
        </a>
    </div>
</nav>

<div class="layout">
<aside class="sidebar">
    <div class="club-block">
        <div class="club-logo">{{ strtoupper(substr($club?->name ?? 'FC', 0, 2)) }}</div>
        <div>
            <div class="club-name">{{ $club?->name ?? 'GoalHub' }}</div>
            <div class="module-label">@yield('module-label', 'Dashboard')</div>
        </div>
    </div>

    @php
        $unreadM     = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
        $unreadG     = \App\Models\Message::whereHas('group', fn($q) => $q->whereHas('members', fn($q2) => $q2->where('user_id', auth()->id())))->where('sender_id', '!=', auth()->id())->where('is_read', false)->count();
        $unreadNotif = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
        $trainerTeam = \App\Models\Team::when(auth()->user()->role === 'assistant_trainer', fn($q) => $q->where('id', auth()->user()->team_id), fn($q) => $q->where('trainer_id', auth()->id()))->first();
        $activeInjuries = $trainerTeam?->players()->whereIn('health_status',['injured','rehabilitation'])->count() ?? 0;
        $sidebarPlayer = request()->route('player');
        $firstPlayer = $sidebarPlayer ?? $trainerTeam?->players()->orderBy('jersey_number')->first();
    @endphp

    {{-- Ekipi im --}}
    <button class="acc-head {{ $mod==='ekipi' ? 'active open' : '' }}" id="head-ekipi" data-key="ekipi">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none"><circle cx="3.5" cy="4.5" r="1.8" stroke="currentColor" stroke-width="1.2"/><circle cx="9.5" cy="4.5" r="1.8" stroke="currentColor" stroke-width="1.2"/><path d="M1 11c0-1.8 1.1-2.8 2.5-2.8s2.5 1 2.5 2.8M7 11c0-1.8 1.1-2.8 2.5-2.8S12 9.2 12 11" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
        Ekipi im
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='ekipi' ? 'open' : '' }}" id="acc-ekipi">
        <a href="{{ route('trainer.team.index') }}" class="acc-sub {{ request()->routeIs('trainer.team.index') ? 'act':'' }}">
            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" style="flex-shrink:0;opacity:.6"><rect x="1" y="1" width="9" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M3 4h5M3 6.5h3.5" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/></svg>
            Lista e lojtarëve
        </a>

        <a href="{{ route('trainer.team.ratings') }}" class="acc-sub {{ request()->routeIs('trainer.team.ratings','trainer.team.rate') ? 'act':'' }}">
            <svg width="11" height="11" viewBox="0 0 11 11" fill="none" style="flex-shrink:0;opacity:.6"><path d="M5.5 1.5l1.1 2.3 2.5.35-1.8 1.75.42 2.5L5.5 7.25 3.28 8.4l.42-2.5L1.9 4.15l2.5-.35L5.5 1.5z" stroke="currentColor" stroke-width="1.1" stroke-linejoin="round"/></svg>
            Vlerësimi i ekipit
        </a>
    </div>

    {{-- Stërvitjet --}}
    <button class="acc-head {{ $mod==='stervitjet' ? 'active open' : '' }}" id="head-stervitjet" data-key="stervitjet">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none"><rect x="1.5" y="3" width="10" height="7.5" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4.5 3V2M8.5 3V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M4 7l1.5 1.5L9 5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Stërvitjet
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='stervitjet' ? 'open' : '' }}" id="acc-stervitjet">
        <a href="{{ route('trainer.trainings.index') }}" class="acc-sub {{ request()->routeIs('trainer.trainings.index','trainer.trainings.show','trainer.trainings.attendance') ? 'act':'' }}">Lista stërvitjeve</a>
        @if(auth()->user()->role !== 'assistant_trainer')
        <a href="{{ route('trainer.trainings.create') }}" class="acc-sub {{ request()->routeIs('trainer.trainings.create','trainer.trainings.edit') ? 'act':'' }}">Shto stërvitje</a>
        @endif
    </div>

    {{-- Ndeshjet --}}
    <button class="acc-head {{ $mod==='ndeshjet' ? 'active open' : '' }}" id="head-ndeshjet" data-key="ndeshjet">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.2"/><path d="M4 4l1.5 2.5L4 9M9 4L7.5 6.5 9 9" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/></svg>
        Ndeshjet
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='ndeshjet' ? 'open' : '' }}" id="acc-ndeshjet">
        <a href="{{ route('trainer.matches.index') }}" class="acc-sub {{ request()->routeIs('trainer.matches.*') ? 'act':'' }}">Lista ndeshjeve</a>
    </div>

    {{-- Mjeku --}}
    <button class="acc-head {{ $mod==='mjekesoria' ? 'active open' : '' }}" id="head-mjekesoria" data-key="mjekesoria">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none"><rect x="1" y="1.5" width="11" height="10" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 4v5M4 6.5h5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
        Mjeku
        @if($activeInjuries > 0)<span class="sbadge">{{ $activeInjuries }}</span>@endif
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='mjekesoria' ? 'open' : '' }}" id="acc-mjekesoria">
        <a href="{{ route('trainer.medical.index') }}" class="acc-sub {{ request()->routeIs('trainer.medical.index','trainer.medical.show','trainer.medical.edit') ? 'act':'' }}">Lëndimet</a>
        @if(auth()->user()->role !== 'assistant_trainer')
        <a href="{{ route('trainer.medical.create') }}" class="acc-sub {{ request()->routeIs('trainer.medical.create') ? 'act':'' }}">Regjistro lëndim</a>
        @endif
    </div>

    {{-- Akademia --}}
    <button class="acc-head {{ $mod==='akademia' ? 'active open' : '' }}" id="head-akademia" data-key="akademia">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 5.5h5M4 7.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
        Akademia
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='akademia' ? 'open' : '' }}" id="acc-akademia">
        <a href="{{ route('trainer.academy.index') }}"    class="acc-sub {{ request()->routeIs('trainer.academy.index','trainer.academy.show','trainer.academy.create','trainer.academy.edit') ? 'act':'' }}">Libraria</a>
        <a href="{{ route('trainer.academy.videos') }}"   class="acc-sub {{ request()->routeIs('trainer.academy.videos') ? 'act':'' }}">Video strategjia</a>
        <a href="{{ route('trainer.academy.sessions') }}" class="acc-sub {{ request()->routeIs('trainer.academy.sessions') ? 'act':'' }}">Planet e sesioneve</a>
        <a href="{{ route('trainer.tactical.index') }}"   class="acc-sub {{ request()->routeIs('trainer.tactical.*') ? 'act':'' }}">⚽ Tavola Taktike</a>
    </div>

    {{-- Komunikimet --}}
    <button class="acc-head {{ $mod==='komunikimet' ? 'active open' : '' }}" id="head-komunikimet" data-key="komunikimet">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none"><path d="M2 3h9a1 1 0 011 1v4.5a1 1 0 01-1 1H4L1.5 11V4a1 1 0 011-1z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
        Komunikimet
        @if($unreadM + $unreadG + $unreadNotif > 0)<span class="sbadge">{{ $unreadM + $unreadG + $unreadNotif }}</span>@endif
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='komunikimet' ? 'open' : '' }}" id="acc-komunikimet">
        <a href="{{ route('trainer.communication.index') }}" class="acc-sub {{ request()->routeIs('trainer.communication.index','trainer.communication.conversation') ? 'act':'' }}">
            Mesazhet
            @if($unreadM > 0)<span class="sbadge" style="background:#185fa5;">{{ $unreadM }}</span>@endif
        </a>
        <a href="{{ route('trainer.communication.channel') }}" class="acc-sub {{ request()->routeIs('trainer.communication.channel*') ? 'act':'' }}">Kanali i ekipit</a>
        <a href="{{ route('trainer.groups.index') }}" class="acc-sub {{ request()->routeIs('trainer.groups.*') ? 'act':'' }}">
            Grupet
            @if($unreadG > 0)<span class="sbadge">{{ $unreadG }}</span>@endif
        </a>
        <a href="{{ route('trainer.communication.notifications') }}" class="acc-sub {{ request()->routeIs('trainer.communication.notifications') ? 'act':'' }}">
            Njoftimet
            @if($unreadNotif > 0)<span class="sbadge" style="background:#e24b4a;">{{ $unreadNotif }}</span>@endif
        </a>
    </div>

    {{-- Cilësimet --}}
    <button class="acc-head {{ $mod==='cilesimet' ? 'active open' : '' }}" id="head-cilesimet" data-key="cilesimet">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="2" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 1.5v1.2M6.5 10.3v1.2M1.5 6.5h1.2M10.3 6.5h1.2M3.1 3.1l.85.85M9.05 9.05l.85.85M9.9 3.1l-.85.85M3.95 9.05l-.85.85" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
        Cilësimet
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='cilesimet' ? 'open' : '' }}" id="acc-cilesimet">
        <a href="{{ route('trainer.settings.index') }}" class="acc-sub {{ request()->routeIs('trainer.settings.*') ? 'act':'' }}">Cilësimet e llogarisë</a>
    </div>

    <div class="sidebar-spacer"></div>

    <div class="user-block">
        <div class="user-row">
            <div class="user-av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div style="min-width:0;flex:1;">
                <div class="user-name" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role_label ?? (auth()->user()->role === 'assistant_trainer' ? 'Asistent Trajner' : 'Trajner Kryesor') }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 14 14" fill="none"><path d="M5.5 12H3a1 1 0 01-1-1V3a1 1 0 011-1h2.5M10 9.5l2.5-2.5L10 4.5M12.5 7H5.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                Dil nga llogaria
            </button>
        </form>
    </div>
</aside>

<main class="content">
    @if(auth()->user()->role === 'administrator')
    <div style="display:flex;align-items:center;gap:10px;background:#fff8e6;border:1px solid #f5d87a;border-left:3px solid #f5a623;border-radius:8px;padding:8px 14px;margin-bottom:14px;font-size:11.5px;color:#7a4f00;">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink:0;"><circle cx="7" cy="7" r="6" fill="#f5a623"/><path d="M7 4v3M7 9.5v.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
        <span>Duke parë si <strong>Trajner</strong> — jeni i kyçur si Administrator.</span>
        <a href="{{ route('admin.dashboard') }}" style="margin-left:auto;font-size:11px;font-weight:600;color:#f5a623;text-decoration:none;white-space:nowrap;">← Kthehu te Admin</a>
    </div>
    @endif
    @if(session('success'))
    <div class="flash-ok">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink:0;"><circle cx="7" cy="7" r="6" fill="#1a9e5c"/><path d="M4.5 7l2 2 3-3" stroke="#fff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flash-err">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink:0;margin-top:1px;"><circle cx="7" cy="7" r="6" fill="#dc2626"/><path d="M7 4v3M7 9.5v.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
        {{ session('error') }}
    </div>
    @endif
    @if($errors->any())
    <div class="flash-err">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink:0;margin-top:1px;"><circle cx="7" cy="7" r="6" fill="#dc2626"/><path d="M7 4v3M7 9.5v.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
        <div>@foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach</div>
    </div>
    @endif

    @yield('content')
</main>
</div>
<script>
document.querySelectorAll('.acc-head[data-key]').forEach(btn => {
    btn.addEventListener('click', () => {
        const key = btn.dataset.key;
        const body = document.getElementById('acc-' + key);
        const isOpen = body.classList.contains('open');
        document.querySelectorAll('.acc-body').forEach(b => b.classList.remove('open'));
        document.querySelectorAll('.acc-head').forEach(h => h.classList.remove('open'));
        if (!isOpen) { body.classList.add('open'); btn.classList.add('open'); }
    });
});
</script>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<script>
(function(){
    var sb=document.querySelector('.sidebar'),
        ov=document.getElementById('sidebarOverlay'),
        tg=document.getElementById('sidebarToggle');
    if(tg&&sb&&ov){
        tg.addEventListener('click',function(){ sb.classList.toggle('open'); ov.classList.toggle('open'); });
        ov.addEventListener('click',function(){ sb.classList.remove('open'); ov.classList.remove('open'); });
    }
})();
</script>
@stack('scripts')
</body>
</html>
