@extends('layouts.trainer')
@section('title', 'Edito Lëndimin')
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.medical.show', $injury) }}" class="text-sm" style="color:#1a9e5c">← Kthehu</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">Edito Lëndimin</h1>
</div>

<form method="POST" action="{{ route('trainer.medical.update', $injury) }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl">
    @csrf @method('PUT')
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Lojtari</label>
            <input type="text" value="{{ $injury->player->user->name }}" disabled class="w-full px-3 py-2 border border-gray-100 rounded-lg text-sm bg-gray-50" style="color:#6b6b6b">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Lloji i Lëndimit *</label>
            <input type="text" name="injury_type" value="{{ old('injury_type', $injury->injury_type) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Ndodhi gjatë *</label>
                <select name="occurred_during" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="training" @selected(old('occurred_during',$injury->occurred_during)=='training')>Stërvitje</option>
                    <option value="match" @selected(old('occurred_during',$injury->occurred_during)=='match')>Ndeshje</option>
                    <option value="other" @selected(old('occurred_during',$injury->occurred_during)=='other')>Tjetër</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Statusi *</label>
                <select name="status" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="injured" @selected(old('status',$injury->status)=='injured')>I Lënduar</option>
                    <option value="rehabilitation" @selected(old('status',$injury->status)=='rehabilitation')>Rehabilitim</option>
                    <option value="recovered" @selected(old('status',$injury->status)=='recovered')>Shëruar</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Data e Lëndimit *</label>
                <input type="date" name="injury_date" value="{{ old('injury_date', $injury->injury_date->format('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Kthimi i Pritshëm</label>
                <input type="date" name="expected_return" value="{{ old('expected_return', $injury->expected_return?->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Përshkrimi</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none">{{ old('description', $injury->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Trajnimi</label>
            <textarea name="treatment" rows="2" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none">{{ old('treatment', $injury->treatment) }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.medical.show', $injury) }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">Anulo</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">Ruaj</button>
    </div>
</form>
@endsection
