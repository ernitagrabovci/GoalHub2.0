@extends('layouts.admin')
@section('title', __('Raporti i Lojtarëve'))
@section('content')
<a href="javascript:history.back()" class="btn-back">{{ __('← Kthehu') }}</a>
<div class="mb-6">
    <h1 class="text-2xl font-bold" style="color:#1a1a1a">{{ __('Raporti i Lojtarëve') }}</h1>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    <table class="w-full text-sm">
        <thead><tr style="background:#1a9e5c">
            <th class="px-4 py-3 text-left text-white font-medium">{{ __('Lojtari') }}</th>
            <th class="px-4 py-3 text-left text-white font-medium">{{ __('Ekipi') }}</th>
            <th class="px-4 py-3 text-left text-white font-medium">{{ __('Pozicioni') }}</th>
            <th class="px-4 py-3 text-left text-white font-medium">{{ __('Statusi') }}</th>
            <th class="px-4 py-3 text-left text-white font-medium">{{ __('Lëndime') }}</th>
            <th class="px-4 py-3 text-left text-white font-medium">{{ __('Kuota Papaguara') }}</th>
        </tr></thead>
        <tbody>
            @foreach($players as $p)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-3">
                    <div class="font-medium" style="color:#1a1a1a">{{ $p->user->name }}</div>
                    <div class="text-xs" style="color:#6b6b6b">{{ __('Nr.') }}{{ $p->jersey_number }}</div>
                </td>
                <td class="px-4 py-3" style="color:#6b6b6b">{{ $p->team->name }}</td>
                <td class="px-4 py-3"><span class="px-2 py-1 rounded text-xs font-bold" style="background:#e8f7f0;color:#1a9e5c">{{ $p->position }}</span></td>
                <td class="px-4 py-3">
                    <span class="text-xs" style="color:{{ $p->health_status==='active' ? '#1a9e5c' : '#e24b4a' }}">{{ ucfirst($p->health_status) }}</span>
                </td>
                <td class="px-4 py-3">{{ $p->injuries->count() }}</td>
                <td class="px-4 py-3">
                    <span style="color:{{ $p->fees->whereIn('status',['unpaid','delayed','critical'])->count() > 0 ? '#e24b4a' : '#1a9e5c' }}">
                        {{ $p->fees->whereIn('status',['unpaid','delayed','critical'])->count() }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
