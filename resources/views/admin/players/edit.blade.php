@extends('layouts.admin')
@section('title', 'Edito ' . $player->user->name)
@section('module-label', 'Lojtarët')

@section('sidebar-nav')
@include('admin.players._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
    <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:500;color:#6b6b6b;">
            {{ strtoupper(substr($player->user->name,0,2)) }}
        </div>
        <div>
            <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ $player->user->name }}</div>
            <div style="font-size:11px;color:#9a9a9a;">{{ $player->team?->name }} · Nr. {{ $player->jersey_number ?? '—' }}</div>
        </div>
    </div>
    <a href="{{ route('admin.players.show', $player) }}" class="btn-o">← Kthehu</a>
</div>

@if($errors->any())
<div style="background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;padding:10px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
    {{ $errors->first() }}
</div>
@endif

<form method="POST" action="{{ route('admin.players.update', $player) }}">
@csrf @method('PUT')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px;">

    <div class="card">
        <div class="card-head"><span class="card-title">Të dhënat personale</span></div>
        <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Emri i plotë *</label>
                    <input type="text" name="name" value="{{ old('name',$player->user->name) }}" required class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Email *</label>
                    <input type="email" name="email" value="{{ old('email',$player->user->email) }}" required class="input" style="width:100%;">
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Data e lindjes</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth',$player->date_of_birth?->format('Y-m-d')) }}" class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nacionaliteti</label>
                    <input type="text" name="nationality" value="{{ old('nationality',$player->nationality) }}" class="input" style="width:100%;">
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head"><span class="card-title">Të dhënat sportive</span></div>
        <div style="padding:14px;display:flex;flex-direction:column;gap:10px;">
            <div style="display:grid;grid-template-columns:80px 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Nr. fanellës</label>
                    <input type="number" name="jersey_number" value="{{ old('jersey_number',$player->jersey_number) }}" min="1" max="99" class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Pozicioni *</label>
                    <select name="position" required class="select" style="width:100%;">
                        @foreach(['PO'=>'Portier (PO)','MB'=>'Mbrojtës (MB)','ML'=>'Mesfushor (ML)','SU'=>'Sulmues (SU)'] as $v=>$l)
                        <option value="{{ $v }}" {{ old('position',$player->position)===$v?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Ekipi *</label>
                    <select name="team_id" required class="select" style="width:100%;">
                        @foreach($teams as $t)
                        <option value="{{ $t->id }}" {{ old('team_id',$player->team_id)==$t->id?'selected':'' }}>{{ $t->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Statusi shëndetësor</label>
                    <select name="health_status" class="select" style="width:100%;">
                        @foreach(['active'=>'Aktiv','injured'=>'Lënduar','rehabilitation'=>'Rehabilitim','suspended'=>'Pezulluar'] as $v=>$l)
                        <option value="{{ $v }}" {{ old('health_status',$player->health_status)===$v?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Fillimi kontratës</label>
                    <input type="date" name="contract_start" value="{{ old('contract_start',$player->contract_start?->format('Y-m-d')) }}" class="input" style="width:100%;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Mbarimi kontratës</label>
                    <input type="date" name="contract_end" value="{{ old('contract_end',$player->contract_end?->format('Y-m-d')) }}" class="input" style="width:100%;">
                </div>
            </div>
            <div>
                <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Licenca FFK</label>
                <input type="text" name="ffk_license" value="{{ old('ffk_license',$player->ffk_license) }}" class="input" style="width:100%;">
            </div>
        </div>
    </div>
</div>

<div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="{{ route('admin.players.show', $player) }}" class="btn-o">Anulo</a>
    <button type="submit" class="btn">Ruaj ndryshimet</button>
</div>
</form>

@endsection
