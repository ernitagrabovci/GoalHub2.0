<div class="shead">Nënmodulet</div>
<a href="{{ route('admin.finance.index') }}" class="sitem {{ request()->routeIs('admin.finance.index') ? 'act' : '' }}">Pasqyra financiare</a>
<a href="{{ route('admin.finance.fees') }}" class="sitem {{ request()->routeIs('admin.finance.fees','admin.finance.show') ? 'act' : '' }}">
    Kuotat e anëtarësisë
    @php $delayed = \App\Models\MembershipFee::whereIn('status',['delayed','critical'])->count(); @endphp
    @if($delayed > 0)<span class="sbadge">{{ $delayed }}</span>@endif
</a>
<a href="{{ route('admin.finance.expenses') }}" class="sitem {{ request()->routeIs('admin.finance.expenses') ? 'act' : '' }}">Shpenzimet</a>
<a href="{{ route('admin.finance.invoices') }}" class="sitem {{ request()->routeIs('admin.finance.invoices') ? 'act' : '' }}">Faturat</a>
<a href="{{ route('admin.finance.reports') }}" class="sitem {{ request()->routeIs('admin.finance.reports') ? 'act' : '' }}">Raportet financiare</a>
