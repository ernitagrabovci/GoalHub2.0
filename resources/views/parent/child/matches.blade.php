@extends('layouts.parent')
@section('title', 'Ndeshjet — ' . ($child->user->name ?? ''))

@section('content')
<div class="mb-5">
    <a href="{{ route('parent.child.show', $child->id) }}" class="text-sm" style="color:#1a9e5c;">{{ __('← Kthehu') }}</a>
    <h1 class="text-xl font-bold mt-2" style="color:#1a1a1a;">{{ __('Ndeshjet e :name', ['name' => $child->user->name ?? '—']) }}</h1>
    <p class="text-xs mt-0.5" style="color:#9ca3af;">{{ __('Orari dhe rezultatet e sezonit') }}</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($matches->isEmpty())
        <div class="p-10 text-center">
            <p class="text-sm" style="color:#9ca3af;">{{ __('Asnjë ndeshje e regjistruar.') }}</p>
        </div>
    @else
        <div style="overflow-x:auto;">
        <table class="w-full text-sm" style="min-width:540px;">
            <thead>
                <tr style="background:#f8f8f8;border-bottom:1px solid #f0f0f0;">
                    <th class="px-5 py-3 text-left font-medium text-xs" style="color:#9b9b9b;">{{ __('NDESHJA') }}</th>
                    <th class="px-5 py-3 text-left font-medium text-xs" style="color:#9b9b9b;">{{ __('DATA') }}</th>
                    <th class="px-5 py-3 text-left font-medium text-xs" style="color:#9b9b9b;">{{ __('VENDNDODHJA') }}</th>
                    <th class="px-5 py-3 text-center font-medium text-xs" style="color:#9b9b9b;">{{ __('REZULTATI') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($matches as $match)
                @php
                    $homeTeam   = $match->venue === 'home' ? ($club?->name ?? '—') : $match->opponent;
                    $awayTeam   = $match->venue === 'home' ? $match->opponent : ($club?->name ?? '—');
                    $isUpcoming = $match->status === 'upcoming';
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="font-medium" style="color:#1a1a1a;">{{ $homeTeam }} — {{ $awayTeam }}</div>
                        @if($match->competition)
                        <div class="text-xs mt-0.5" style="color:#9b9b9b;">{{ $match->competition }}</div>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-xs" style="color:#6b6b6b;white-space:nowrap;">
                        {{ $match->scheduled_at->format('d M Y, H:i') }}
                    </td>
                    <td class="px-5 py-3" style="white-space:nowrap;">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                              style="background:{{ $match->venue === 'home' ? '#e8f7f0' : '#fff8e6' }};color:{{ $match->venue === 'home' ? '#1a9e5c' : '#f5a623' }};">
                            {{ $match->venue === 'home' ? __('Shtëpi') : __('Mysafir') }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center" style="white-space:nowrap;">
                        @if($isUpcoming)
                            <span class="text-xs px-2 py-0.5 rounded-full font-medium" style="background:#e6f0ff;color:#185fa5;">{{ __('E ardhshme') }}</span>
                        @elseif($match->goals_for !== null && $match->goals_against !== null)
                        @php
                            $isWin  = $match->goals_for > $match->goals_against;
                            $isDraw = $match->goals_for == $match->goals_against;
                            $rc = $isWin ? '#1a9e5c' : ($isDraw ? '#f5a623' : '#e24b4a');
                            $rb = $isWin ? '#e8f7f0' : ($isDraw ? '#fff8e6' : '#fef2f2');
                            $rl = $isWin ? __('F') : ($isDraw ? __('B') : __('H'));
                        @endphp
                        <div class="inline-flex items-center gap-1.5">
                            <span class="font-bold" style="color:#1a1a1a;">{{ $match->goals_for }} — {{ $match->goals_against }}</span>
                            <span class="text-xs font-bold px-1.5 py-0.5 rounded" style="background:{{ $rb }};color:{{ $rc }};">{{ $rl }}</span>
                        </div>
                        @else
                            <span style="color:#c0c0c0;">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="p-4">{{ $matches->links() }}</div>
    @endif
</div>
@endsection
