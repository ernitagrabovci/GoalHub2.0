@extends('layouts.trainer')
@section('title', __('Stërvitjet'))
@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Stërvitjet') }}</h1>
        <p class="text-sm" style="color:#6b6b6b">{{ $team->name }}</p>
    </div>
    @if(auth()->user()->role !== 'assistant_trainer')
    <a href="{{ route('trainer.trainings.create') }}" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">+ {{ __('Shto Stërvitje') }}</a>
    @endif
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <table class="w-full text-sm">
        <thead><tr style="background:#f8f8f8;border-bottom:1px solid #eee">
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Data & Ora') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Lloji') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Fusha') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Kohëzgjatja') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Prezenca') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Veprimet') }}</th>
        </tr></thead>
        <tbody>
            @php
                $typeLabels = ['tactical'=>__('Taktike'),'physical'=>__('Fizike'),'recovery'=>__('Rikuperim'),'regular'=>__('Rregullt')];
                $typeColors = ['tactical'=>'#185fa5','physical'=>'#f5a623','recovery'=>'#1a9e5c','regular'=>'#6b6b6b'];
            @endphp
            @forelse($trainings as $t)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-3">
                    <div class="font-medium" style="color:#1a1a1a">{{ $t->scheduled_at->format('d M Y') }}</div>
                    <div class="text-xs" style="color:#6b6b6b">{{ $t->scheduled_at->format('H:i') }}</div>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs text-white" style="background:{{ $typeColors[$t->type] ?? '#6b6b6b' }}">
                        {{ $typeLabels[$t->type] ?? $t->type }}
                    </span>
                </td>
                <td class="px-4 py-3" style="color:#6b6b6b">{{ $t->field ?? '—' }}</td>
                <td class="px-4 py-3" style="color:#6b6b6b">{{ $t->duration_minutes }} min</td>
                <td class="px-4 py-3">
                    <span class="text-sm font-medium" style="color:#1a9e5c">{{ $t->present_count }}</span>
                    <span style="color:#6b6b6b">/{{ $t->attendances_count }}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2 items-center">
                        <div class="relative">
                            <a href="{{ route('trainer.trainings.show', $t) }}"
                               class="text-xs px-3 py-1 rounded"
                               style="background:#e8f7f0;color:#1a9e5c">{{ __('Shiko') }}</a>
                            @if($t->reported_absences_count > 0 && $t->scheduled_at->isFuture())
                            <span class="absolute -top-2 -right-2 text-white text-xs font-bold rounded-full flex items-center justify-center"
                                  style="background:#ea580c;min-width:17px;height:17px;font-size:10px;padding:0 4px;line-height:1;">
                                {{ $t->reported_absences_count }}
                            </span>
                            @endif
                        </div>
                        @if(!$t->attendance_finalized && now()->gte($t->scheduled_at))
                        <a href="{{ route('trainer.trainings.show', $t) }}"
                           class="text-xs px-3 py-1 rounded font-medium"
                           style="background:#fff8e6;color:#f5a623">{{ __('Regjistro') }}</a>
                        @endif
                        @if(!$t->attendance_finalized && auth()->user()->role !== 'assistant_trainer')
                        <form method="POST" action="{{ route('trainer.trainings.destroy', $t) }}"
                              onsubmit="return confirm('{{ __('Je i sigurt që dëshiron ta fshish këtë stërvitje?') }}')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs px-3 py-1 rounded font-medium"
                                    style="background:#fff0f0;color:#e24b4a">{{ __('Fshi') }}</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-sm" style="color:#6b6b6b">{{ __('Nuk ka stërvitje.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-4">{{ $trainings->links() }}</div>
</div>
@endsection
