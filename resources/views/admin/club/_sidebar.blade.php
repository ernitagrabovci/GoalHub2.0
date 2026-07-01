<div class="shead">{{ __('Nënmodulet') }}</div>

<a href="{{ route('admin.club.profili') }}"
   class="sitem {{ request()->routeIs('admin.club.profili') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><circle cx="6.5" cy="5.5" r="1.5" stroke="currentColor" stroke-width="1.1"/><path d="M3.5 9c0-1.4 1.3-2 3-2s3 .6 3 2" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/></svg>
    {{ __('Profili i klubit') }}
</a>

<a href="{{ route('admin.club.sezoni') }}"
   class="sitem {{ request()->routeIs('admin.club.sezoni') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="10" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M4 1v2M9 1v2M1 5h11" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/><path d="M4 7.5h5M4 9.5h3" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/></svg>
    {{ __('Sezoni') }}
</a>

<a href="{{ route('admin.club.fushat') }}"
   class="sitem {{ request()->routeIs('admin.club.fushat') ? 'act' : '' }}">
    <svg viewBox="0 0 13 13" fill="none"><rect x="1" y="2" width="11" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M6.5 2v9M1 6.5h11" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/><circle cx="6.5" cy="6.5" r="1.5" stroke="currentColor" stroke-width="1.1"/></svg>
    {{ __('Fushat e stërvitjes') }}
</a>
