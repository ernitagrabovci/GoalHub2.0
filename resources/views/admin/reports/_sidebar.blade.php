<div class="shead">{{ __('Nënmodulet') }}</div>
<a href="{{ route('admin.reports.index') }}"    class="sitem {{ request()->routeIs('admin.reports.index')    ? 'act' : '' }}">{{ __('Raportet e lojtarëve') }}</a>
<a href="{{ route('admin.reports.matches') }}"  class="sitem {{ request()->routeIs('admin.reports.matches')  ? 'act' : '' }}">{{ __('Raportet e ndeshjeve') }}</a>
<a href="{{ route('admin.reports.finance') }}"  class="sitem {{ request()->routeIs('admin.reports.finance')  ? 'act' : '' }}">{{ __('Raporti i pagesave') }}</a>
