<!DOCTYPE html>
<html lang="sq">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — GoalHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* ── Reset & Base ─────────────────────────────── */
        [x-cloak]{display:none!important;}
        *{box-sizing:border-box;margin:0;padding:0;}
        html{-webkit-font-smoothing:antialiased;}
        body{
            font-family: -apple-system, BlinkMacSystemFont, 'Inter', 'Segoe UI', sans-serif;
            font-size: 13px;
            background: #EEEEEE;
            color: #111827;
            line-height: 1.5;
        }

        /* ── Design Tokens ────────────────────────────── */
        :root {
            --green:        #1a9e5c;
            --green-dark:   #0d6b3e;
            --green-light:  #ecfdf5;
            --green-mid:    #d1fae5;
            --blue:         #185fa5;
            --blue-light:   #eff6ff;
            --red:          #dc2626;
            --red-light:    #fef2f2;
            --orange:       #d97706;
            --orange-light: #fffbeb;
            --purple:       #534ab7;
            --purple-light: #f0f0ff;
            --gray-50:      #f9fafb;
            --gray-100:     #f3f4f6;
            --gray-200:     #e5e7eb;
            --gray-300:     #d1d5db;
            --gray-400:     #9ca3af;
            --gray-500:     #6b7280;
            --gray-600:     #4b5563;
            --gray-700:     #374151;
            --gray-900:     #111827;
            --shadow-xs:    0 1px 2px rgba(0,0,0,.05);
            --shadow-sm:    0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.04);
            --shadow-md:    0 4px 6px rgba(0,0,0,.07), 0 2px 4px rgba(0,0,0,.04);
            --shadow-lg:    0 10px 15px rgba(0,0,0,.08), 0 4px 6px rgba(0,0,0,.04);
            --shadow-xl:    0 20px 25px rgba(0,0,0,.1), 0 10px 10px rgba(0,0,0,.04);
            --radius-sm:    6px;
            --radius:       8px;
            --radius-md:    10px;
            --radius-lg:    12px;
            --radius-xl:    16px;
        }

        /* ── Top Navigation ───────────────────────────── */
        .topnav {
            background: #055E68;
            border-bottom: 1px solid rgba(255,255,255,.1);
            border-radius: 0 0 12px 12px;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 2px;
            height: 52px;
            position: sticky;
            top: 0;
            z-index: 200;
            box-shadow: var(--shadow-xs);
        }
        .logo {
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-right: 16px;
            flex-shrink: 0;
            text-decoration: none;
            letter-spacing: -.3px;
        }
        .logo-box {
            width: 28px;
            height: 28px;
            background: linear-gradient(135deg, #1a9e5c, #0d6b3e);
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 4px rgba(26,158,92,.3);
        }
        .logo-box svg { width: 15px; height: 15px; }

        .ntab {
            padding: 5px 11px;
            border-radius: var(--radius-sm);
            font-size: 12.5px;
            font-weight: 500;
            color: rgba(255,255,255,.75);
            cursor: pointer;
            border: none;
            background: none;
            white-space: nowrap;
            transition: all .15s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            position: relative;
        }
        .ntab:hover { background: rgba(255,255,255,.12); color: #fff; }
        .ntab.act {
            background: rgba(255,255,255,.18);
            color: #fff;
            font-weight: 600;
        }
        .ntab.act::after {
            content: '';
            position: absolute;
            bottom: -13px;
            left: 50%;
            transform: translateX(-50%);
            width: 24px;
            height: 2px;
            background: #fff;
            border-radius: 2px 2px 0 0;
        }

        .nav-right { margin-left: auto; display: flex; align-items: center; gap: 6px; flex-shrink: 0; }

        .nav-icon-btn {
            width: 32px;
            height: 32px;
            border-radius: var(--radius-sm);
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.2);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            text-decoration: none;
            transition: all .15s;
            color: rgba(255,255,255,.8);
        }
        .nav-icon-btn:hover { background: rgba(255,255,255,.2); color: #fff; }
        .notif-dot {
            width: 7px; height: 7px;
            border-radius: 50%;
            background: var(--red);
            position: absolute;
            top: 4px; right: 4px;
            border: 1.5px solid #fff;
        }

        /* ── Avatar (nav) ─────────────────────────────── */
        .av-nav {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--green-light), var(--green-mid));
            color: var(--green-dark);
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--green-mid);
            cursor: pointer;
            flex-shrink: 0;
            text-decoration: none;
            transition: box-shadow .15s;
        }
        .av-nav:hover { box-shadow: 0 0 0 3px var(--green-mid); }

        /* ── Layout ───────────────────────────────────── */
        .layout {
            display: grid;
            grid-template-columns: 200px 1fr;
            min-height: calc(100vh - 52px);
        }

        /* ── Sidebar ──────────────────────────────────── */
        .sidebar {
            background: #055E68;
            padding: 12px 10px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 52px;
            height: calc(100vh - 52px);
            overflow-y: auto;
            overflow-x: hidden;
        }
        .sidebar::-webkit-scrollbar { width: 3px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(26,158,92,.2); border-radius: 10px; }

        .club-block {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 10px 10px 8px;
            margin-bottom: 4px;
            border-bottom: 1px solid rgba(255,255,255,.4);
        }
        .club-logo {
            width: 34px; height: 34px;
            border-radius: var(--radius-sm);
            background: linear-gradient(135deg, var(--green-light), var(--green-mid));
            border: 1px solid var(--green-mid);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 700;
            color: var(--green-dark);
            flex-shrink: 0;
        }
        .club-name { font-size: 12px; font-weight: 700; color: #f1f5f9; }
        .module-label { font-size: 10px; color: #a8c5c9; margin-top: 1px; }

        .shead {
            font-size: 9.5px;
            font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: 8px 10px 4px;
            margin-top: 6px;
        }
        .sitem {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 10px;
            border-radius: var(--radius-sm);
            font-size: 12.5px;
            color: var(--gray-500);
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            transition: all .14s ease;
            text-decoration: none;
            position: relative;
        }
        .sitem:hover { background: var(--gray-50); color: var(--gray-700); }
        .sitem.act {
            background: var(--gray-900);
            color: #fff;
            font-weight: 600;
        }
        .sitem svg { width: 14px; height: 14px; flex-shrink: 0; opacity: .5; transition: opacity .14s; }
        .sitem:hover svg { opacity: .7; }
        .sitem.act svg { opacity: 1; filter: brightness(10); }

        .sbadge {
            margin-left: auto;
            background: var(--red);
            color: #fff;
            font-size: 9px;
            border-radius: 20px;
            padding: 1px 6px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .sbadge-y {
            margin-left: auto;
            background: var(--orange);
            color: #fff;
            font-size: 9px;
            border-radius: 20px;
            padding: 1px 6px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .sbadge-g {
            margin-left: auto;
            background: var(--green);
            color: #fff;
            font-size: 9px;
            border-radius: 20px;
            padding: 1px 6px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .sidebar-spacer { flex: 1; }

        /* User block at bottom of sidebar */
        .user-block {
            border-top: 1px solid rgba(26,158,92,.12);
            padding-top: 10px;
            margin-top: 8px;
        }
        .user-row {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 7px 8px;
            border-radius: var(--radius-sm);
        }
        .user-av {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1a9e5c, #0d6b3e);
            color: #fff;
            font-size: 9.5px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 6px rgba(26,158,92,.3);
        }
        .user-name { font-size: 11.5px; font-weight: 600; color: #e2e8f0; }
        .user-role { font-size: 10px; color: #a8c5c9; }
        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 6px 10px;
            border-radius: var(--radius-sm);
            font-size: 12px;
            color: #a8c5c9;
            cursor: pointer;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            transition: background .14s;
            font-family: inherit;
        }
        .logout-btn:hover { background: rgba(220,38,38,.15); color: #fca5a5; }
        .logout-btn svg { width: 13px; height: 13px; opacity: .7; }

        /* ── Main Content ─────────────────────────────── */
        .content {
            padding: 22px 24px;
            min-width: 0;
        }

        /* ── Flash Messages ───────────────────────────── */
        .flash-ok {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--green-light);
            border: 1px solid var(--green-mid);
            border-left: 3px solid var(--green);
            border-radius: var(--radius);
            padding: 10px 14px;
            font-size: 12.5px;
            color: var(--green-dark);
            margin-bottom: 16px;
            animation: slideDown .2s ease;
        }
        .flash-err {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            background: var(--red-light);
            border: 1px solid #fecaca;
            border-left: 3px solid var(--red);
            border-radius: var(--radius);
            padding: 10px 14px;
            font-size: 12.5px;
            color: #991b1b;
            margin-bottom: 16px;
            animation: slideDown .2s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── Cards ────────────────────────────────────── */
        .card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            overflow: hidden;
            box-shadow: var(--shadow-xs);
        }
        .card-head {
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--gray-50);
        }
        .card-title {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--gray-700);
        }

        /* ── Stat Cards ───────────────────────────────── */
        .stat-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: 14px 16px;
            box-shadow: var(--shadow-xs);
            transition: box-shadow .2s, transform .2s;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--gray-100);
            border-radius: var(--radius-md) var(--radius-md) 0 0;
        }
        .stat-card.green::before  { background: linear-gradient(90deg, var(--green), #34d399); }
        .stat-card.blue::before   { background: linear-gradient(90deg, var(--blue), #60a5fa); }
        .stat-card.red::before    { background: linear-gradient(90deg, var(--red), #f87171); }
        .stat-card.orange::before { background: linear-gradient(90deg, var(--orange), #fbbf24); }
        .stat-card.purple::before { background: linear-gradient(90deg, var(--purple), #a78bfa); }
        .stat-label {
            font-size: 10.5px;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-bottom: 6px;
            font-weight: 600;
        }
        .stat-val {
            font-size: 26px;
            font-weight: 700;
            color: var(--gray-900);
            line-height: 1;
            letter-spacing: -.5px;
        }
        .stat-sub {
            font-size: 11px;
            margin-top: 5px;
            color: var(--gray-400);
        }

        /* ── Table ────────────────────────────────────── */
        .tbl { width: 100%; border-collapse: collapse; }
        .tbl thead { background: var(--gray-50); }
        .tbl th {
            font-size: 10.5px;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: .07em;
            padding: 9px 14px;
            border-bottom: 1px solid var(--gray-200);
            text-align: left;
            font-weight: 600;
            white-space: nowrap;
        }
        .tbl td {
            padding: 10px 14px;
            border-bottom: 1px solid var(--gray-100);
            font-size: 12.5px;
            color: var(--gray-500);
            vertical-align: middle;
        }
        .tbl tr:last-child td { border-bottom: none; }
        .tbl tbody tr { transition: background .1s; }
        .tbl tbody tr:hover td { background: var(--gray-50); color: var(--gray-700); }
        .tbl td.name { color: var(--gray-900); font-weight: 600; }

        /* ── Avatar Small ─────────────────────────────── */
        .av-sm {
            width: 30px; height: 30px;
            border-radius: 50%;
            font-size: 10px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* ── Pills / Badges ───────────────────────────── */
        .pill {
            display: inline-flex;
            align-items: center;
            border-radius: 20px;
            font-size: 10.5px;
            font-weight: 600;
            padding: 2px 9px;
            white-space: nowrap;
        }
        .pill-g  { background: var(--green-light); color: var(--green-dark); }
        .pill-r  { background: var(--red-light);   color: #991b1b; }
        .pill-y  { background: var(--orange-light); color: #92400e; }
        .pill-b  { background: var(--blue-light);  color: #1e40af; }
        .pill-p  { background: var(--purple-light);color: #3730a3; }
        .pill-gr { background: var(--gray-100);    color: var(--gray-600); }

        /* ── Buttons ──────────────────────────────────── */
        .btn {
            padding: 7px 16px;
            border-radius: var(--radius-sm);
            font-size: 12.5px;
            font-weight: 600;
            background: var(--green);
            color: #fff;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all .15s;
            box-shadow: 0 1px 2px rgba(26,158,92,.25);
            font-family: inherit;
        }
        .btn:hover {
            background: var(--green-dark);
            box-shadow: 0 2px 4px rgba(26,158,92,.3);
            transform: translateY(-1px);
        }
        .btn:active { transform: translateY(0); }

        .btn-o {
            padding: 6px 13px;
            border-radius: var(--radius-sm);
            font-size: 12.5px;
            font-weight: 500;
            background: #fff;
            color: var(--gray-600);
            border: 1px solid var(--gray-300);
            cursor: pointer;
            white-space: nowrap;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all .15s;
            font-family: inherit;
        }
        .btn-o:hover {
            background: var(--gray-50);
            border-color: var(--gray-400);
            color: var(--gray-800);
        }

        .btn-r {
            padding: 7px 14px;
            border-radius: var(--radius-sm);
            font-size: 12.5px;
            font-weight: 600;
            background: var(--red);
            color: #fff;
            border: none;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all .15s;
            font-family: inherit;
            box-shadow: 0 1px 2px rgba(220,38,38,.2);
        }
        .btn-r:hover { background: #b91c1c; transform: translateY(-1px); }

        /* ── Form Controls ────────────────────────────── */
        .input {
            width: 100%;
            padding: 8px 11px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--gray-300);
            background: #fff;
            color: var(--gray-900);
            font-size: 12.5px;
            font-family: inherit;
            transition: all .15s;
        }
        .input:focus {
            outline: none;
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(26,158,92,.1);
        }
        .input:disabled { background: var(--gray-50); color: var(--gray-400); cursor: not-allowed; }
        .input::placeholder { color: var(--gray-400); }

        .select {
            padding: 7px 10px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--gray-300);
            background: #fff;
            color: var(--gray-900);
            font-size: 12.5px;
            font-family: inherit;
            transition: all .15s;
            cursor: pointer;
        }
        .select:focus {
            outline: none;
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(26,158,92,.1);
        }

        /* ── Modals ───────────────────────────────────── */
        .modal-bg {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(17,24,39,.45);
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
            z-index: 500;
            animation: fadeIn .15s ease;
        }
        .modal-bg.open { display: flex; }
        @keyframes fadeIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }
        .modal {
            background: #fff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-200);
            padding: 24px;
            width: 440px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--shadow-xl);
            animation: scaleIn .18s ease;
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(.96) translateY(4px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        .modal h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--gray-900);
        }
        .modal-close {
            float: right;
            background: none;
            border: none;
            font-size: 20px;
            color: var(--gray-400);
            cursor: pointer;
            line-height: 1;
            padding: 0 4px;
            transition: color .15s;
        }
        .modal-close:hover { color: var(--gray-700); }
        .mactions {
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px solid var(--gray-100);
        }

        /* ── Form Fields ──────────────────────────────── */
        .field { margin-bottom: 12px; }
        .field label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--gray-600);
            margin-bottom: 4px;
        }
        .field-row { display: flex; gap: 10px; }
        .field-row .field { flex: 1; }

        /* ── Divider ──────────────────────────────────── */
        .divider { height: 1px; background: var(--gray-100); margin: 14px 0; }

        /* ── Section label ────────────────────────────── */
        .section-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-bottom: 10px;
        }

        /* ── Scrollbar ────────────────────────────────── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--gray-200); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gray-300); }

        /* ── Pagination ───────────────────────────────── */
        .pagination { display: flex; gap: 4px; align-items: center; }
        nav[role="navigation"] { display: flex; align-items: center; gap: 4px; }
        nav[role="navigation"] span > span,
        nav[role="navigation"] a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 30px;
            height: 30px;
            padding: 0 8px;
            border-radius: var(--radius-sm);
            font-size: 12px;
            color: var(--gray-500);
            border: 1px solid var(--gray-200);
            background: #fff;
            text-decoration: none;
            transition: all .15s;
        }
        nav[role="navigation"] a:hover { background: var(--gray-50); color: var(--gray-700); }
        nav[role="navigation"] span[aria-current] span {
            background: var(--green);
            color: #fff;
            border-color: var(--green);
            font-weight: 600;
        }

        /* ── Tooltip ──────────────────────────────────── */
        [data-tip] { position: relative; }
        [data-tip]:hover::after {
            content: attr(data-tip);
            position: absolute;
            bottom: calc(100% + 6px);
            left: 50%;
            transform: translateX(-50%);
            background: var(--gray-900);
            color: #fff;
            font-size: 10.5px;
            padding: 4px 8px;
            border-radius: var(--radius-sm);
            white-space: nowrap;
            pointer-events: none;
            z-index: 1000;
        }

        /* ── Empty state ──────────────────────────────── */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 24px;
            text-align: center;
            color: var(--gray-400);
        }
        .empty-state svg { margin-bottom: 12px; opacity: .4; }
        .empty-state .empty-title { font-size: 13px; font-weight: 600; color: var(--gray-500); margin-bottom: 4px; }
        .empty-state .empty-sub { font-size: 12px; }

        /* ── Danger zone ──────────────────────────────── */
        .danger-zone {
            border: 1px solid #fecaca;
            border-radius: var(--radius-md);
            overflow: hidden;
        }
        .danger-zone .card-head { background: #fff5f5; border-color: #fecaca; }
        .danger-zone .card-title { color: #b91c1c; }

        /* ── Accordion Sidebar ────────────────────────── */
        .acc-head {
            display: flex; align-items: center; gap: 8px;
            padding: 7px 10px; border-radius: var(--radius-sm);
            font-size: 12.5px; font-weight: 500; color: #4b5563;
            cursor: pointer; border: none; background: none;
            width: 100%; text-align: left; transition: all .14s ease;
        }
        .acc-head:hover { background: rgba(26,158,92,.08); color: #111827; }
        .acc-head.open  { color: #111827; }
        .acc-head.active { background: rgba(26,158,92,.08); color: #111827; font-weight: 600; border-left: 3px solid #1a9e5c; }
        .acc-head.active:hover { background: rgba(26,158,92,.08); }
        .acc-icon { width: 14px; height: 14px; flex-shrink: 0; opacity: .85; transition: opacity .14s; }
        .acc-head:hover .acc-icon, .acc-head.open .acc-icon, .acc-head.active .acc-icon { opacity: 1; }
        .acc-arrow {
            margin-left: auto; width: 10px; height: 10px; flex-shrink: 0;
            opacity: .35; transition: transform .18s ease, opacity .14s;
        }
        .acc-head.open .acc-arrow, .acc-head.active .acc-arrow { transform: rotate(180deg); opacity: .6; }
        .acc-body { display: none; padding: 2px 0 4px 22px; }
        .acc-body.open { display: block; }
        .acc-sub {
            display: flex; align-items: center; gap: 6px;
            padding: 4px 8px; border-radius: var(--radius-sm);
            font-size: 11px; color: #4b5563;
            text-decoration: none; transition: all .12s; white-space: nowrap;
        }
        .acc-sub:hover { background: rgba(26,158,92,.1); color: #0d5c36; }
        .acc-sub.act { background: rgba(26,158,92,.1); color: #0d5c36; font-weight: 600; }
        .acc-sub .sbadge, .acc-sub .sbadge-y { margin-left: auto; }
        .acc-divider { height: 1px; background: rgba(26,158,92,.1); margin: 4px 0; }
        .nav-group { border: 1px solid rgba(26,158,92,.15); border-radius: 8px; overflow: visible; margin-bottom: 5px; background: #ffffff; position: relative; }
        .nav-group:has(.acc-head.active) { border-color: rgba(26,158,92,.35); }
        .nav-group .acc-head { border-radius: 8px; }
        .nav-group .acc-head.active { border-radius: 8px 8px 0 0; }
        .nav-group .acc-body { position: absolute; top: 100%; left: 0; right: 0; z-index: 50; background: #EEEEEE; border-radius: 0 0 8px 8px; border: 1px solid rgba(26,158,92,.35); border-top: none; box-shadow: 0 4px 12px rgba(0,0,0,.12); }

        /* ── Back Button ──────────────────────────────── */
        .btn-back {
            display: inline-flex; align-items: center; gap: 4px;
            margin-bottom: 10px; font-size: 11px; font-weight: 500;
            color: #0d5c36; background: #e8f7f0;
            border: 1px solid #a8dfc4; border-radius: var(--radius-sm);
            padding: 4px 10px; text-decoration: none; transition: background .12s, color .12s;
        }
        .btn-back:hover { background: #d0f0e2; color: #0d5c36; }

        /* ── Print ────────────────────────────────────── */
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
        @media print {
            .topnav,
            .sidebar,
            .back-link,
            .btn, .btn-o,
            form[method="GET"],
            .pagination,
            nav[role="navigation"] { display: none !important; }

            body { background: #fff; }

            .layout { display: block; }

            .content {
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
            }

            .card {
                box-shadow: none !important;
                border: 1px solid #e5e7eb !important;
            }

            .stat-card {
                box-shadow: none !important;
                border: 1px solid #e5e7eb !important;
            }

            a { color: inherit !important; text-decoration: none !important; }
        }
    </style>
@stack('styles')
</head>
<body>

@php
$mod = match(true) {
    request()->routeIs('admin.dashboard')        => 'dashboard',
    request()->routeIs('admin.club.*','admin.club.profili','admin.club.sezoni','admin.club.fushat','admin.competitions.*') => 'klubi',
    request()->routeIs('admin.users.*')          => 'perdoruesit',
    request()->routeIs('admin.players.medical')  => 'mjeku',
    request()->routeIs('admin.players.*')        => 'lojtaret',
    request()->routeIs('admin.matches.*')        => 'ndeshjet',
    request()->routeIs('admin.medical.*','admin.players.medical') => 'mjeku',
    request()->routeIs('admin.teams.*')          => 'ekipet',
    request()->routeIs('admin.finance.*')        => 'financat',
    request()->routeIs('admin.communication.*')  => 'komunikimet',
    request()->routeIs('admin.reports.*')        => 'raportet',
    request()->routeIs('admin.settings.*')       => 'cilesimet',
    default                                      => 'dashboard',
};
$club    = \App\Models\Club::first();
$_unreadN = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
$_unreadM = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->whereNull('group_id')->count()
          + \App\Models\Message::whereHas('group', fn($q) => $q->whereHas('members', fn($q2) => $q2->where('user_id', auth()->id())))->where('sender_id', '!=', auth()->id())->where('is_read', false)->count();
@endphp

{{-- TOP NAV --}}
<nav class="topnav">
    <a href="{{ route('admin.dashboard') }}" class="logo">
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

    <a href="{{ route('admin.dashboard') }}" class="ntab {{ $mod==='dashboard' ? 'act':'' }}">Dashboard</a>

    <a href="{{ route('admin.communication.index') }}" class="nav-icon-btn {{ request()->routeIs('admin.communication.index') ? 'active':'' }}" style="position:relative;margin-left:10px;">
        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" style="color:rgba(255,255,255,.85);">
            <path d="M7.5 1.5a4.5 4.5 0 014.5 4.5v2l1 2H2L3 8V6A4.5 4.5 0 017.5 1.5z" stroke="currentColor" stroke-width="1.3" fill="none" stroke-linejoin="round"/>
            <path d="M6 12a1.5 1.5 0 003 0" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
        </svg>
        @if($_unreadN > 0)
        <span style="position:absolute;top:3px;right:3px;background:#e24b4a;color:#fff;border-radius:10px;padding:0 4px;font-size:9px;font-weight:700;line-height:15px;min-width:15px;text-align:center;">{{ $_unreadN }}</span>
        @endif
    </a>

    <a href="{{ route('admin.communication.messages') }}" class="nav-icon-btn {{ request()->routeIs('admin.communication.messages') ? 'active':'' }}" style="position:relative;">
        <svg width="15" height="15" viewBox="0 0 15 15" fill="none" style="color:rgba(255,255,255,.85);">
            <path d="M2 2.5h11a1 1 0 011 1v7a1 1 0 01-1 1H2a1 1 0 01-1-1v-7a1 1 0 011-1z" stroke="currentColor" stroke-width="1.3" fill="none"/>
            <path d="M1.5 3l6 4.5L13.5 3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
        </svg>
        @if($_unreadM > 0)
        <span style="position:absolute;top:3px;right:3px;background:#e24b4a;color:#fff;border-radius:10px;padding:0 4px;font-size:9px;font-weight:700;line-height:15px;min-width:15px;text-align:center;">{{ $_unreadM }}</span>
        @endif
    </a>

    <div class="nav-right">
        <img src="/images/foto9.png" aria-hidden="true"
             style="height:52px;width:auto;object-fit:cover;object-position:center;display:block;pointer-events:none;">
    </div>
</nav>

<div class="layout">

{{-- SIDEBAR --}}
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
            <div class="module-label">@yield('module-label', 'Dashboard')</div>
        </div>
    </div>

    <div style="padding:0 0 8px;flex-shrink:0;margin-top:-12px;">
        <img src="/images/foto9.png" alt="" aria-hidden="true"
             style="width:100%;height:115px;object-fit:contain;object-position:center top;border-radius:8px;display:block;pointer-events:none;">
    </div>

    @php
        $delayed       = \App\Models\MembershipFee::whereIn('status',['delayed','critical'])->count();
        $unreadN       = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
        $unreadM       = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count();
        $injured       = \App\Models\Player::where('health_status', 'injured')->count();
        $injuryNotifs  = \App\Models\Notification::where('user_id', auth()->id())->where('type','injury_registered')->where('is_read', false)->count();
    @endphp

    {{-- Accordion modules --}}

    {{-- Klubi --}}
    <div class="nav-group">
    <button class="acc-head {{ $mod==='klubi' ? 'active open' : '' }}" id="head-klubi" data-key="klubi">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <path d="M2 11V5.5L6.5 2l4.5 3.5V11" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/>
            <rect x="4.5" y="7.5" width="4" height="3.5" rx=".8" stroke="currentColor" stroke-width="1.1"/>
        </svg>
        Klubi
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='klubi' ? 'open' : '' }}" id="acc-klubi">
        <a href="{{ route('admin.club.profili') }}"        class="acc-sub {{ request()->routeIs('admin.club.profili') ? 'act':'' }}">Profili i klubit</a>
        <a href="{{ route('admin.club.sezoni') }}"         class="acc-sub {{ request()->routeIs('admin.club.sezoni') ? 'act':'' }}">Sezoni</a>
        <a href="{{ route('admin.club.fushat') }}"         class="acc-sub {{ request()->routeIs('admin.club.fushat') ? 'act':'' }}">Fushat e stërvitjes</a>
        <a href="{{ route('admin.competitions.index') }}"  class="acc-sub {{ request()->routeIs('admin.competitions.*') ? 'act':'' }}">Kompeticionet</a>
    </div>
    </div>

    {{-- Ekipet --}}
    <div class="nav-group">
    <button class="acc-head {{ $mod==='ekipet' ? 'active open' : '' }}" id="head-ekipet" data-key="ekipet">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <circle cx="3.5" cy="4.5" r="1.8" stroke="currentColor" stroke-width="1.2"/>
            <circle cx="9.5" cy="4.5" r="1.8" stroke="currentColor" stroke-width="1.2"/>
            <path d="M1 11c0-1.8 1.1-2.8 2.5-2.8s2.5 1 2.5 2.8M7 11c0-1.8 1.1-2.8 2.5-2.8S12 9.2 12 11" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        Ekipet
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='ekipet' ? 'open' : '' }}" id="acc-ekipet">
        <a href="{{ route('admin.teams.index') }}"      class="acc-sub {{ request()->routeIs('admin.teams.index','admin.teams.show','admin.teams.edit','admin.teams.create') ? 'act':'' }}">Lista e ekipeve</a>
        <a href="{{ route('admin.teams.statistics') }}" class="acc-sub {{ request()->routeIs('admin.teams.statistics') ? 'act':'' }}">Statistikat</a>
        <a href="{{ route('admin.teams.transfers') }}"  class="acc-sub {{ request()->routeIs('admin.teams.transfers') ? 'act':'' }}">Transferimet</a>
    </div>
    </div>

    {{-- Lojtarët --}}
    <div class="nav-group">
    <button class="acc-head {{ $mod==='lojtaret' ? 'active open' : '' }}" id="head-lojtaret" data-key="lojtaret">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <circle cx="6.5" cy="4" r="2.3" stroke="currentColor" stroke-width="1.2"/>
            <path d="M1.5 11.5c0-2.5 2.2-4 5-4s5 1.5 5 4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        Lojtarët
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='lojtaret' ? 'open' : '' }}" id="acc-lojtaret">
        <a href="{{ route('admin.players.create') }}"     class="acc-sub {{ request()->routeIs('admin.players.create') ? 'act':'' }}">Regjistro lojtar</a>
        <a href="{{ route('admin.players.index') }}"      class="acc-sub {{ request()->routeIs('admin.players.index','admin.players.show','admin.players.edit') ? 'act':'' }}">Lista e lojtarëve</a>
        <a href="{{ route('admin.players.statistics') }}" class="acc-sub {{ request()->routeIs('admin.players.statistics') ? 'act':'' }}">Statistikat</a>
        <a href="{{ route('admin.players.ratings') }}"    class="acc-sub {{ request()->routeIs('admin.players.ratings') ? 'act':'' }}">Vlerësimet</a>
    </div>
    </div>

    {{-- Ndeshjet --}}
    <div class="nav-group">
    <a href="{{ route('admin.matches.index') }}"
       class="acc-head {{ $mod==='ndeshjet' ? 'active' : '' }}"
       style="text-decoration:none;display:flex;align-items:center;gap:8px;">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <circle cx="6.5" cy="6.5" r="5.5" stroke="currentColor" stroke-width="1.2"/>
            <path d="M4 6.5h5M6.5 4v5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        Ndeshjet
    </a>
    </div>

    {{-- Kartela mjekësore --}}
    <div class="nav-group">
    <a href="{{ route('admin.players.medical') }}"
       class="acc-head {{ $mod==='mjeku' ? 'active' : '' }}"
       style="text-decoration:none;display:flex;align-items:center;gap:8px;">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <rect x="5.5" y="1" width="2" height="11" rx="1" fill="currentColor"/>
            <rect x="1" y="5.5" width="11" height="2" rx="1" fill="currentColor"/>
        </svg>
        Kartela mjekësore
        @if($injuryNotifs > 0)<span class="sbadge" style="background:#e24b4a;">{{ $injuryNotifs }}</span>@endif
    </a>
    </div>

    {{-- Pagesat --}}
    <div class="nav-group">
    <button class="acc-head {{ $mod==='financat' ? 'active open' : '' }}" id="head-financat" data-key="financat">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <rect x="1" y="3" width="11" height="8" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
            <path d="M1 5.5h11" stroke="currentColor" stroke-width="1.2"/>
            <path d="M4 8.5h2M8.5 8.5h.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        Pagesat
        @if($delayed > 0)<span class="sbadge">{{ $delayed }}</span>@endif
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='financat' ? 'open' : '' }}" id="acc-financat">
        <a href="{{ route('admin.finance.fees') }}" class="acc-sub {{ request()->routeIs('admin.finance.fees','admin.finance.show','admin.finance.index') ? 'act':'' }}">
            Lista e pagesave
            @if($delayed > 0)<span class="sbadge">{{ $delayed }}</span>@endif
        </a>
        <a href="{{ route('admin.finance.reports') }}" class="acc-sub {{ request()->routeIs('admin.finance.reports') ? 'act':'' }}">Raporti</a>
    </div>
    </div>

    {{-- Komunikimet --}}
    <div class="nav-group">
    <button class="acc-head {{ $mod==='komunikimet' ? 'active open' : '' }}" id="head-komunikimet" data-key="komunikimet">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <path d="M2 3h9a1 1 0 011 1v4.5a1 1 0 01-1 1H4L1.5 11V4a1 1 0 011-1z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/>
        </svg>
        Komunikimet
        @if($unreadN + $unreadM > 0)<span class="sbadge">{{ $unreadN + $unreadM }}</span>@endif
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='komunikimet' ? 'open' : '' }}" id="acc-komunikimet">
        <a href="{{ route('admin.communication.index') }}"    class="acc-sub {{ request()->routeIs('admin.communication.index') ? 'act':'' }}">
            Njoftimet
            @if($unreadN > 0)<span class="sbadge">{{ $unreadN }}</span>@endif
        </a>
        <a href="{{ route('admin.communication.messages') }}" class="acc-sub {{ request()->routeIs('admin.communication.messages') ? 'act':'' }}">
            Mesazhet direkte
            @if($unreadM > 0)<span class="sbadge" style="background:#185fa5;">{{ $unreadM }}</span>@endif
        </a>
        <a href="{{ route('admin.communication.emails') }}"   class="acc-sub {{ request()->routeIs('admin.communication.emails') ? 'act':'' }}">Emailet automatike</a>
    </div>
    </div>

    {{-- Raportet --}}
    <div class="nav-group">
    <button class="acc-head {{ $mod==='raportet' ? 'active open' : '' }}" id="head-raportet" data-key="raportet">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <path d="M2 11V7M4.5 11V4M7 11V6M9.5 11V2" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
        </svg>
        Raportet
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='raportet' ? 'open' : '' }}" id="acc-raportet">
        <a href="{{ route('admin.reports.index') }}"    class="acc-sub {{ request()->routeIs('admin.reports.index') ? 'act':'' }}">Raportet e lojtarëve</a>
        <a href="{{ route('admin.reports.matches') }}"  class="acc-sub {{ request()->routeIs('admin.reports.matches') ? 'act':'' }}">Raportet e ndeshjeve</a>
        <a href="{{ route('admin.reports.finance') }}"  class="acc-sub {{ request()->routeIs('admin.reports.finance') ? 'act':'' }}">Raporti i pagesave</a>
    </div>
    </div>

    {{-- Përdoruesit --}}
    <div class="nav-group">
    <button class="acc-head {{ $mod==='perdoruesit' ? 'active open' : '' }}" id="head-perdoruesit" data-key="perdoruesit">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <circle cx="5" cy="4" r="2.2" stroke="currentColor" stroke-width="1.2"/>
            <path d="M1 11c0-2.2 1.8-3.5 4-3.5s4 1.3 4 3.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
            <path d="M10 4v4M12 6h-4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        Përdoruesit
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='perdoruesit' ? 'open' : '' }}" id="acc-perdoruesit">
        <a href="{{ route('admin.users.create') }}"   class="acc-sub {{ request()->routeIs('admin.users.create') ? 'act':'' }}">Krijo llogari</a>
        <a href="{{ route('admin.users.roles') }}"    class="acc-sub {{ request()->routeIs('admin.users.roles') ? 'act':'' }}">Rolet</a>
        <a href="{{ route('admin.users.index') }}"    class="acc-sub {{ request()->routeIs('admin.users.index','admin.users.edit') ? 'act':'' }}">Lista e përdoruesve</a>
        <a href="{{ route('admin.users.activity') }}" class="acc-sub {{ request()->routeIs('admin.users.activity') ? 'act':'' }}">Aktiviteti</a>
    </div>
    </div>

    {{-- Cilësimet --}}
    <div class="nav-group">
    <button class="acc-head {{ $mod==='cilesimet' ? 'active open' : '' }}" id="head-cilesimet" data-key="cilesimet">
        <svg class="acc-icon" viewBox="0 0 13 13" fill="none">
            <circle cx="6.5" cy="6.5" r="2" stroke="currentColor" stroke-width="1.2"/>
            <path d="M6.5 1.5v1.2M6.5 10.3v1.2M1.5 6.5h1.2M10.3 6.5h1.2M3.1 3.1l.85.85M9.05 9.05l.85.85M9.9 3.1l-.85.85M3.95 9.05l-.85.85" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        </svg>
        Cilësimet
        <svg class="acc-arrow" viewBox="0 0 10 10" fill="none"><path d="M2 3.5l3 3 3-3" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <div class="acc-body {{ $mod==='cilesimet' ? 'open' : '' }}" id="acc-cilesimet">
        <a href="{{ route('admin.settings.llogaria') }}"  class="acc-sub {{ request()->routeIs('admin.settings.llogaria') ? 'act':'' }}">Cilësimet e llogarisë</a>
        <a href="{{ route('admin.settings.klubi') }}"     class="acc-sub {{ request()->routeIs('admin.settings.klubi') ? 'act':'' }}">Cilësimet e klubit</a>
        <a href="{{ route('admin.settings.sezoni') }}"    class="acc-sub {{ request()->routeIs('admin.settings.sezoni') ? 'act':'' }}">Cilësimet e sezonit</a>
        <a href="{{ route('admin.settings.njoftimet') }}" class="acc-sub {{ request()->routeIs('admin.settings.njoftimet') ? 'act':'' }}">Njoftimet</a>
        <a href="{{ route('admin.settings.siguria') }}"   class="acc-sub {{ request()->routeIs('admin.settings.siguria') ? 'act':'' }}">Siguria</a>
    </div>
    </div>

    <div class="sidebar-spacer"></div>

    {{-- User + logout --}}
    <div class="user-block">
        <div class="user-row">
            <div class="user-av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
            <div style="min-width:0;flex:1;">
                <div class="user-name" style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ auth()->user()->name }}</div>
                <div class="user-role">Administrator</div>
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

{{-- MAIN CONTENT --}}
<main class="content">
    @if(session('success'))
    <div class="flash-ok">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink:0;"><circle cx="7" cy="7" r="6" fill="#1a9e5c"/><path d="M4.5 7l2 2 3-3" stroke="#fff" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="flash-err">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" style="flex-shrink:0;margin-top:1px;"><circle cx="7" cy="7" r="6" fill="#dc2626"/><path d="M7 4v3M7 9.5v.5" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/></svg>
        <div>@foreach((array)session('error') as $e)<div>{{ $e }}</div>@endforeach</div>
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
    document.querySelectorAll('.acc-head[data-key]').forEach(function (head) {
        head.addEventListener('click', function () {
            var key = this.dataset.key;
            var body = document.getElementById('acc-' + key);
            var isOpen = this.classList.contains('open');
            // Close all
            document.querySelectorAll('.acc-head[data-key]').forEach(function (h) {
                h.classList.remove('open');
            });
            document.querySelectorAll('.acc-body').forEach(function (b) {
                b.classList.remove('open');
            });
            // Open clicked (toggle)
            if (!isOpen) {
                this.classList.add('open');
                if (body) body.classList.add('open');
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
