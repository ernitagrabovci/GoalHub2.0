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
            <input type="hidden" name="field" id="selected-field-name">
            <input type="hidden" name="training_field_id" id="selected-field-id">

            @if($fields->isEmpty())
                <p class="text-sm" style="color:#9a9a9a">Nuk ka fusha aktive të regjistruara.</p>
            @else
                <div id="field-hint" style="font-size:11.5px;color:#9a9a9a;padding:8px 0;">
                    Zgjedh datën, orën dhe kohëzgjatjen për të parë disponibilitetin.
                </div>
                <div id="field-list" style="display:none;display:flex;flex-direction:column;gap:6px;"></div>
            @endif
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
@push('scripts')
<script>
(function(){
    const dateEl = document.querySelector('[name="scheduled_date"]');
    const hourEl = document.querySelector('[name="scheduled_hour"]');
    const minEl  = document.querySelector('[name="scheduled_minute"]');
    const durEl  = document.querySelector('[name="duration_minutes"]');
    const hint   = document.getElementById('field-hint');
    const list   = document.getElementById('field-list');
    if (!list) return;

    let timer = null;

    function checkAndLoad() {
        const date = dateEl?.value;
        const hour = hourEl?.value;
        const min  = minEl?.value;
        const dur  = durEl?.value;
        if (!date || hour === '' || min === '' || !dur) return;

        clearTimeout(timer);
        timer = setTimeout(() => loadFields(date, hour, min, dur), 300);
    }

    function loadFields(date, hour, min, dur) {
        list.innerHTML = '<div style="font-size:11.5px;color:#9a9a9a;padding:6px 0;">Duke kontrolluar...</div>';
        if (hint) hint.style.display = 'none';
        list.style.display = 'flex';

        const url = '{{ route("trainer.trainings.field-availability") }}?date='+date+'&hour='+hour+'&minute='+min+'&duration='+dur;
        fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}})
            .then(r => r.json())
            .then(fields => renderFields(fields))
            .catch(() => {
                list.innerHTML = '<div style="font-size:11.5px;color:#e24b4a;">Gabim gjatë ngarkimit.</div>';
            });
    }

    function renderFields(fields) {
        if (!fields.length) {
            list.innerHTML = '<div style="font-size:11.5px;color:#9a9a9a;padding:6px 0;">Nuk ka fusha aktive.</div>';
            return;
        }
        list.innerHTML = '';
        const selectedId = document.getElementById('selected-field-id').value;
        fields.forEach(f => {
            const isAvail = f.status === 'available';
            const colors  = {available:'#1a9e5c', busy:'#e24b4a', closed:'#9a9a9a'};
            const labels  = {available:'E lirë', busy:'E zënë', closed:'Jashtë orarit'};
            const row = document.createElement('label');
            row.style.cssText = `display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;border:1px solid ${isAvail ? '#d1fae5' : '#f0f0f0'};background:${isAvail ? '#f0fdf4' : '#fafafa'};cursor:${isAvail ? 'pointer' : 'not-allowed'};transition:border-color .15s;`;
            row.innerHTML = `
                <input type="radio" name="_field_pick" value="${f.id}" ${!isAvail ? 'disabled' : ''} ${selectedId == f.id ? 'checked' : ''}
                       style="accent-color:#1a9e5c;flex-shrink:0;">
                <span style="flex:1;font-size:12.5px;font-weight:500;color:${isAvail ? '#111' : '#aaa'};">${f.name}</span>
                <span style="font-size:10px;font-weight:700;color:${colors[f.status]};background:${colors[f.status]}18;padding:2px 8px;border-radius:20px;">
                    ${labels[f.status]}
                </span>
                ${f.reason && f.status !== 'available' ? `<span style="font-size:10px;color:#aaa;">${f.reason}</span>` : ''}
            `;
            if (isAvail) {
                row.querySelector('input').addEventListener('change', function(){
                    document.getElementById('selected-field-id').value   = f.id;
                    document.getElementById('selected-field-name').value = f.name;
                    list.querySelectorAll('label').forEach(l => {
                        l.style.borderColor = '#f0f0f0';
                        l.style.background  = '#fafafa';
                    });
                    row.style.borderColor = '#1a9e5c';
                    row.style.background  = '#f0fdf4';
                });
            }
            list.appendChild(row);
        });
    }

    [dateEl, hourEl, minEl, durEl].forEach(el => el?.addEventListener('change', checkAndLoad));
    durEl?.addEventListener('input', checkAndLoad);
})();
</script>
@endpush

@endsection
