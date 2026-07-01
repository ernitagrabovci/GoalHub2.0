<div class="shead">{{ __('Akademia') }}</div>

<a href="{{ route('trainer.academy.index') }}"
   class="sitem {{ request()->routeIs('trainer.academy.index','trainer.academy.show','trainer.academy.create','trainer.academy.edit') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 5.5h5M4 7.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Libraria') }}
</a>

<a href="{{ route('trainer.academy.videos') }}"
   class="sitem {{ request()->routeIs('trainer.academy.videos') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2.5" width="8" height="8" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M9 5l3-1.5v6L9 8" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
    {{ __('Video Strategjia') }}
</a>

<a href="{{ route('trainer.academy.sessions') }}"
   class="sitem {{ request()->routeIs('trainer.academy.sessions') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="1.5" width="11" height="10" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 4.5h5M4 6.5h5M4 8.5h3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Planet e Sesioneve') }}
</a>

@if(auth()->user()->role !== 'assistant_trainer')
<div class="shead" style="margin-top:8px;">{{ __('Veprime') }}</div>
<a href="{{ route('trainer.academy.create') }}"
   class="sitem {{ request()->routeIs('trainer.academy.create') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><circle cx="6.5" cy="6.5" r="5" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 4v5M4 6.5h5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Shto material') }}
</a>
@endif
