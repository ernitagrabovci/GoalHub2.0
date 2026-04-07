@extends('layouts.trainer')
@section('title', 'Shto Stërvitje')
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.trainings.index') }}" class="text-sm" style="color:#1a9e5c">← Kthehu</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">Shto Stërvitje të Re</h1>
</div>

@if($errors->any())
<div class="mb-4 p-4 rounded-lg" style="background:#fff0f0"><p class="text-sm" style="color:#e24b4a">{{ $errors->first() }}</p></div>
@endif

<form method="POST" action="{{ route('trainer.trainings.store') }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl">
    @csrf
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Lloji *</label>
                <select name="type" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="regular" @selected(old('type')=='regular')>Rregullt</option>
                    <option value="tactical" @selected(old('type')=='tactical')>Taktike</option>
                    <option value="physical" @selected(old('type')=='physical')>Fizike</option>
                    <option value="recovery" @selected(old('type')=='recovery')>Rikuperim</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Kohëzgjatja (min) *</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', 90) }}" required min="15" max="300"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Data *</label>
                <input type="date" name="scheduled_date" value="{{ old('scheduled_date') }}" required
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Ora *</label>
                <div class="flex gap-2">
                    <select name="scheduled_hour" required class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                        <option value="">Ora</option>
                        @for($h = 0; $h <= 23; $h++)
                        <option value="{{ $h }}" @selected(old('scheduled_hour') == $h)>{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}</option>
                        @endfor
                    </select>
                    <select name="scheduled_minute" required class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                        <option value="">Min</option>
                        @foreach(['00','05','10','15','20','25','30','35','40','45','50','55'] as $m)
                        <option value="{{ $m }}" @selected(old('scheduled_minute') == $m)>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Fusha</label>
            <input type="text" name="field" value="{{ old('field') }}" placeholder="p.sh. Fusha Kryesore"
                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Shënime</label>
            <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none" placeholder="Objektivat e stërvitjes...">{{ old('notes') }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.trainings.index') }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">Anulo</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">Shto Stërvitjen</button>
    </div>
</form>
@endsection
