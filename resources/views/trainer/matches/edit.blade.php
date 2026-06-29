@extends('layouts.trainer')
@section('title', 'Edito Ndeshjen')
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.matches.show', $match) }}" class="btn-back" style="margin-bottom:12px;">← Kthehu</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">Edito Ndeshjen</h1>
</div>

<form method="POST" action="{{ route('trainer.matches.update', $match) }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl" style="border:1.5px solid #1a9e5c">
    @csrf @method('PUT')
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Kundërshtari *</label>
            <input type="text" name="opponent" value="{{ old('opponent', $match->opponent) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Gara/Kompetizioni</label>
            <select name="competition" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                <option value="">— Zgjidh garën —</option>
                @foreach($competitions as $c)
                <option value="{{ $c->name }}" @selected(old('competition', $match->competition) === $c->name)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Vendndodhja *</label>
                <select name="venue" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="home" @selected(old('venue',$match->venue)=='home')>Shtëpi</option>
                    <option value="away" @selected(old('venue',$match->venue)=='away')>Mysafir</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Statusi *</label>
                <select name="status" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="played"    @selected(old('status',$match->status)=='played')>Luajtur</option>
                    <option value="cancelled" @selected(old('status',$match->status)=='cancelled')>Anuluar</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Data & Ora *</label>
            <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at', $match->scheduled_at->format('Y-m-d\TH:i')) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        @if($match->status === 'played' || old('status', $match->status) === 'played')
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Gola Shënuar</label>
                <input type="number" name="goals_for" value="{{ old('goals_for', $match->goals_for) }}" min="0" max="99" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Gola Pësuar</label>
                <input type="number" name="goals_against" value="{{ old('goals_against', $match->goals_against) }}" min="0" max="99" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
        </div>
        @endif
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Transporti</label>
            <input type="datetime-local" name="transport_at" value="{{ old('transport_at', $match->transport_at?->format('Y-m-d\TH:i')) }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Shënime</label>
            <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none">{{ old('notes', $match->notes) }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.matches.show', $match) }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">Anulo</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">Ruaj</button>
    </div>
</form>
@endsection
