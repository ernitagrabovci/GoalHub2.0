@extends('layouts.trainer')
@section('title', __('Mjeku'))
@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Mjeku') }}</h1>
        <p class="text-sm" style="color:#6b6b6b">{{ $team->name }}</p>
    </div>
    @if(auth()->user()->role !== 'assistant_trainer')
    <a href="{{ route('trainer.medical.create') }}" class="px-5 py-2 rounded-lg text-white text-sm font-medium" style="background:#e24b4a">+ {{ __('Regjistro Lëndim') }}</a>
    @endif
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c">
    <table class="w-full text-sm">
        <thead><tr style="background:#f8f8f8;border-bottom:1px solid #eee">
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Lojtari') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Lloji Lëndimit') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Data') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Kthimi i Pritshëm') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Statusi') }}</th>
            <th class="px-4 py-3 text-left font-medium" style="color:#6b6b6b">{{ __('Veprimet') }}</th>
        </tr></thead>
        <tbody>
            @forelse($injuries as $inj)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-3 font-medium" style="color:#1a1a1a">{{ $inj->player->user->name }}</td>
                <td class="px-4 py-3" style="color:#6b6b6b">{{ $inj->injury_type }}</td>
                <td class="px-4 py-3" style="color:#6b6b6b">{{ $inj->injury_date->format('d M Y') }}</td>
                <td class="px-4 py-3" style="color:#6b6b6b">{{ $inj->expected_return?->format('d M Y') ?? '—' }}</td>
                <td class="px-4 py-3">
                    @php
                        $sc=['injured'=>['#fff0f0','#e24b4a',__('I Lënduar')],'rehabilitation'=>['#fff8e6','#f5a623',__('Rehabilitim')],'recovered'=>['#e8f7f0','#1a9e5c',__('Shëruar')]];
                        $s=$sc[$inj->status]??['#f0f0f0','#6b6b6b','?'];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs" style="background:{{ $s[0] }};color:{{ $s[1] }}">{{ $s[2] }}</span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <a href="{{ route('trainer.medical.show', $inj) }}" class="text-xs px-3 py-1 rounded" style="background:#e8f7f0;color:#1a9e5c">{{ __('Shiko') }}</a>
                        @if($inj->status !== 'recovered' && auth()->user()->role !== 'assistant_trainer')
                        <a href="{{ route('trainer.medical.recover.form', $inj) }}"
                           class="text-xs px-3 py-1 rounded" style="background:#e8f7f0;color:#1a9e5c">✓ {{ __('Shërua') }}</a>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-sm" style="color:#6b6b6b">{{ __('Nuk ka lëndime të regjistruara.') }}</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-4">{{ $injuries->links() }}</div>
</div>
@endsection
