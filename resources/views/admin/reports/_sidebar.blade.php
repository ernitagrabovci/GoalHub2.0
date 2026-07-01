<div class="shead">Nënmodulet</div>
<a href="{{ route('admin.reports.index') }}"    class="sitem {{ request()->routeIs('admin.reports.index')    ? 'act' : '' }}">Raportet e lojtarëve</a>
<a href="{{ route('admin.reports.matches') }}"  class="sitem {{ request()->routeIs('admin.reports.matches')  ? 'act' : '' }}">Raportet e ndeshjeve</a>
<a href="{{ route('admin.reports.finance') }}"  class="sitem {{ request()->routeIs('admin.reports.finance')  ? 'act' : '' }}">Raporti i pagesave</a>
