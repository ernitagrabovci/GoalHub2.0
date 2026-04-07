@extends('layouts.trainer')
@section('title', 'Edito Stërvitjen')
@section('content')
<div class="mb-6 flex items-center gap-3">
    <a href="{{ route('trainer.trainings.show', $training) }}" class="text-sm" style="color:#1a9e5c">← Kthehu</a>
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">Edito Stërvitjen</h1>
</div>

<form method="POST" action="{{ route('trainer.trainings.update', $training) }}" class="bg-white rounded-xl p-6 shadow-sm max-w-xl">
    @csrf @method('PUT')
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Lloji *</label>
                <select name="type" required class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                    <option value="regular" @selected(old('type',$training->type)=='regular')>Rregullt</option>
                    <option value="tactical" @selected(old('type',$training->type)=='tactical')>Taktike</option>
                    <option value="physical" @selected(old('type',$training->type)=='physical')>Fizike</option>
                    <option value="recovery" @selected(old('type',$training->type)=='recovery')>Rikuperim</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Kohëzgjatja (min) *</label>
                <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $training->duration_minutes) }}" required min="15" max="300"
                       class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Data *</label>
                @if($training->attendance_finalized)
                    <div class="w-full px-3 py-2 border rounded-lg text-sm" style="background:#f8f8f8;border-color:#e5e5e5;color:#9b9b9b">
                        {{ $training->scheduled_at->format('d M Y') }}
                    </div>
                @else
                    <input type="date" name="scheduled_date"
                           value="{{ old('scheduled_date', $training->scheduled_at->format('Y-m-d')) }}" required
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                @endif
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Ora *</label>
                @if($training->attendance_finalized)
                    <div class="w-full px-3 py-2 border rounded-lg text-sm" style="background:#f8f8f8;border-color:#e5e5e5;color:#9b9b9b">
                        {{ $training->scheduled_at->format('H:i') }}
                    </div>
                @else
                    @php
                        $selHour   = old('scheduled_hour', (int)$training->scheduled_at->format('H'));
                        $selMinute = old('scheduled_minute', $training->scheduled_at->format('i'));
                    @endphp
                    <div class="flex gap-2">
                        <select name="scheduled_hour" required class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                            @for($h = 0; $h <= 23; $h++)
                            <option value="{{ $h }}" @selected($selHour == $h)>{{ str_pad($h, 2, '0', STR_PAD_LEFT) }}</option>
                            @endfor
                        </select>
                        <select name="scheduled_minute" required class="flex-1 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
                            @foreach(['00','05','10','15','20','25','30','35','40','45','50','55'] as $m)
                            <option value="{{ $m }}" @selected($selMinute == $m)>{{ $m }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>
        </div>
        @if($training->attendance_finalized)
        <div class="px-3 py-2 rounded-lg text-xs" style="background:#fff8e6;color:#f5a623">
            ⚠ Data dhe ora nuk mund të ndryshohen pasi prezenca është regjistruar.
        </div>
        @endif
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Fusha</label>
            <input type="text" name="field" value="{{ old('field', $training->field) }}"
                   class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" style="color:#1a1a1a">Shënime</label>
            <textarea name="notes" rows="3" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none resize-none">{{ old('notes', $training->notes) }}</textarea>
        </div>
    </div>
    <div class="mt-6 flex gap-3 justify-end">
        <a href="{{ route('trainer.trainings.show', $training) }}" class="px-5 py-2 rounded-lg border border-gray-200 text-sm" style="color:#6b6b6b">Anulo</a>
        <button type="submit" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">Ruaj</button>
    </div>
</form>
@endsection
