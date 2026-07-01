@extends('layouts.parent')

@section('title', 'Prezenca — ' . ($child->user->name ?? ''))

@section('content')
<div class="mb-6">
    <a href="{{ route('parent.child.show', $child->id) }}" class="text-sm text-gray-500 hover:text-gray-700">{{ __('← Kthehu') }}</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">{{ __('Prezenca e :name', ['name' => $child->user->name ?? '—']) }}</h1>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($attendances->isEmpty())
        <div class="p-8 text-center text-gray-400">{{ __('Asnjë rekord prezence.') }}</div>
    @else
        <table class="w-full text-sm">
            <thead style="background:#f5f3ff;">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Stërvitja') }}</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">{{ __('Data') }}</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">{{ __('Statusi') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $att)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $att->training->title ?? '—' }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $att->training?->scheduled_at?->format('d.m.Y H:i') }}</td>
                    <td class="px-5 py-3 text-center">
                        @php
                            $sc = ['present'=>'#1a9e5c','absent'=>'#e24b4a','unconfirmed'=>'#f5a623'];
                            $sl = ['present'=>__('Prezent'),'absent'=>__('Munguar'),'unconfirmed'=>__('Pa konfirmuar')];
                        @endphp
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold text-white"
                              style="background:{{ $sc[$att->status] ?? '#6b6b6b' }};">
                            {{ $sl[$att->status] ?? $att->status }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $attendances->links() }}</div>
    @endif
</div>
@endsection
