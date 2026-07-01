@extends('layouts.trainer')
@section('title', __('Akademia e Trajnimeve'))
@section('module-label', __('Akademia'))

@section('sidebar-nav')
@include('trainer.academy._sidebar')
@endsection

@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>

@php
$levelMap = [
    'beginner'     => ['label' => __('Fillestar'), 'color' => '#1a9e5c', 'bg' => '#e8f7f0'],
    'intermediate' => ['label' => __('Mesëm'),      'color' => '#185fa5', 'bg' => '#e8f0fb'],
    'advanced'     => ['label' => __('Avancuar'),   'color' => '#534ab7', 'bg' => '#eeedfb'],
];
$typeIcons = ['mp4' => '▶', 'gif' => '🎞', 'pdf' => '📄'];
$activeLevel    = request('level', '');
$activeCategory = request('category', '');
$search         = request('search', '');
@endphp

{{-- Header --}}
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Libraria e Trajnimeve') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Ushtrime, video dhe materiale pedagogjike') }}</div>
    </div>
    @if(auth()->user()->role !== 'assistant_trainer')
    <a href="{{ route('trainer.academy.create') }}" class="btn">+ {{ __('Shto material') }}</a>
    @endif
</div>

@if(session('success'))
<div class="flash-ok" style="margin-bottom:14px;">{{ session('success') }}</div>
@endif

{{-- Stat cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin-bottom:16px;">
    @foreach([
        [__('Fillestar'),  $counts['beginner'],     '#1a9e5c', 'beginner'],
        [__('Mesëm'),      $counts['intermediate'],  '#185fa5', 'intermediate'],
        [__('Avancuar'),   $counts['advanced'],      '#534ab7', 'advanced'],
        [__('Ngarkuara'),  $counts['mine'],          '#f5a623', ''],
    ] as [$lbl, $val, $col, $lvl])
    <a href="{{ $lvl ? route('trainer.academy.index', ['level'=>$lvl]) : route('trainer.academy.index') }}"
       style="text-decoration:none;">
        <div class="stat-card" style="border-left:2px solid {{ $col }};">
            <div class="stat-label">{{ $lbl }}</div>
            <div class="stat-val" style="color:{{ $col }};font-size:22px;">{{ $val }}</div>
        </div>
    </a>
    @endforeach
</div>

{{-- Filters --}}
<div class="card" style="margin-bottom:14px;border:1.5px solid #1a9e5c;">
    <div style="padding:12px 14px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
        <form method="GET" action="{{ route('trainer.academy.index') }}"
              style="display:flex;align-items:center;gap:8px;flex:1;flex-wrap:wrap;">

            {{-- Level pills --}}
            <div style="display:flex;gap:4px;flex-shrink:0;">
                @foreach(['' => __('Të gjitha'), 'beginner' => __('Fillestar'), 'intermediate' => __('Mesëm'), 'advanced' => __('Avancuar')] as $val => $lbl)
                <button type="submit" name="level" value="{{ $val }}"
                    style="padding:4px 11px;border-radius:20px;border:1px solid {{ $activeLevel===$val ? '#1a9e5c' : '#e8e8e8' }};
                           background:{{ $activeLevel===$val ? '#e8f7f0' : '#fff' }};
                           color:{{ $activeLevel===$val ? '#1a9e5c' : '#6b6b6b' }};
                           font-size:11px;font-weight:500;cursor:pointer;line-height:1.4;">
                    {{ $lbl }}
                </button>
                @endforeach
            </div>

            {{-- Category --}}
            <select name="category" onchange="this.form.submit()"
                    class="select" style="height:30px;font-size:11px;padding:0 8px;">
                <option value="">{{ __('Të gjitha kategoritë') }}</option>
                @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $activeCategory===$cat?'selected':'' }}>{{ $cat }}</option>
                @endforeach
            </select>

            {{-- Search --}}
            <div style="flex:1;min-width:140px;position:relative;">
                <input name="search" value="{{ $search }}" placeholder="{{ __('Kërko material…') }}"
                       style="width:100%;height:30px;border:1px solid #e8e8e8;border-radius:6px;font-size:11px;padding:0 10px;color:#1a1a1a;box-sizing:border-box;">
            </div>

            @if($search || $activeLevel || $activeCategory)
            <a href="{{ route('trainer.academy.index') }}"
               style="font-size:11px;color:#9a9a9a;text-decoration:none;white-space:nowrap;">✕ {{ __('Pastro') }}</a>
            @endif
        </form>
    </div>
