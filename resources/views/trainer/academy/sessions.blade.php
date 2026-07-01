@extends('layouts.trainer')
@section('title', __('Planet e Sesioneve'))
@section('module-label', __('Akademia'))

@section('sidebar-nav')
@include('trainer.academy._sidebar')
@endsection

@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Planet e Sesioneve') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Plane stërvitore të gatshme dhe personale') }}</div>
    </div>
    <a href="{{ route('trainer.academy.create') }}" class="btn">+ {{ __('Shto plan') }}</a>
</div>

{{-- Template cards --}}
<div style="margin-bottom:16px;">
    <div style="font-size:12px;font-weight:600;color:#1a1a1a;margin-bottom:10px;">{{ __('Shabllone të gatshme') }}</div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;">
        @foreach([
            [__('Ngrohje 15 min'), '🌡', '#f5a623', __('Ngrohje'), '45 min total · ' . __('Fillestar') . ' · 15 ' . __('lojtarë')],
            [__('Stërvitje teknike'), '⚽', '#1a9e5c', __('Teknikë'),    '90 min total · ' . __('Mesëm') . ' · 20 ' . __('lojtarë')],
            [__('Lojë e lirë 11v11'), '🏟',  '#185fa5', __('Ndeshje'), '90 min total · ' . __('Avancuar') . ' · 22 ' . __('lojtarë')],
        ] as [$title, $icon, $col, $tag, $meta])
        <div class="card" style="border:1.5px solid #1a9e5c;">
            <div style="padding:12px 14px;display:flex;align-items:flex-start;gap:10px;">
                <div style="width:36px;height:36px;border-radius:8px;background:{{ $col }}15;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">
                    {{ $icon }}
                </div>
                <div style="flex:1;">
                    <div style="font-size:12px;font-weight:600;color:#1a1a1a;margin-bottom:3px;">{{ $title }}</div>
                    <div style="font-size:10px;color:#9a9a9a;margin-bottom:6px;">{{ $meta }}</div>
                    <span style="font-size:10px;font-weight:500;background:{{ $col }}15;color:{{ $col }};border-radius:10px;padding:2px 8px;">{{ $tag }}</span>
                </div>
            </div>
            <div style="border-top:1px solid #f5f5f5;padding:8px 14px;display:flex;gap:10px;">
                <button onclick="alert('{{ __('Shablloni do të implementohet së shpejti.') }}')"
                        style="font-size:10px;color:#185fa5;background:none;border:none;cursor:pointer;font-weight:500;padding:0;">
                    {{ __('Përdor shabllon') }}
                </button>
            </div>
        </div>
        @endforeach
    </div>
</div>

{{-- PDF plans from library --}}
@php
$plans = \App\Models\TrainingLibrary::with('trainer')
    ->where(fn($q) => $q->where('trainer_id', auth()->id())->orWhere('is_shared', true))
    ->where(fn($q) => $q->where('file_type', 'pdf')->orWhereNull('file_type'))
    ->orderByDesc('created_at')
    ->get();
@endphp

<div class="card" style="border:1.5px solid #1a9e5c;">
    <div class="card-head">
        <span class="card-title">{{ __('Materialet e sesioneve') }}</span>
        <span style="font-size:11px;color:#9a9a9a;">{{ $plans->count() }} {{ __('plan') }}</span>
    </div>

    @if($plans->isEmpty())
    <div style="padding:40px 24px;text-align:center;">
        <div style="font-size:28px;margin-bottom:8px;">📋</div>
        <div style="font-size:12px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">{{ __('Asnjë plan sesioni') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-bottom:14px;">{{ __('Shto PDF ose material pa skedar si plan sesioni.') }}</div>
        <a href="{{ route('trainer.academy.create') }}" class="btn" style="display:inline-block;">+ {{ __('Shto plan') }}</a>
    </div>
    @else
    <div style="overflow-x:auto;">
        <table class="tbl">
            <thead><tr>
                <th style="padding-left:14px;">{{ __('Titulli') }}</th>
                <th>{{ __('Niveli') }}</th>
                <th>{{ __('Kategoria') }}</th>
                <th>{{ __('Trajneri') }}</th>
                <th>{{ __('Lloji') }}</th>
                <th style="padding-right:14px;"></th>
            </tr></thead>
            <tbody>
                @foreach($plans as $plan)
                @php
                    $lv = match($plan->level) {
                        'beginner'     => ['label'=>__('Fillestar'),'color'=>'#1a9e5c','bg'=>'#e8f7f0'],
                        'intermediate' => ['label'=>__('Mesëm'),'color'=>'#185fa5','bg'=>'#e8f0fb'],
                        'advanced'     => ['label'=>__('Avancuar'),'color'=>'#534ab7','bg'=>'#eeedfb'],
                        default        => ['label'=>$plan->level,'color'=>'#6b6b6b','bg'=>'#f5f5f5'],
                    };
                @endphp
                <tr>
                    <td style="padding-left:14px;">
                        <a href="{{ route('trainer.academy.show', $plan) }}"
                           style="font-size:12px;font-weight:500;color:#1a1a1a;text-decoration:none;">
                            {{ $plan->title }}
                        </a>
                    </td>
                    <td>
                        <span style="font-size:10px;font-weight:500;background:{{ $lv['bg'] }};color:{{ $lv['color'] }};border-radius:10px;padding:2px 7px;">
                            {{ $lv['label'] }}
                        </span>
                    </td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $plan->category ?? '—' }}</td>
                    <td style="font-size:11px;color:#6b6b6b;">{{ $plan->trainer->name }}</td>
                    <td>
                        @if($plan->file_type)
                        <span style="font-size:10px;font-weight:600;text-transform:uppercase;color:#9a9a9a;">{{ $plan->file_type }}</span>
                        @else
                        <span style="font-size:10px;color:#c0c0c0;">—</span>
                        @endif
                    </td>
                    <td style="padding-right:14px;text-align:right;">
                        <a href="{{ route('trainer.academy.show', $plan) }}"
                           style="font-size:11px;color:#185fa5;text-decoration:none;font-weight:500;">{{ __('Shiko') }}</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endsection
