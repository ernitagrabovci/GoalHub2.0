<div class="shead">Nënmodulet</div>
<a href="{{ route('admin.players.create') }}"
   class="sitem {{ request()->routeIs('admin.players.create') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11c0-2.5 2-4 4.5-4M9 7.5v4M11 9.5H9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Regjistro lojtar
</a>
<a href="{{ route('admin.players.index') }}"
   class="sitem {{ request()->routeIs('admin.players.index') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 5.5h5M4 7.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Lista e lojtarëve
</a>
@if(isset($player))
<a href="{{ route('admin.players.show', $player) }}"
   class="sitem {{ request()->routeIs('admin.players.show','admin.players.edit') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11.5c0-2.5 2.2-4.5 5-4.5s5 2 5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Profili i lojtarit
</a>
@else
<span class="sitem" style="opacity:.35;cursor:default;pointer-events:none;">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11.5c0-2.5 2.2-4.5 5-4.5s5 2 5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Profili i lojtarit
</span>
@endif
<a href="{{ route('admin.players.statistics') }}"
   class="sitem {{ request()->routeIs('admin.players.statistics') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><path d="M2 11V7M5 11V4M8 11V6M11 11V2" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Statistikat
</a>
<a href="{{ route('admin.players.medical') }}"
   class="sitem {{ request()->routeIs('admin.players.medical') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="2" y="2" width="9" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 4.5v4M4.5 6.5h4" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    Kartela mjekësore
    @if(($stats['injured'] ?? 0) > 0)
    <span class="sbadge">{{ $stats['injured'] }}</span>
    @endif
</a>
<a href="{{ route('admin.players.ratings') }}"
   class="sitem {{ request()->routeIs('admin.players.ratings') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><path d="M6.5 1.5l1.3 2.8 3 .4-2.2 2.1.5 3-2.6-1.4L3.9 9.8l.5-3L2.2 4.7l3-.4z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
    Vlerësimet
</a>