</div>

{{-- Grid --}}
@if($items->isEmpty())
<div class="card" style="padding:48px 24px;text-align:center;border:1.5px solid #1a9e5c;">
    <div style="font-size:32px;margin-bottom:8px;">📚</div>
    <div style="font-size:13px;font-weight:500;color:#1a1a1a;margin-bottom:4px;">{{ __('Asnjë material') }}</div>
    <div style="font-size:11px;color:#9a9a9a;margin-bottom:16px;">{{ __('Shto materialin e parë të trajnimit.') }}</div>
    @if(auth()->user()->role !== 'assistant_trainer')
    <a href="{{ route('trainer.academy.create') }}" class="btn" style="display:inline-block;">+ {{ __('Shto material') }}</a>
    @endif
</div>
@else
<div class="card" style="border:1.5px solid #1a9e5c;overflow:hidden;">
    <table class="tbl">
        <thead>
            <tr>
                <th>{{ __('Materiali') }}</th>
                <th>{{ __('Kategoria') }}</th>
                <th>{{ __('Niveli') }}</th>
                <th>{{ __('Lloji') }}</th>
                <th>{{ __('Trajneri') }}</th>
                <th>{{ __('Data') }}</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @foreach($items as $item)
        @php $lv = $levelMap[$item->level] ?? ['label'=>$item->level,'color'=>'#6b6b6b','bg'=>'#f5f5f5']; @endphp
        <tr>
            <td class="name">
                <div style="display:flex;align-items:center;gap:9px;">
                    <div style="width:32px;height:32px;border-radius:7px;background:{{ $lv['bg'] }};display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">
                        {{ $typeIcons[$item->file_type] ?? '📋' }}
                    </div>
                    <div>
                        <a href="{{ route('trainer.academy.show', $item) }}"
                           style="font-size:12px;font-weight:600;color:#1a1a1a;text-decoration:none;">{{ $item->title }}</a>
                        @if($item->is_shared)
                        <span style="margin-left:5px;font-size:9px;font-weight:600;background:#e8f7f0;color:#1a9e5c;border-radius:10px;padding:1px 6px;">Shared</span>
                        @endif
                    </div>
                </div>
            </td>
            <td>{{ $item->category ?? '—' }}</td>
            <td>
                <span style="font-size:10px;font-weight:600;background:{{ $lv['bg'] }};color:{{ $lv['color'] }};border-radius:10px;padding:2px 8px;">{{ $lv['label'] }}</span>
            </td>
            <td>
                @if($item->file_type)
                <span style="font-size:10px;font-weight:700;color:#9a9a9a;text-transform:uppercase;">{{ $item->file_type }}</span>
                @else —
                @endif
            </td>
            <td>{{ $item->trainer->name }}</td>
            <td style="white-space:nowrap;">{{ $item->created_at->format('d/m/Y') }}</td>
            <td style="text-align:right;white-space:nowrap;">
                @if($item->trainer_id === auth()->id())
                <a href="{{ route('trainer.academy.edit', $item) }}"
                   style="font-size:11px;color:#185fa5;text-decoration:none;font-weight:500;margin-right:10px;">{{ __('Edito') }}</a>
                <form method="POST" action="{{ route('trainer.academy.destroy', $item) }}"
                      onsubmit="return confirm('{{ __('Fshi materialin?') }}')" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit"
                            style="font-size:11px;color:#e24b4a;background:none;border:none;cursor:pointer;padding:0;font-weight:500;">{{ __('Fshi') }}</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
</div>

@if($items->hasPages())
<div style="margin-top:16px;">{{ $items->withQueryString()->links() }}</div>
@endif
@endif

@endsection
