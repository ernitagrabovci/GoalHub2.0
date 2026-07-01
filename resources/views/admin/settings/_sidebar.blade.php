@php $sub = request()->routeIs('admin.settings.llogaria') ? 'llogaria'
    : (request()->routeIs('admin.settings.klubi')     ? 'klubi'
    : (request()->routeIs('admin.settings.sezoni')    ? 'sezoni'
    : (request()->routeIs('admin.settings.njoftimet') ? 'njoftimet'
    : (request()->routeIs('admin.settings.siguria')   ? 'siguria' : 'llogaria')))); @endphp

<div style="padding:8px;border-bottom:1px solid #f0f0f0;margin-bottom:6px;">
    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ __('Cilësimet') }}</div>
    <div style="font-size:10px;color:#9a9a9a;">{{ __('Platforma GoalHub') }}</div>
</div>

<div style="font-size:9.5px;font-weight:500;color:#9a9a9a;text-transform:uppercase;letter-spacing:.07em;padding:6px 8px 3px;margin-top:4px;">{{ __('Nënmodulet') }}</div>

<a href="{{ route('admin.settings.llogaria') }}" class="sitem {{ $sub==='llogaria'?'act':'' }}">
    <svg viewBox="0 0 13 13" fill="none" style="width:13px;height:13px;flex-shrink:0;"><circle cx="6.5" cy="4.5" r="2.5" stroke="currentColor" stroke-width="1.2"/><path d="M1.5 11.5c0-2.5 2.2-4.5 5-4.5s5 2 5 4.5" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Cilësimet e llogarisë') }}
</a>
<a href="{{ route('admin.settings.klubi') }}" class="sitem {{ $sub==='klubi'?'act':'' }}">
    <svg viewBox="0 0 13 13" fill="none" style="width:13px;height:13px;flex-shrink:0;"><rect x="1.5" y="4" width="10" height="8" rx="1" stroke="currentColor" stroke-width="1.2"/><path d="M4.5 4V3a2 2 0 014 0v1" stroke="currentColor" stroke-width="1.2"/></svg>
    {{ __('Cilësimet e klubit') }}
</a>
<a href="{{ route('admin.settings.sezoni') }}" class="sitem {{ $sub==='sezoni'?'act':'' }}">
    <svg viewBox="0 0 13 13" fill="none" style="width:13px;height:13px;flex-shrink:0;"><rect x="1" y="2" width="11" height="10" rx="1.5" stroke="currentColor" stroke-width="1.2"/><path d="M1 5.5h11M4 1v3M9 1v3" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Cilësimet e sezonit') }}
</a>
<a href="{{ route('admin.settings.njoftimet') }}" class="sitem {{ $sub==='njoftimet'?'act':'' }}">
    <svg viewBox="0 0 13 13" fill="none" style="width:13px;height:13px;flex-shrink:0;"><path d="M6.5 1.5a4 4 0 014 4v2l1 1.5H2l1-1.5v-2a4 4 0 014-4zM5 9.5a1.5 1.5 0 003 0" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/></svg>
    {{ __('Njoftimet') }}
</a>
<a href="{{ route('admin.settings.siguria') }}" class="sitem {{ $sub==='siguria'?'act':'' }}">
    <svg viewBox="0 0 13 13" fill="none" style="width:13px;height:13px;flex-shrink:0;"><path d="M6.5 1.5L2 3.5v4c0 2.5 2 4 4.5 5 2.5-1 4.5-2.5 4.5-5v-4L6.5 1.5z" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
    {{ __('Siguria') }}
</a>