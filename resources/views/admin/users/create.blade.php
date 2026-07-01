@extends('layouts.admin')
@section('title', __('Krijo llogari'))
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
   class="sitem {{ request()->routeIs('admin.users.roles') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="3" width="11" height="8" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M4 3V2M9 3V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Menaxhimi i roleve') }}
</a>
<a href="{{ route('admin.users.activity') }}"
   class="sitem {{ request()->routeIs('admin.users.activity') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1.5" width="11" height="10" rx="1.2" stroke="currentColor" stroke-width="1.2"/><path d="M3.5 5h6M3.5 7.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Loga e aktivitetit') }}
</a>
@endsection

@section('content')

{{-- Page header --}}
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div style="margin-bottom:14px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Krijo llogari të re') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Shto një përdorues të ri në platformë') }}</div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

@if($errors->any())
<div style="background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;padding:10px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
    {{ $errors->first() }}
</div>
@endif


<form method="POST" action="{{ route('admin.users.store') }}">
@csrf
<div style="display:grid;grid-template-columns:1fr 340px;gap:12px;align-items:start;">

    {{-- Left: personal data --}}
    <div class="card" style="border:1.5px solid #1a9e5c;">
        <div class="card-head"><span class="card-title">{{ __('Të dhënat personale') }}</span></div>
        <div style="padding:14px;display:flex;flex-direction:column;gap:12px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri i plotë *') }}</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="input" placeholder="{{ __('p.sh. Arben Gashi') }}" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Email adresa *') }}</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="input" placeholder="arben@email.com" style="width:100%;">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Fjalëkalimi *') }}</label>
                    <input type="password" name="password" required
                           class="input" placeholder="{{ __('Minimum 8 karaktere') }}" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Konfirmo fjalëkalimin *') }}</label>
                    <input type="password" name="password_confirmation" required
                           class="input" placeholder="{{ __('Konfirmo fjalëkalimin') }}" style="width:100%;">
                </div>
            </div>
            <div style="background:#f8f8f8;border-radius:7px;padding:10px 12px;font-size:11px;color:#6b6b6b;">
                {{ __('Pas krijimit të llogarisë, përdoruesi mund të hyjë menjëherë me kredencialet e mësipërme.') }}
            </div>
        </div>
    </div>

    {{-- Right: role + team + actions --}}
    <div style="display:flex;flex-direction:column;gap:12px;">
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div class="card-head"><span class="card-title">{{ __('Roli dhe ekipi') }}</span></div>
            <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Roli *') }}</label>
                    <select name="role" required class="select" style="width:100%;" onchange="updateRoleFields(this.value)">
                        <option value="">{{ __('-- Zgjidh rolin --') }}</option>
                        <option value="administrator" {{ old('role')==='administrator' ? 'selected' : '' }}>{{ __('Administrator') }}</option>
                        <option value="trainer"            {{ old('role')==='trainer'            ? 'selected' : '' }}>{{ __('Trajner kryesor') }}</option>
                        <option value="assistant_trainer" {{ old('role')==='assistant_trainer' ? 'selected' : '' }}>{{ __('Asistent Trajner') }}</option>
                        <option value="technical_staff"  {{ old('role')==='technical_staff'  ? 'selected' : '' }}>{{ __('Staf Teknik') }}</option>
                        <option value="parent"            {{ old('role')==='parent'            ? 'selected' : '' }}>{{ __('Prind / Kujdestar') }}</option>
                        <option value="financier"     {{ old('role')==='financier'     ? 'selected' : '' }}>{{ __('Financier') }}</option>
                    </select>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">{{ __('Për të shtuar lojtar, përdor modulin') }} <a href="{{ route('admin.players.create') }}" style="color:#1a9e5c;font-weight:600;">{{ __('Lojtarët') }} → {{ __('Shto lojtar') }}</a></div>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Titulli i personalizuar') }} <span style="font-weight:400;color:#b0b0b0;">{{ __('(opsional)') }}</span></label>
                    <input type="text" name="role_label" value="{{ old('role_label') }}" class="input" style="width:100%;" placeholder="{{ __('p.sh. Asistent Trajner, Drejtori Sportiv...') }}">
                    <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">{{ __('Nëse lihet bosh, shfaqet emri standard i rolit.') }}</div>
                </div>
                <div id="field-team" style="display:none;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Ekipi i lidhur') }}</label>
                    <select name="team_id" class="select" style="width:100%;">
                        <option value="">{{ __('-- Asnjë ekip --') }}</option>
                        @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ old('team_id')==$team->id ? 'selected' : '' }}>{{ $team->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div id="field-player" style="display:none;">
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Fëmijët (lojtarët) *') }}</label>
                    <div style="display:flex;flex-direction:column;gap:4px;max-height:200px;overflow-y:auto;padding:4px 0;">
                        @php $oldIds = old('player_ids', []); @endphp
                        @foreach($players as $p)
                        <label style="display:flex;align-items:center;gap:8px;padding:5px 8px;border-radius:6px;cursor:pointer;{{ in_array($p->id, $oldIds) ? 'background:#e8f7f0;' : '' }}" onmouseenter="this.style.background='#f5f5f5'" onmouseleave="this.style.background={{ in_array($p->id, $oldIds) ? "'#e8f7f0'" : "'transparent'" }}">
                            <input type="checkbox" name="player_ids[]" value="{{ $p->id }}"
                                   {{ in_array($p->id, $oldIds) ? 'checked' : '' }}
                                   onchange="this.parentElement.style.background=this.checked?'#e8f7f0':'transparent'"
                                   style="accent-color:#1a9e5c;">
                            <span style="font-size:12px;color:#1a1a1a;">{{ $p->user->name }}</span>
                            @if($p->team)
                            <span style="font-size:10px;color:#9a9a9a;">· {{ $p->team->name }}</span>
                            @endif
                        </label>
                        @endforeach
                    </div>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:3px;">{{ __('Zgjidh një ose më shumë fëmijë për këtë prind.') }}</div>
                </div>
            </div>
        </div>

        <div style="display:flex;gap:8px;">
            <a href="{{ route('admin.users.roles') }}" class="btn-o" style="flex:1;text-align:center;">{{ __('Anulo') }}</a>
            <button type="submit" class="btn" style="flex:2;">{{ __('Krijo llogarinë') }}</button>
        </div>
    </div>

</div>
</form>

<script>
function updateRoleFields(role) {
    document.getElementById('field-team').style.display   = ['trainer','assistant_trainer','technical_staff'].includes(role) ? 'block' : 'none';
    document.getElementById('field-player').style.display = role === 'parent'  ? 'block' : 'none';
}
updateRoleFields(document.querySelector('[name="role"]').value);
</script>

@endsection
