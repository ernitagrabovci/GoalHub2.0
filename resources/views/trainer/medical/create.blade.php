@extends('layouts.trainer')
@section('title', 'Regjistro Lëndim')
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.medical.index') }}" class="text-sm" style="color:#1a9e5c">← Kthehu</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">Regjistro Lëndim</h1>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-lg" style="background:#fff0f0"><p class="text-sm" style="color:#e24b4a">{{ $errors->first() }}</p></div>
@endif

<form method="POST" action="{{ route('trainer.medical.store') }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl">
    @csrf
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Lojtari *</label>
            <select name="player_id" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                <option value="">Zgjedh lojtarin...</option>
                @foreach($team->players as $p)
                    <option value="{{ $p->id }}" @selected(old('player_id')==$p->id)>{{ $p->user->name }} (Nr.{{ $p->jersey_number }})</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Lloji i Lëndimit *</label>
            <input type="text" name="injury_type" value="{{ old('injury_type') }}" required placeholder="p.sh. Kyçi i këmbës" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Ndodhi gjatë *</label>
                <select name="occurred_during" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="training" @selected(old('occurred_during')=='training')>Stërvitje</option>
                    <option value="match" @selected(old('occurred_during')=='match')>Ndeshje</option>
                    <option value="other" @selected(old('occurred_during')=='other')>Tjetër</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Statusi Fillestar *</label>
                <select name="status" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="injured" @selected(old('status')=='injured')>I Lënduar</option>
                    <option value="rehabilitation" @selected(old('status')=='rehabilitation')>Rehabilitim</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Data e Lëndimit *</label>
                <input type="date" name="injury_date" value="{{ old('injury_date', today()->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Kthimi i Pritshëm</label>
                <input type="date" name="expected_return" value="{{ old('expected_return') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Përshkrimi</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none" placeholder="Detajet e lëndimit...">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Trajnimi i Rekomanduar</label>
            <textarea name="treatment" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none" placeholder="Ushtrime, mjekime...">{{ old('treatment') }}</textarea>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="notify_admin" id="notify_admin" value="1" @checked(old('notify_admin', '1') == '1') class="w-4 h-4 rounded">
            <label for="notify_admin" class="text-sm" style="color:#1a1a1a">Njoftoni administratorin</label>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.medical.index') }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">Anulo</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#e24b4a">Regjistro Lëndimin</button>
    </div>
</form>
@endsection
