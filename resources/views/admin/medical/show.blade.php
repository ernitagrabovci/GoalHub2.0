@extends('layouts.admin')
@section('title', __('Detajet e Lëndimit'))
@section('module-label', __('Mjeku'))

@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div style="margin-bottom:16px;">
    <div style="font-size:17px;font-weight:600;color:#1a1a1a;">
        {{ $injury->player->user->name }} — {{ $injury->injury_type }}
    </div>
</div>

<div class="card" style="max-width:640px;">
    <div class="card-head">
        <span class="card-title">{{ __('Detajet e Lëndimit') }}</span>
        @php
            $sc = [
                'injured'        => ['#fff0f0','#e24b4a', __('I Lënduar')],
                'rehabilitation' => ['#fff8e6','#f5a623', __('Rehabilitim')],
                'recovered'      => ['#e8f7f0','#1a9e5c', __('Shëruar')],
            ];
            $s = $sc[$injury->status] ?? ['#f0f0f0','#6b6b6b','?'];
        @endphp
        <span class="pill" style="background:{{ $s[0] }};color:{{ $s[1] }};">{{ $s[2] }}</span>
    </div>
    <div style="padding:6px 14px 14px;">
        <div style="display:flex;flex-direction:column;">
            @php
            $rows = [
                [__('Lojtari'),            $injury->player->user->name],
                [__('Ekipi'),              $injury->player->team->name ?? '—'],
                [__('Lloji i lëndimit'),   $injury->injury_type],
                [__('Ndodhi gjatë'),       ucfirst($injury->occurred_during)],
                [__('Data e lëndimit'),    $injury->injury_date->format('d M Y')],
                [__('Kthimi i pritshëm'),  $injury->expected_return?->format('d M Y') ?? '—'],
            ];
            if ($injury->recovered_at)
                $rows[] = [__('Data e shërimit'), $injury->recovered_at->format('d M Y')];
            @endphp
            @foreach($rows as [$label, $value])
            <div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid #f5f5f5;font-size:12px;">
                <span style="color:#6b6b6b;">{{ $label }}</span>
                <span style="font-weight:500;color:{{ $label === __('Data e shërimit') ? '#1a9e5c' : '#1a1a1a' }};">{{ $value }}</span>
            </div>
            @endforeach
        </div>

        @if($injury->description)
        <div style="margin-top:14px;">
            <div style="font-size:10px;font-weight:500;color:#9a9a9a;margin-bottom:4px;">{{ __('PËRSHKRIMI') }}</div>
            <div style="font-size:12px;color:#1a1a1a;">{{ $injury->description }}</div>
        </div>
        @endif

        @if($injury->treatment)
        <div style="margin-top:12px;">
            <div style="font-size:10px;font-weight:500;color:#9a9a9a;margin-bottom:4px;">{{ __('TRAJTIMI') }}</div>
            <div style="font-size:12px;color:#1a1a1a;">{{ $injury->treatment }}</div>
        </div>
        @endif

        @if($injury->medical_notes)
        <div style="margin-top:12px;padding-top:12px;border-top:1px solid #f0f0f0;">
            <div style="font-size:10px;font-weight:500;color:#1a9e5c;margin-bottom:4px;">{{ __('RAPORTI I MJEKUT') }}</div>
            <div style="font-size:12px;color:#1a1a1a;">{{ $injury->medical_notes }}</div>
        </div>
        @endif
    </div>
</div>

@endsection
