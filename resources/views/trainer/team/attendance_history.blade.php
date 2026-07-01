@extends('layouts.trainer')
@section('title', __('Historia e Prezencës'))
@section('content')

{{-- Header --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <a href="{{ route('trainer.team.attendance') }}" class="btn-back" style="margin-bottom:12px;">{{ __('← Kthehu') }}</a>
        <h1 class="text-xl font-bold mt-1" style="color:#1a1a1a">{{ __('Historia e prezencës') }}</h1>
    </div>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

@if($trainings->isEmpty())
<div class="bg-white rounded-xl p-10 shadow-sm text-center" style="border:1.5px solid #1a9e5c;color:#9b9b9b">
    <div class="text-3xl mb-2">📋</div>
    <p class="text-sm">{{ __('Nuk ka prezencë të regjistruar ende.') }}</p>
</div>
@else
<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <table class="w-full text-sm">
        <thead>
            <tr style="background:#f8f8f8;border-bottom:2px solid #f0f0f0">
                <th class="px-5 py-3 text-left text-xs font-medium" style="color:#9b9b9b">{{ __('DATA') }}</th>
                <th class="px-5 py-3 text-left text-xs font-medium" style="color:#9b9b9b">{{ __('TIPI') }}</th>
                <th class="px-5 py-3 text-left text-xs font-medium" style="color:#9b9b9b">{{ __('FUSHA') }}</th>
                <th class="px-5 py-3 text-center text-xs font-medium" style="color:#9b9b9b">{{ __('PREZENT') }}</th>
                <th class="px-5 py-3 text-center text-xs font-medium" style="color:#9b9b9b">{{ __('MUNGUES') }}</th>
                <th class="px-5 py-3 text-center text-xs font-medium" style="color:#9b9b9b">{{ __('GJITHSEJ') }}</th>
                <th class="px-5 py-3"></th>
            </tr>
        </thead>
        <tbody>
        @foreach($trainings as $t)
        <tr style="border-bottom:1px solid #f5f5f5"
            onmouseover="this.style.background='#f9f9f9'"
            onmouseout="this.style.background=''">
            <td class="px-5 py-3">
                <div class="font-medium" style="color:#1a1a1a">{{ $t->scheduled_at->format('d M Y') }}</div>
                <div class="text-xs mt-0.5" style="color:#9b9b9b">{{ $t->scheduled_at->format('H:i') }}</div>
            </td>
            <td class="px-5 py-3">
                <span class="text-xs px-2 py-1 rounded-full" style="background:#f0f0f0;color:#6b6b6b">
                    {{ $typeLabels[$t->type] ?? $t->type }}
                </span>
            </td>
            <td class="px-5 py-3 text-xs" style="color:#6b6b6b">{{ $t->field ?? '—' }}</td>
            <td class="px-5 py-3 text-center">
                <span class="font-semibold" style="color:#1a9e5c">{{ $t->present_count }}</span>
            </td>
            <td class="px-5 py-3 text-center">
                <span class="font-semibold" style="color:#e24b4a">{{ $t->absent_count }}</span>
            </td>
            <td class="px-5 py-3 text-center">
                <span class="text-xs" style="color:#9b9b9b">{{ $t->total_count }}</span>
            </td>
            <td class="px-5 py-3 text-right">
                <a href="{{ route('trainer.team.attendance.history.show', $t) }}"
                   class="text-xs px-3 py-1.5 rounded-lg font-medium border"
                   style="border-color:#e5e5e5;color:#1a9e5c;background:#fff">
                    {{ __('Shiko') }}
                </a>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif

@endsection
