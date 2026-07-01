@extends('layouts.parent')

@section('title', 'Vlerësimet — ' . ($child->user->name ?? ''))

@section('content')
<div class="mb-6">
    <a href="{{ route('parent.child.show', $child->id) }}" class="text-sm text-gray-500 hover:text-gray-700">← Kthehu</a>
    <h1 class="text-2xl font-bold text-gray-800 mt-2">Vlerësimet e {{ $child->user->name ?? '—' }}</h1>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($ratings->isEmpty())
        <div class="p-8 text-center text-gray-400">Asnjë vlerësim i regjistruar.</div>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead style="background:#f5f3ff;">
                    <tr>
                        <th class="text-left px-5 py-3 font-semibold text-gray-600">Data</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">Teknikë</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">Fizik</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">Taktikë</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">Vazhdim.</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">Ekip</th>
                        <th class="text-center px-5 py-3 font-semibold text-gray-600">Mesatare</th>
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
