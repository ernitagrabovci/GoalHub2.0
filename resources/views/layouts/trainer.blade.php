<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('Trajner')) — {{ __('GoalHub') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak]{display:none!important;}
        *{box-sizing:border-box;margin:0;padding:0;}
        html{-webkit-font-smoothing:antialiased;}
        body{font-family:-apple-system,BlinkMacSystemFont,'Inter','Segoe UI',sans-serif;font-size:13px;background:#EEEEEE;color:#111827;line-height:1.5;}
        :root{
            --green:#1a9e5c;--green-dark:#0d6b3e;--green-light:#ecfdf5;--green-mid:#d1fae5;--green-glow:rgba(26,158,92,.2);
            --blue:#185fa5;--blue-light:#eff6ff;--red:#dc2626;--red-light:#fef2f2;
            --orange:#d97706;--orange-light:#fffbeb;--purple:#534ab7;--purple-light:#f0f0ff;
            --gray-50:#f9fafb;--gray-100:#f3f4f6;--gray-200:#e5e7eb;--gray-300:#d1d5db;
            --gray-400:#9ca3af;--gray-500:#6b7280;--gray-600:#4b5563;--gray-700:#374151;--gray-900:#111827;
            --sidebar-bg:linear-gradient(160deg, #023337, #023C40, #055E68);
            --sidebar-border:rgba(26,158,92,.12);
            --sidebar-text:#4b5563;
            --sidebar-hover:rgba(26,158,92,.08);
            --sidebar-active-bg:#ecfdf5;
            --sidebar-active-text:#0d5c36;
            --shadow-xs:0 1px 2px rgba(0,0,0,.05);
            --shadow-sm:0 1px 3px rgba(0,0,0,.08),0 1px 2px rgba(0,0,0,.04);
            --shadow-md:0 4px 12px rgba(0,0,0,.08),0 2px 4px rgba(0,0,0,.04);
            --shadow-lg:0 10px 20px rgba(0,0,0,.08),0 4px 6px rgba(0,0,0,.04);
            --shadow-xl:0 24px 32px rgba(0,0,0,.12),0 8px 16px rgba(0,0,0,.06);
            --radius-sm:6px;--radius:8px;--radius-md:10px;--radius-lg:14px;
        }

        /* ══ TOPNAV ══════════════════════════════════════════════════════ */
        .topnav{background:linear-gradient(160deg, #023337, #023C40, #055E68);border-bottom:1px solid rgba(255,255,255,.1);padding:0 20px;display:flex;align-items:center;gap:2px;height:54px;position:sticky;top:0;z-index:200;box-shadow:0 1px 8px rgba(0,0,0,.06);}
        .logo{font-size:15px;font-weight:800;color:#fff;display:flex;align-items:center;gap:9px;margin-right:16px;flex-shrink:0;text-decoration:none;letter-spacing:-.4px;}
        .logo-box{width:32px;height:32px;background:rgba(255,255,255,.15);border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 3px 10px rgba(0,0,0,.2);}
        .logo-box svg{width:17px;height:17px;}
        .role-badge{padding:4px 12px;border-radius:20px;font-size:10px;font-weight:700;background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.25);flex-shrink:0;margin-right:8px;text-transform:uppercase;letter-spacing:.04em;}
        .ntab{padding:5px 12px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:500;color:rgba(255,255,255,.75);cursor:pointer;border:none;background:none;white-space:nowrap;transition:all .15s;text-decoration:none;display:inline-flex;align-items:center;position:relative;}
        .ntab:hover{background:rgba(255,255,255,.12);color:#fff;}
        .ntab.act{background:rgba(255,255,255,.18);color:#fff;font-weight:600;}
        .ntab.act::after{content:'';position:absolute;bottom:-14px;left:50%;transform:translateX(-50%);width:24px;height:2px;background:#fff;border-radius:2px 2px 0 0;}
        .nav-right{margin-left:auto;display:flex;align-items:center;gap:8px;flex-shrink:0;}
        .nav-icon-btn{width:32px;height:32px;border-radius:6px;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);cursor:pointer;display:flex;align-items:center;justify-content:center;position:relative;text-decoration:none;transition:all .15s;color:rgba(255,255,255,.8);}
        .nav-icon-btn:hover{background:rgba(255,255,255,.2);color:#fff;}
        .av-nav{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#1a9e5c,#0b5c34);color:#fff;font-size:11px;font-weight:700;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;text-decoration:none;transition:all .18s;box-shadow:0 2px 8px rgba(26,158,92,.35);}
        .av-nav:hover{box-shadow:0 0 0 4px rgba(26,158,92,.2);transform:scale(1.06);}

        /* ══ LAYOUT ══════════════════════════════════════════════════════ */
        .layout{display:grid;grid-template-columns:200px 1fr;min-height:calc(100vh - 54px);}

        /* ══ SIDEBAR (DARK) ══════════════════════════════════════════════ */
        .sidebar{background:var(--sidebar-bg);padding:14px 10px;display:flex;flex-direction:column;position:sticky;top:54px;height:calc(100vh - 54px);overflow-y:auto;}
        .sidebar::-webkit-scrollbar{width:3px;}
        .sidebar::-webkit-scrollbar-thumb{background:rgba(26,158,92,.2);border-radius:10px;}

        .club-block{display:flex;align-items:center;gap:10px;padding:10px 10px 14px;margin-bottom:8px;border-bottom:1px solid var(--sidebar-border);}
        .club-logo{width:38px;height:38px;border-radius:var(--radius-sm);background:linear-gradient(135deg,var(--green),var(--green-dark));display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:800;color:#fff;flex-shrink:0;box-shadow:0 2px 10px rgba(26,158,92,.35);}
        .club-name{font-size:12.5px;font-weight:700;color:#f1f5f9;}
        .module-label{font-size:10px;color:#a8c5c9;margin-top:1px;}

        .shead{font-size:9px;font-weight:700;color:#7aacb2;text-transform:uppercase;letter-spacing:.12em;padding:10px 10px 4px;margin-top:4px;}

        .sitem{display:flex;align-items:center;gap:8px;padding:7px 10px;border-radius:var(--radius-sm);font-size:12.5px;color:var(--sidebar-text);cursor:pointer;border:none;background:none;width:100%;text-align:left;transition:all .14s;text-decoration:none;position:relative;}
        .sitem:hover{background:var(--sidebar-hover);color:#111827;}
        .sitem.act{background:var(--sidebar-active-bg);color:var(--sidebar-active-text);font-weight:600;}
        .sitem.act::before{content:'';position:absolute;left:0;top:4px;bottom:4px;width:3px;background:var(--green);border-radius:0 3px 3px 0;}
        .sitem svg{width:14px;height:14px;flex-shrink:0;opacity:.35;transition:opacity .14s;}
        .sitem:hover svg{opacity:.7;}
        .sitem.act svg{opacity:1;}

        .sbadge{margin-left:auto;background:var(--red);color:#fff;font-size:9px;border-radius:20px;padding:1px 6px;font-weight:700;flex-shrink:0;}
        .sbadge-g{margin-left:auto;background:var(--green);color:#fff;font-size:9px;border-radius:20px;padding:1px 6px;font-weight:700;flex-shrink:0;}

        .sidebar-spacer{flex:1;}

        .user-block{border-top:1px solid var(--sidebar-border);padding-top:10px;margin-top:8px;}
        .user-row{display:flex;align-items:center;gap:8px;padding:7px 8px;border-radius:var(--radius-sm);}
        .user-av{width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,var(--green),var(--green-dark));color:#fff;font-size:9.5px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 2px 6px rgba(26,158,92,.3);}
        .user-name{font-size:11.5px;font-weight:600;color:#e2e8f0;}
        .user-role{font-size:10px;color:#a8c5c9;}
        .logout-btn{display:flex;align-items:center;gap:8px;padding:6px 10px;border-radius:var(--radius-sm);font-size:12px;color:#a8c5c9;cursor:pointer;border:none;background:none;width:100%;text-align:left;transition:all .14s;font-family:inherit;}
        .logout-btn:hover{background:rgba(220,38,38,.15);color:#fca5a5;}
        .logout-btn svg{width:13px;height:13px;opacity:.7;}

        /* ══ MODULES ═════════════════════════════════════════════════════ */
        .modules-wrap{background:rgba(255,255,255,.10);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border:1px solid rgba(255,255,255,.25);box-shadow:0 4px 24px rgba(0,0,0,.15);border-radius:12px;margin-bottom:8px;margin-top:30px;}
        .module{overflow:hidden;border-bottom:1px solid rgba(255,255,255,.08);}
        .module:last-child{border-bottom:none;border-radius:0 0 12px 12px;}
        .module:first-child{border-radius:12px 12px 0 0;}
        .mod-head{display:flex;align-items:center;gap:8px;padding:9px 12px;width:100%;border:none;background:none;cursor:pointer;font-size:12.5px;font-weight:500;color:rgba(255,255,255,.85);text-align:left;text-decoration:none;transition:background .14s,color .14s;}
        .mod-head:hover{background:rgba(255,255,255,.1);color:#fff;}
        .module.active>.mod-head{background:rgba(255,255,255,.15);color:#fff;font-weight:600;border-left:3px solid #1a9e5c;}
        .mod-icon-wrap{width:20px;height:20px;border-radius:5px;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
        .mod-icon{width:13px;height:13px;flex-shrink:0;opacity:.9;transition:opacity .14s;color:#fff;}
        .mod-head:hover .mod-icon,.module.active .mod-icon{opacity:1;}
        .mod-arrow{margin-left:auto;width:10px;height:10px;flex-shrink:0;opacity:.4;transition:transform .3s ease,opacity .14s;}
        .mod-head:hover .mod-arrow{opacity:.7;}
        .module.active>.mod-head .mod-arrow{transform:rotate(180deg);opacity:.7;}
        .mod-body{max-height:0;opacity:0;overflow:hidden;transition:max-height .35s cubic-bezier(.4,0,.2,1),opacity .3s;background:rgba(0,0,0,.08);}
        .module.active>.mod-body{max-height:400px;opacity:1;padding:4px 0;}
        .mod-sub{display:flex;align-items:center;gap:7px;padding:6px 12px 6px 26px;font-size:11.5px;color:rgba(255,255,255,.65);text-decoration:none;transition:background .12s,color .12s;white-space:nowrap;position:relative;}
        .mod-sub::before{content:'';position:absolute;left:14px;top:50%;transform:translateY(-50%);width:4px;height:4px;border-radius:50%;background:rgba(255,255,255,.3);transition:background .12s;}
        .mod-sub:hover{background:rgba(255,255,255,.08);color:#fff;}
        .mod-sub:hover::before{background:#1a9e5c;}
        .mod-sub.act{background:rgba(26,158,92,.25);color:#fff;font-weight:600;}
        .mod-sub.act::before{background:#1a9e5c;}
        .mod-sub .sbadge,.mod-sub .sbadge-y{margin-left:auto;}

        /* ══ CONTENT AREA ════════════════════════════════════════════════ */
        .content{padding:22px 26px;min-width:0;}

        /* ══ FLASH MESSAGES ══════════════════════════════════════════════ */
        .flash-ok{display:flex;align-items:center;gap:10px;background:var(--green-light);border:1px solid rgba(26,158,92,.2);border-left:3px solid var(--green);border-radius:var(--radius);padding:11px 16px;font-size:12.5px;color:var(--green-dark);margin-bottom:16px;animation:slideDown .2s ease;}
        .flash-err{display:flex;align-items:flex-start;gap:10px;background:var(--red-light);border:1px solid #fecaca;border-left:3px solid var(--red);border-radius:var(--radius);padding:11px 16px;font-size:12.5px;color:#991b1b;margin-bottom:16px;animation:slideDown .2s ease;}
        @keyframes slideDown{from{opacity:0;transform:translateY(-6px);}to{opacity:1;transform:translateY(0);}}

        /* ══ CARDS ═══════════════════════════════════════════════════════ */
        .card{background:#fff;border:1px solid var(--gray-200);border-radius:var(--radius-md);overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,.05);}
        .card-head{padding:13px 16px;border-bottom:1px solid var(--gray-100);display:flex;align-items:center;justify-content:space-between;background:var(--gray-50);}
        .card-title{font-size:12.5px;font-weight:700;color:var(--gray-700);}

        /* ══ STAT CARDS ══════════════════════════════════════════════════ */
        .stat-card{background:#fff;border:1px solid var(--gray-200);border-radius:var(--radius-md);padding:16px 18px;box-shadow:0 1px 4px rgba(0,0,0,.05);transition:box-shadow .2s,transform .2s;position:relative;overflow:hidden;}
        .stat-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px);}
        .stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--gray-200);}
        .stat-card.green::before{background:linear-gradient(90deg,#1a9e5c,#34d399);}
        .stat-card.blue::before{background:linear-gradient(90deg,#185fa5,#60a5fa);}
        .stat-card.purple::before{background:linear-gradient(90deg,#534ab7,#a78bfa);}
        .stat-card.orange::before{background:linear-gradient(90deg,#d97706,#fbbf24);}
        .stat-card.red::before{background:linear-gradient(90deg,#dc2626,#f87171);}
        .stat-label{font-size:10px;color:var(--gray-400);text-transform:uppercase;letter-spacing:.08em;margin-bottom:8px;font-weight:700;}
        .stat-val{font-size:28px;font-weight:800;color:var(--gray-900);line-height:1;letter-spacing:-.8px;}
        .stat-sub{font-size:11px;margin-top:6px;color:var(--gray-400);}

        /* ══ TABLE ═══════════════════════════════════════════════════════ */
        .tbl{width:100%;border-collapse:collapse;}
        .tbl thead{background:var(--gray-50);}
        .tbl th{font-size:10px;color:var(--gray-500);text-transform:uppercase;letter-spacing:.08em;padding:10px 14px;border-bottom:1px solid var(--gray-200);text-align:left;font-weight:700;white-space:nowrap;}
        .tbl td{padding:11px 14px;border-bottom:1px solid var(--gray-100);font-size:12.5px;color:var(--gray-500);vertical-align:middle;}
        .tbl tr:last-child td{border-bottom:none;}
        .tbl tbody tr{transition:background .1s;}
        .tbl tbody tr:hover td{background:#f8fafc;color:var(--gray-700);}
        .tbl td.name{color:var(--gray-900);font-weight:600;}

        /* ══ PILLS ═══════════════════════════════════════════════════════ */
        .pill{display:inline-flex;align-items:center;border-radius:20px;font-size:10px;font-weight:700;padding:2px 10px;white-space:nowrap;letter-spacing:.01em;}
        .pill-g{background:var(--green-light);color:var(--green-dark);}
        .pill-r{background:var(--red-light);color:#991b1b;}
        .pill-y{background:var(--orange-light);color:#92400e;}
        .pill-b{background:var(--blue-light);color:#1e40af;}
        .pill-p{background:var(--purple-light);color:#3730a3;}
        .pill-gr{background:var(--gray-100);color:var(--gray-600);}

        /* ══ BUTTONS ═════════════════════════════════════════════════════ */
        .btn{padding:8px 18px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:600;background:var(--green);color:#fff;border:none;cursor:pointer;white-space:nowrap;text-decoration:none;display:inline-flex;align-items:center;gap:6px;transition:all .15s;box-shadow:0 1px 4px rgba(26,158,92,.3);font-family:inherit;}
        .btn:hover{background:var(--green-dark);box-shadow:0 4px 12px rgba(26,158,92,.35);transform:translateY(-1px);}
        .btn-o{padding:7px 15px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:500;background:#fff;color:var(--gray-600);border:1px solid var(--gray-300);cursor:pointer;white-space:nowrap;text-decoration:none;display:inline-flex;align-items:center;gap:5px;transition:all .15s;font-family:inherit;}
        .btn-o:hover{background:var(--gray-50);border-color:var(--gray-400);color:var(--gray-800);}
        .btn-r{padding:7px 15px;border-radius:var(--radius-sm);font-size:12.5px;font-weight:600;background:var(--red);color:#fff;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:5px;transition:all .15s;font-family:inherit;}
        .btn-r:hover{background:#b91c1c;transform:translateY(-1px);}
        .btn-back{display:inline-flex;align-items:center;gap:5px;margin-bottom:12px;font-size:11px;font-weight:600;color:var(--green-dark);background:var(--green-light);border:1px solid rgba(26,158,92,.2);border-radius:var(--radius-sm);padding:5px 12px;text-decoration:none;transition:all .15s;}
        .btn-back:hover{background:var(--green-mid);}

        /* ══ INPUTS ══════════════════════════════════════════════════════ */
        .input{width:100%;padding:8px 12px;border-radius:var(--radius-sm);border:1px solid var(--gray-300);background:#fff;color:var(--gray-900);font-size:12.5px;font-family:inherit;transition:all .15s;}
        .input:focus{outline:none;border-color:var(--green);box-shadow:0 0 0 3px rgba(26,158,92,.1);}
        .input::placeholder{color:var(--gray-400);}
        .select{padding:8px 10px;border-radius:var(--radius-sm);border:1px solid var(--gray-300);background:#fff;color:var(--gray-900);font-size:12.5px;font-family:inherit;transition:all .15s;cursor:pointer;}
        .select:focus{outline:none;border-color:var(--green);box-shadow:0 0 0 3px rgba(26,158,92,.1);}

        /* ══ MODAL ═══════════════════════════════════════════════════════ */
        .modal-bg{display:none;position:fixed;inset:0;background:rgba(15,23,42,.6);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);align-items:center;justify-content:center;z-index:500;}
        .modal-bg.open{display:flex;}
        .modal{background:#fff;border-radius:var(--radius-lg);border:1px solid var(--gray-200);padding:26px;width:460px;max-height:90vh;overflow-y:auto;box-shadow:var(--shadow-xl);animation:scaleIn .18s ease;}
        @keyframes scaleIn{from{opacity:0;transform:scale(.96) translateY(6px);}to{opacity:1;transform:scale(1) translateY(0);}}
        .modal h3{font-size:15px;font-weight:700;margin-bottom:16px;color:var(--gray-900);}
        .mactions{display:flex;gap:8px;justify-content:flex-end;margin-top:18px;padding-top:14px;border-top:1px solid var(--gray-100);}
        .field{margin-bottom:14px;}
        .field label{display:block;font-size:11.5px;font-weight:600;color:var(--gray-600);margin-bottom:5px;}
        .field-row{display:flex;gap:10px;}
        .field-row .field{flex:1;}

        /* ══ AVATAR SMALL ════════════════════════════════════════════════ */
        .av-sm{width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10.5px;font-weight:700;flex-shrink:0;}

        /* ══ SCROLLBAR ═══════════════════════════════════════════════════ */
        ::-webkit-scrollbar{width:5px;height:5px;}
        ::-webkit-scrollbar-track{background:transparent;}
        ::-webkit-scrollbar-thumb{background:var(--gray-200);border-radius:10px;}
        ::-webkit-scrollbar-thumb:hover{background:var(--gray-300);}

        /* ══ MOBILE ══════════════════════════════════════════════════════ */
        .hamburger{display:none;align-items:center;justify-content:center;width:34px;height:34px;border:1px solid var(--gray-200);background:var(--gray-50);border-radius:var(--radius-sm);cursor:pointer;flex-shrink:0;padding:0;color:var(--gray-600);}
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.55);z-index:190;}
        .sidebar-overlay.open{display:block;}
        @media(max-width:768px){
            .hamburger{display:flex;}
            .topnav{padding:0 14px;gap:8px;}
            .ntab{display:none;}
            .role-badge{display:none;}
            .layout{display:block;}
            .sidebar{position:fixed;left:0;top:54px;height:calc(100vh - 54px);z-index:200;transform:translateX(-100%);transition:transform .25s ease;box-shadow:6px 0 24px rgba(0,0,0,.25);}
            .sidebar.open{transform:translateX(0);}
            .content{padding:14px;}
            .card{overflow-x:auto;}
            .modal{width:calc(100vw - 32px);max-width:460px;}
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
$club     = \App\Models\Club::first();
$_unreadN = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
$_unreadM = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->whereNull('group_id')->count()
          + \App\Models\Message::whereHas('group', fn($q) => $q->whereHas('members', fn($q2) => $q2->where('user_id', auth()->id())))->where('sender_id', '!=', auth()->id())->where('is_read', false)->count();
@endphp

<nav class="topnav">
    <a href="{{ route('trainer.dashboard') }}" class="logo">
        <div style="width:32px;height:32px;border-radius:50%;overflow:hidden;border:2px solid rgba(255,255,255,.4);box-shadow:0 0 0 2px rgba(26,158,92,.5),0 2px 8px rgba(0,0,0,.25);flex-shrink:0;">
            <img src="/images/goalstack_logo.png" alt="GoalHub" style="width:100%;height:100%;object-fit:contain;display:block;transform:scale(1.35);">
        </div>
        GoalHub
    </a>
    <button class="hamburger" id="sidebarToggle" aria-label="{{ __('Menu') }}">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M2 4h12M2 8h12M2 12h12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
    </button>
    <span class="role-badge">{{ auth()->user()->role === 'assistant_trainer' ? __('Asistent Trajner') : __('Trajner') }}</span>

    <a href="{{ route('trainer.dashboard') }}" class="ntab {{ $mod==='dashboard' ? 'act':'' }}">{{ __('Dashboard') }}</a>

    <a href="{{ route('trainer.communication.notifications') }}" class="nav-icon-btn" style="position:relative;margin-left:10px;">
        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" style="color:rgba(255,255,255,.85);">
            <path d="M7.5 1.5a4.5 4.5 0 014.5 4.5v2l1 2H2L3 8V6A4.5 4.5 0 017.5 1.5z" stroke="currentColor" stroke-width="1.3" fill="none" stroke-linejoin="round"/>
            <path d="M6 12a1.5 1.5 0 003 0" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
        </svg>
        @if($_unreadN > 0)
        <span style="position:absolute;top:3px;right:3px;background:#e24b4a;color:#fff;border-radius:10px;padding:0 4px;font-size:9px;font-weight:700;line-height:15px;min-width:15px;text-align:center;">{{ $_unreadN }}</span>
        @endif
    </a>

    <a href="{{ route('trainer.communication.index') }}" class="nav-icon-btn" style="position:relative;">
        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" style="color:rgba(255,255,255,.85);">
            <path d="M2 2.5h11a1 1 0 011 1v7a1 1 0 01-1 1H2a1 1 0 01-1-1v-7a1 1 0 011-1z" stroke="currentColor" stroke-width="1.3" fill="none"/>
            <path d="M1.5 3l6 4.5L13.5 3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
        </svg>
        @if($_unreadM > 0)
        <span style="position:absolute;top:3px;right:3px;background:#e24b4a;color:#fff;border-radius:10px;padding:0 4px;font-size:9px;font-weight:700;line-height:15px;min-width:15px;text-align:center;">{{ $_unreadM }}</span>
        @endif
    </a>

    <div class="nav-right">
        <a href="{{ route('lang.switch', app()->getLocale() === 'sq' ? 'en' : 'sq') }}"
           style="display:flex;align-items:center;gap:4px;padding:4px 8px;border-radius:6px;font-size:11px;font-weight:600;text-decoration:none;background:rgba(255,255,255,.12);border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.85);transition:all .15s;margin-right:4px;"
           onmouseover="this.style.background='rgba(255,255,255,.2)';this.style.color='#fff'"
           onmouseout="this.style.background='rgba(255,255,255,.12)';this.style.color='rgba(255,255,255,.85)'">
            @if(app()->getLocale() === 'sq')<span>EN</span>@else<span>SQ</span>@endif
        </a>
        <img src="/images/foto9.png" aria-hidden="true"
             style="height:54px;width:auto;object-fit:cover;object-position:center;display:block;pointer-events:none;">
    </div>
</nav>

<div class="layout">
<aside class="sidebar">
    <div class="club-block">
        @if($club?->logo)
            <img src="{{ Storage::url($club->logo) }}" alt="{{ $club->name }}"
                 style="width:38px;height:38px;border-radius:6px;object-fit:contain;flex-shrink:0;">
        @else
            <div class="club-logo">
                {{ strtoupper(substr($club?->abbreviation ?? $club?->name ?? 'FC', 0, 2)) }}
            </div>
        @endif
        <div>
            <div class="club-name">{{ $club?->name ?? 'GoalHub' }}</div>
            <div class="module-label">@yield('module-label', __('Dashboard'))</div>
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



    <div class="modules-wrap">

    {{-- Ekipi im --}}
    <div class="module {{ $mod==='ekipi' ? 'active' : '' }}">
    <button class="mod-head" data-key="ekipi">
        <div class="mod-icon-wrap" style="background:#1a9e5c;">
            <svg class="mod-icon" viewBox="0 0 13 13" fill="none">
                <circle cx="3.5" cy="4.5" r="1.8" stroke="currentColor" stroke-width="1.2"/>
                <circle cx="9.5" cy="4.5" r="1.8" stroke="currentColor" stroke-width="1.2"/>
                <path d="M1 11c0-1.8 1.1-2.8 2.5-2.8s2.5 1 2.5 2.8M7 11c0-1.8 1.1-2.8 2.5-2.8S12 9.2 12 11" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
            </svg>
        </div>
        {{ __('Ekipi im') }}
        <svg class="mod-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="mod-body">
        <a href="{{ route('trainer.team.index') }}" class="mod-sub {{ request()->routeIs('trainer.team.index') ? 'act':'' }}">{{ __('Lista e lojtarëve') }}</a>
        <a href="{{ route('trainer.team.ratings') }}" class="mod-sub {{ request()->routeIs('trainer.team.ratings','trainer.team.rate') ? 'act':'' }}">{{ __('Vlerësimet e Lojtarëve') }}</a>
    </div>
    </div>

    {{-- Stërvitjet --}}
    <div class="module {{ $mod==='stervitjet' ? 'active' : '' }}">
    <button class="mod-head" data-key="stervitjet">
        <div class="mod-icon-wrap" style="background:#185fa5;">
            <svg class="mod-icon" viewBox="0 0 13 13" fill="none">
                <rect x="1.5" y="3" width="10" height="7.5" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
                <path d="M4.5 3V2M8.5 3V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
                <path d="M4 7l1.5 1.5L9 5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        {{ __('Stërvitjet') }}
        <svg class="mod-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="mod-body">
        <a href="{{ route('trainer.trainings.index') }}" class="mod-sub {{ request()->routeIs('trainer.trainings.index','trainer.trainings.show','trainer.trainings.attendance') ? 'act':'' }}">{{ __('Lista stërvitjeve') }}</a>
        @if(auth()->user()->role !== 'assistant_trainer')
        <a href="{{ route('trainer.trainings.create') }}" class="mod-sub {{ request()->routeIs('trainer.trainings.create','trainer.trainings.edit') ? 'act':'' }}">{{ __('Shto stërvitje') }}</a>
        @endif
    </div>
    </div>

    {{-- Ndeshjet --}}
    <div class="module {{ $mod==='ndeshjet' ? 'active' : '' }}">
    <button class="mod-head" data-key="ndeshjet">
        <div class="mod-icon-wrap" style="background:#d97706;">
            <svg class="mod-icon" viewBox="0 0 13 13" fill="none">
                <circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.2"/>
                <path d="M4 4l1.5 2.5L4 9M9 4L7.5 6.5 9 9" stroke="currentColor" stroke-width="1.1" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        {{ __('Ndeshjet') }}
        <svg class="mod-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="mod-body">
        <a href="{{ route('trainer.matches.index') }}" class="mod-sub {{ request()->routeIs('trainer.matches.*') ? 'act':'' }}">{{ __('Lista ndeshjeve') }}</a>
    </div>
    </div>

    {{-- Mjeku --}}
    <div class="module {{ $mod==='mjekesoria' ? 'active' : '' }}">
    <button class="mod-head" data-key="mjekesoria">
        <div class="mod-icon-wrap" style="background:#dc2626;">
            <svg class="mod-icon" viewBox="0 0 13 13" fill="none">
                <rect x="1" y="1.5" width="11" height="10" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
                <path d="M6.5 4v5M4 6.5h5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
            </svg>
        </div>
        {{ __('Mjeku') }}
        @if($activeInjuries > 0)<span class="sbadge">{{ $activeInjuries }}</span>@endif
        <svg class="mod-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="mod-body">
        <a href="{{ route('trainer.medical.index') }}" class="mod-sub {{ request()->routeIs('trainer.medical.index','trainer.medical.show','trainer.medical.edit') ? 'act':'' }}">{{ __('Lëndimet') }}</a>
        @if(auth()->user()->role !== 'assistant_trainer')
        <a href="{{ route('trainer.medical.create') }}" class="mod-sub {{ request()->routeIs('trainer.medical.create') ? 'act':'' }}">{{ __('Regjistro lëndim') }}</a>
        @endif
    </div>
    </div>

    {{-- Akademia --}}
    <div class="module {{ $mod==='akademia' ? 'active' : '' }}">
    <button class="mod-head" data-key="akademia">
        <div class="mod-icon-wrap" style="background:#534ab7;">
            <svg class="mod-icon" viewBox="0 0 13 13" fill="none">
                <rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
                <path d="M4 5.5h5M4 7.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
            </svg>
        </div>
        {{ __('Akademia') }}
        <svg class="mod-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="mod-body">
        <a href="{{ route('trainer.academy.index') }}"    class="mod-sub {{ request()->routeIs('trainer.academy.index','trainer.academy.show','trainer.academy.create','trainer.academy.edit') ? 'act':'' }}">{{ __('Libraria') }}</a>
        <a href="{{ route('trainer.academy.videos') }}"   class="mod-sub {{ request()->routeIs('trainer.academy.videos') ? 'act':'' }}">{{ __('Video strategjia') }}</a>
        <a href="{{ route('trainer.academy.sessions') }}" class="mod-sub {{ request()->routeIs('trainer.academy.sessions') ? 'act':'' }}">{{ __('Planet e sesioneve') }}</a>
        <a href="{{ route('trainer.tactical.index') }}"   class="mod-sub {{ request()->routeIs('trainer.tactical.*') ? 'act':'' }}">{{ __('Tavola Taktike') }}</a>
        <a href="{{ route('trainer.drills.index') }}"     class="mod-sub {{ request()->routeIs('trainer.drills.*') ? 'act':'' }}">🏋️ {{ __('Stërvitjet') }}</a>
    </div>
    </div>

    {{-- Komunikimet --}}
    <div class="module {{ $mod==='komunikimet' ? 'active' : '' }}">
    <button class="mod-head" data-key="komunikimet">
        <div class="mod-icon-wrap" style="background:#0ea5e9;">
            <svg class="mod-icon" viewBox="0 0 13 13" fill="none">
                <path d="M2 3h9a1 1 0 011 1v4.5a1 1 0 01-1 1H4L1.5 11V4a1 1 0 011-1z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/>
            </svg>
        </div>
        {{ __('Komunikimet') }}
        @if($unreadM + $unreadG + $unreadNotif > 0)<span class="sbadge">{{ $unreadM + $unreadG + $unreadNotif }}</span>@endif
        <svg class="mod-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="mod-body">
        <a href="{{ route('trainer.communication.index') }}" class="mod-sub {{ request()->routeIs('trainer.communication.index','trainer.communication.conversation') ? 'act':'' }}">
            {{ __('Mesazhet') }}
            @if($unreadM > 0)<span class="sbadge" style="background:#185fa5;">{{ $unreadM }}</span>@endif
        </a>
        <a href="{{ route('trainer.communication.channel') }}" class="mod-sub {{ request()->routeIs('trainer.communication.channel*') ? 'act':'' }}">{{ __('Kanali i ekipit') }}</a>
        <a href="{{ route('trainer.groups.index') }}" class="mod-sub {{ request()->routeIs('trainer.groups.*') ? 'act':'' }}">
            {{ __('Grupet') }}
            @if($unreadG > 0)<span class="sbadge">{{ $unreadG }}</span>@endif
        </a>
        <a href="{{ route('trainer.communication.notifications') }}" class="mod-sub {{ request()->routeIs('trainer.communication.notifications') ? 'act':'' }}">
            {{ __('Njoftimet') }}
            @if($unreadNotif > 0)<span class="sbadge" style="background:#e24b4a;">{{ $unreadNotif }}</span>@endif
        </a>
    </div>
    </div>

    {{-- Cilësimet --}}
    <div class="module {{ $mod==='cilesimet' ? 'active' : '' }}">
    <button class="mod-head" data-key="cilesimet">
        <div class="mod-icon-wrap" style="background:#6b7280;">
            <svg class="mod-icon" viewBox="0 0 13 13" fill="none">
                <circle cx="6.5" cy="6.5" r="2" stroke="currentColor" stroke-width="1.2"/>
                <path d="M6.5 1.5v1.2M6.5 10.3v1.2M1.5 6.5h1.2M10.3 6.5h1.2M3.1 3.1l.85.85M9.05 9.05l.85.85M9.9 3.1l-.85.85M3.95 9.05l-.85.85" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
            </svg>
        </div>
        {{ __('Cilësimet') }}
        <svg class="mod-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="mod-body">
        <a href="{{ route('trainer.settings.index') }}" class="mod-sub {{ request()->routeIs('trainer.settings.*') ? 'act':'' }}">{{ __('Cilësimet e llogarisë') }}</a>
    </div>
    </div>

    </div>{{-- /modules-wrap --}}

    <div class="sidebar-spacer"></div>

    <div class="user-block">
        <div class="user-row">
            <div class="user-av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div style="min-width:0;flex:1;">
                <div class="user-name" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role_label ?? (auth()->user()->role === 'assistant_trainer' ? __('Asistent Trajner') : __('Trajner Kryesor')) }}</div>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-btn">
                <svg viewBox="0 0 14 14" fill="none"><path d="M5.5 12H3a1 1 0 01-1-1V3a1 1 0 011-1h2.5M10 9.5l2.5-2.5L10 4.5M12.5 7H5.5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/></svg>
                {{ __('Dil nga llogaria') }}
            </button>
        </form>
    </div>
</aside>

<main class="content">
    @if(auth()->user()->role === 'administrator')
    <div style="display:flex;align-items:center;gap:10px;background:#fff8e6;border:1px solid #f5d87a;border-left:3px solid #f5a623;border-radius:8px;padding:9px 14px;margin-bottom:16px;font-size:11.5px;color:#7a4f00;">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink:0;"><circle cx="7" cy="7" r="6" fill="#f5a623"/><path d="M7 4v3M7 9.5v.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
        <span>{{ __('Duke parë si') }} <strong>{{ __('Trajner') }}</strong> — {{ __('jeni i kyçur si Administrator.') }}</span>
        <a href="{{ route('admin.dashboard') }}" style="margin-left:auto;font-size:11px;font-weight:700;color:#f5a623;text-decoration:none;white-space:nowrap;">{{ __('← Kthehu te Admin') }}</a>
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
(function () {
    document.querySelectorAll('.mod-head[data-key]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var module = this.closest('.module');
            var isActive = module.classList.contains('active');
            document.querySelectorAll('.module').forEach(function (m) {
                m.classList.remove('active');
            });
            if (!isActive) {
                module.classList.add('active');
            }
        });
    });
})();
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
