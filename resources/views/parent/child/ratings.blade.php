@extends('layouts.parent')

@section('title', 'Vlerësimet — ' . ($child->user->name ?? ''))

@section('content')
<div class="mb-6">
    <a href="{{ route('parent.child.show', $child->id) }}" class="text-sm text-gray-500 hover:text-gray-700">{{ __('← Kthehu') }}</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ __('Vlerësimet e :name', ['name' => $child->user->name ?? '—']) }}</h1>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($ratings->isEmpty())
        <div class="p-8 text-center text-gray-400">{{ __('Asnjë vlerësim i regjistruar.') }}</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead style="background:#f5f3ff;">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Data') }}</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Teknikë') }}</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Fizik') }}</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Taktikë') }}</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Vazhdim.') }}</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Ekip') }}</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Mesatare') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ratings as $r)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-5 py-3 text-gray-600">{{ $r->rated_at ?? $r->created_at->format('d.m.Y') }}</td>
                        <td class="px-5 py-3 text-center">{{ $r->technique }}</td>
                        <td class="px-5 py-3 text-center">{{ $r->physical }}</td>
                        <td class="px-5 py-3 text-center">{{ $r->tactics }}</td>
                        <td class="px-5 py-3 text-center">{{ $r->consistency }}</td>
                        <td class="px-5 py-3 text-center">{{ $r->teamwork }}</td>
                        <td class="px-5 py-3 text-center font-bold" style="color:#534ab7;">{{ number_format($r->average, 1) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $ratings->links() }}</div>
    @endif
</div>
@endsection
