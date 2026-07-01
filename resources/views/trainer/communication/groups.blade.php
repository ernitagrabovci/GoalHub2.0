@extends('layouts.trainer')
@section('title', __('Grupet'))
@section('content')
<a href="javascript:history.back()" class="btn-back">← {{ __('Kthehu') }}</a>

<div class="flex justify-between items-center mb-5">
    <div>
        <h1 class="text-xl font-bold" style="color:#1a1a1a">{{ __('Grupet e komunikimit') }}</h1>
        <p class="text-xs mt-0.5" style="color:#9b9b9b">{{ __('Krijo grupe të personalizuara me lojtarë të zgjedhur') }}</p>
    </div>
    <button onclick="document.getElementById('modal-group').style.display='flex'"
            class="px-4 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
        + {{ __('Grup i ri') }}
    </button>
</div>

@if(session('success'))
<div class="mb-4 p-3 rounded-lg text-sm" style="background:#e8f7f0;color:#0d5c36">{{ session('success') }}</div>
@endif

@if($groups->isEmpty())
<div class="bg-white rounded-xl p-10 shadow-sm text-center" style="border:1.5px solid #1a9e5c">
    <div class="text-4xl mb-3">👥</div>
    <p class="text-sm font-medium" style="color:#1a1a1a">{{ __('Nuk ka grupe të krijuara.') }}</p>
    <p class="text-xs mt-1" style="color:#9b9b9b">{{ __('Krijo grupin e parë duke klikuar "+ Grup i ri".') }}</p>
</div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($groups as $g)
    <a href="{{ route('trainer.groups.show', $g) }}"
       class="bg-white rounded-xl shadow-sm overflow-hidden flex flex-col hover:shadow-md transition-shadow"
       style="border:1.5px solid #1a9e5c;text-decoration:none;">
        <div class="p-4 flex-1">
            <div class="flex items-start justify-between mb-2">
                <h3 class="font-semibold text-sm" style="color:#1a1a1a">{{ $g->name }}</h3>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium"
                      style="background:#e8f7f0;color:#1a9e5c">{{ $g->members->count() }} {{ __('lojtarë') }}</span>
            </div>
            <p class="text-xs mb-3" style="color:#9b9b9b">{{ $g->team->name }}</p>
            <div class="flex flex-wrap gap-1">
                @foreach($g->members->take(4) as $m)
                <span class="text-xs px-2 py-0.5 rounded-full" style="background:#f0f0f0;color:#6b6b6b">
                    {{ $m->name }}
                </span>
                @endforeach
                @if($g->members->count() > 4)
                <span class="text-xs px-2 py-0.5 rounded-full" style="background:#f0f0f0;color:#9b9b9b">
                    +{{ $g->members->count() - 4 }}
                </span>
                @endif
            </div>
        </div>
        <div class="px-4 py-2.5 flex items-center justify-between" style="background:#f8f8f8;border-top:1px solid #f0f0f0">
            @if($g->lastMessage)
            <span class="text-xs truncate" style="color:#9b9b9b;max-width:160px">{{ $g->lastMessage->body }}</span>
            <div class="flex items-center gap-2 flex-shrink-0 ml-2">
                @php $gUnread = $g->messages()->where('sender_id','!=',auth()->id())->where('is_read',false)->count(); @endphp
                @if($gUnread > 0)
                <span class="w-5 h-5 rounded-full text-xs flex items-center justify-center text-white font-bold" style="background:#e24b4a">{{ $gUnread }}</span>
                @endif
                <span class="text-xs" style="color:#c0c0c0">{{ $g->lastMessage->created_at?->diffForHumans() ?? '—' }}</span>
            </div>
            @else
            <span class="text-xs" style="color:#c0c0c0">{{ __('Asnjë mesazh akoma') }}</span>
            @endif
        </div>
    </a>
    @endforeach
</div>
@endif

{{-- Modal: Grup i ri --}}
<div id="modal-group" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;"
     onclick="if(event.target===this)this.style.display='none'">
    <div class="bg-white rounded-xl p-6 shadow-xl" style="width:480px;max-height:90vh;overflow-y:auto;border:1.5px solid #1a9e5c;">
        <h2 class="font-semibold mb-4" style="color:#1a1a1a">{{ __('Krijo grup të ri') }}</h2>
        <form method="POST" action="{{ route('trainer.groups.store') }}" id="form-group">
            @csrf
            <div class="mb-4">
                <label class="block text-xs font-medium mb-1" style="color:#6b6b6b">{{ __('Emri i grupit *') }}</label>
                <input type="text" name="name" required
                       class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none"
                       style="border-color:#e0e0e0" placeholder="{{ __('p.sh. Mbrojtësit, Sulmuesit...') }}">
            </div>

            @if($teams->count() > 1)
            <div class="mb-4">
                <label class="block text-xs font-medium mb-1" style="color:#6b6b6b">{{ __('Ekipi *') }}</label>
                <select name="team_id" id="modal-team-select" required
                        class="w-full px-3 py-2 rounded-lg border text-sm focus:outline-none"
                        style="border-color:#e0e0e0" onchange="loadPlayers(this.value)">
                    <option value="">{{ __('Zgjedh ekipin') }}</option>
                    @foreach($teams as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
            @else
            <input type="hidden" name="team_id" value="{{ $teams->first()?->id }}">
            @endif

            <div class="mb-4">
                <label class="block text-xs font-medium mb-1" style="color:#6b6b6b">{{ __('Zgjedh lojtarët * (min. 2)') }}</label>
                <div id="player-list" class="space-y-1 max-h-52 overflow-y-auto border rounded-lg p-2" style="border-color:#e0e0e0">
                    @foreach($teams->first()?->players ?? [] as $pl)
                    <label class="flex items-center gap-2 px-2 py-1.5 rounded hover:bg-gray-50 cursor-pointer text-sm" style="color:#1a1a1a">
                        <input type="checkbox" name="member_ids[]" value="{{ $pl->user_id }}" class="rounded">
                        {{ $pl->user->name }}
                        <span class="text-xs ml-auto" style="color:#9b9b9b">{{ $pl->position }} · #{{ $pl->jersey_number }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-group').style.display='none'"
                        class="px-4 py-2 rounded-lg border text-sm" style="border-color:#e0e0e0;color:#6b6b6b">
                    {{ __('Anulo') }}
                </button>
                <button type="submit" class="px-4 py-2 rounded-lg text-white text-sm font-medium" style="background:#1a9e5c">
                    {{ __('Krijo grupin') }}
                </button>
            </div>
        </form>
    </div>
</div>

@php
$teamsData = $teams->map(fn($t) => [
    'id'      => $t->id,
    'players' => $t->players->map(fn($p) => [
        'user_id'  => $p->user_id,
        'name'     => $p->user->name,
        'position' => $p->position,
        'jersey'   => $p->jersey_number,
    ])->values(),
]);
@endphp

<script>
const teamsData = @json($teamsData);

function loadPlayers(teamId) {
    const team = teamsData.find(t => t.id == teamId);
    const list = document.getElementById('player-list');
    if (!team) { list.innerHTML = ''; return; }
    list.innerHTML = team.players.map(p => `
        <label class="flex items-center gap-2 px-2 py-1.5 rounded hover:bg-gray-50 cursor-pointer text-sm" style="color:#1a1a1a">
            <input type="checkbox" name="member_ids[]" value="${p.user_id}" class="rounded">
            ${p.name}
            <span class="text-xs ml-auto" style="color:#9b9b9b">${p.position} · #${p.jersey}</span>
        </label>
    `).join('');
}
</script>

@endsection
