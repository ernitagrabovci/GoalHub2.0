<div class="shead">{{ __('Nënmodulet') }}</div>
<a href="{{ route('admin.finance.fees') }}" class="sitem {{ request()->routeIs('admin.finance.fees','admin.finance.show','admin.finance.index') ? 'act' : '' }}">
    {{ __('Lista e pagesave') }}
    @php $delayed = \App\Models\MembershipFee::whereIn('status',['delayed','critical'])->count(); @endphp
    @if($delayed > 0)<span class="sbadge">{{ $delayed }}</span>@endif
</a>
<a href="{{ route('admin.finance.reports') }}" class="sitem {{ request()->routeIs('admin.finance.reports') ? 'act' : '' }}">{{ __('Raporti') }}</a>
