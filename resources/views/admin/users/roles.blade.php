@extends('layouts.admin')
@section('title', __('Menaxhimi i roleve'))
@section('module-label', __('Përdoruesit'))

@section('sidebar-nav')
<div class="shead">{{ __('Nënmodulet') }}</div>
<a href="{{ route('admin.users.index') }}"
   class="sitem {{ request()->routeIs('admin.users.index') && !request()->hasAny(['status','role','team_id','search']) ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="5" cy="4" r="2" stroke="currentColor" stroke-width="1.2"/><path d="M1 11c0-2.2 1.8-4 4-4s4 1.8 4 4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M9.5 6.5c1 .4 1.8 1.4 1.8 2.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><circle cx="9.5" cy="3.5" r="1.5" stroke="currentColor" stroke-width="1.2"/></svg>
    {{ __('Lista e përdoruesve') }}
</a>
<a href="{{ route('admin.users.create') }}"
   class="sitem {{ request()->routeIs('admin.users.create') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="5" cy="4" r="2" stroke="currentColor" stroke-width="1.2"/><path d="M1 11c0-2.2 1.8-4 4-4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M9 7v4M7 9h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Krijo llogarinë') }}
</a>
<a href="{{ route('admin.users.roles') }}"
   class="sitem act">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="3" width="11" height="8" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M4 3V2M9 3V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Menaxhimi i roleve') }}
</a>
<a href="{{ route('admin.users.activity') }}"
   class="sitem">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1.5" width="11" height="10" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M3.5 5h6M3.5 7.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Loga e aktivitetit') }}
</a>
@endsection

@section('content')

@php
$roleLabels = [
    'administrator'    => __('Administrator'),
    'trainer'          => __('Trajner kryesor'),
    'assistant_trainer'=> __('Asistent Trajner'),
    'technical_staff'  => __('Staf Teknik'),
    'player'           => __('Lojtar'),
    'parent'           => __('Prind / Kujdestar'),
    'financier'        => __('Financier'),
];
$rolePills = [
    'administrator'    => 'pill-g',
    'trainer'          => 'pill-g',
    'assistant_trainer'=> 'pill-g',
    'technical_staff'  => 'pill-y',
    'player'           => 'pill-y',
    'parent'           => 'pill-b',
    'financier'        => 'pill-b',
];
$roleAccess = [
    'administrator'    => __('Akses i plotë — të gjithë modulet'),
    'trainer'          => __('Ekipi, stërvitjet, lojtarët, statistikat'),
    'assistant_trainer'=> __('Lexim i moduleve të trajnerit, mesazhe dhe kanal — pa shkrim'),
    'technical_staff'  => __('Lojtarët, stërvitjet, ndeshjet, mjekësia — vetëm lexim, mesazhe me lojtarë'),
    'player'           => __('Profili personal, orari, mesazhet'),
    'parent'           => __('Fëmija, orari, pagesat, komunikimet'),
    'financier'        => __('Pagesat, faturat, raportet financiare'),
];
@endphp

{{-- Page header --}}
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Menaxhimi i roleve') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Rolet e disponueshme dhe qasjet e tyre') }}</div>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div style="background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;padding:10px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
    {{ session('error') }}
</div>
@endif

{{-- Role overview table --}}
<div class="card" style="margin-bottom:12px;border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Rolet e platformës') }}</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ __('Çdo përdorues ka vetëm 1 rol') }}</span>
    </div>
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead>
                <tr>
                    <th style="padding-left:14px;">{{ __('Roli') }}</th>
                    <th>{{ __('Përdoruesit') }}</th>
                    <th>{{ __('Qasja kryesore') }}</th>
                    <th style="padding-right:14px;"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($roleLabels as $key => $label)
                <tr>
                    <td style="padding-left:14px;">
                        <span class="pill {{ $rolePills[$key] ?? 'pill-gr' }}">{{ $label }}</span>
                    </td>
                    <td style="font-size:12px;font-weight:500;color:#1a1a1a;">
                        {{ $roleCounts[$key] ?? 0 }} {{ __('përdorues') }}
                    </td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $roleAccess[$key] ?? '—' }}</td>
                    <td style="padding-right:14px;">
                        <a href="{{ route('admin.users.index', ['role' => $key]) }}" class="btn-o" style="font-size:11px;padding:3px 9px;">
                            {{ __('Shiko listën') }}
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Change role form --}}
<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head"><span class="card-title">{{ __('Ndrysho rolin e një përdoruesi') }}</span></div>
    <div style="padding:14px;">
        <form method="POST" id="changeRoleForm" action="">
        @csrf @method('PATCH')
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Zgjidh përdoruesin *') }}</label>
                <select name="user_select" id="user_select" class="select" style="width:100%;" onchange="updateRoleFormAction(this.value)">
                    <option value="">{{ __('-- Kërko përdoruesin --') }}</option>
                    @foreach($users as $u)
                    <option value="{{ $u->id }}" data-role="{{ $u->role }}">{{ $u->name }} ({{ $u->role_label ?? $roleLabels[$u->role] ?? $u->role }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Rol i ri *') }}</label>
                <select name="role" id="role_new" class="select" style="width:100%;">
                    <option value="">{{ __('-- Zgjidh rolin e ri --') }}</option>
                    @foreach($roleLabels as $val => $lbl)
                    <option value="{{ $val }}">{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div style="background:#fff3e0;border-radius:7px;padding:9px 12px;font-size:11px;color:#633806;margin-bottom:12px;">
            {{ __('Ndryshimi i rolit ndikon direkt në çfarë sheh ky përdorues. Veprimi regjistrohet në log.') }}
        </div>
        <button type="submit" class="btn" id="saveRoleBtn" disabled>{{ __('Ruaj ndryshimin e rolit') }}</button>
        </form>
    </div>
</div>

<script>
function updateRoleFormAction(userId) {
    var form = document.getElementById('changeRoleForm');
    var btn  = document.getElementById('saveRoleBtn');
    if (userId) {
        form.action = '/admin/users/' + userId + '/change-role';
        btn.disabled = false;
        var sel = document.getElementById('user_select');
        var opt = sel.options[sel.selectedIndex];
        var currentRole = opt ? opt.dataset.role : '';
        var roleSelect = document.getElementById('role_new');
        for (var i = 0; i < roleSelect.options.length; i++) {
            if (roleSelect.options[i].value === currentRole) {
                roleSelect.selectedIndex = i;
                break;
            }
        }
    } else {
        form.action = '';
        btn.disabled = true;
    }
}
</script>

@endsection
