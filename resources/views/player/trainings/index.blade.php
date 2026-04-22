@extends('layouts.player')

@section('title', 'Stërvitjet')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Stërvitjet</h1>
    <p class="text-gray-500 text-sm">Orari i stërvitjeve të ekipit tuaj</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    @if($trainings->isEmpty())
        <div class="p-8 text-center text-gray-400">Asnjë stërvitje e regjistruar.</div>
    @else
        <table class="w-full text-sm">
            <thead style="background:#fff8f0;">
                <tr>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Titulli</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Data & Ora</th>
                    <th class="text-left px-5 py-3 font-semibold text-gray-600">Lokacioni</th>
                    <th class="text-center px-5 py-3 font-semibold text-gray-600">Prezenca</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @foreach($trainings as $training)
                @php $attended = in_array($training->id, $attendedIds); @endphp
                <tr class="border-t hover:bg-gray-50">
                    @php
                        $typeLabels = ['tactical'=>'Taktike','physical'=>'Fizike','recovery'=>'Rikuperim','regular'=>'E rregullt'];
                    @endphp
                    <td class="px-5 py-3 font-medium text-gray-800">{{ $typeLabels[$training->type] ?? $training->type }}</td>
                    <td class="px-5 py-3 text-gray-600">{{ $training->scheduled_at->format('d.m.Y H:i') }}</td>
                    <td class="px-5 py-3 text-gray-500">{{ $training->field ?? '—' }}</td>
                    <td class="px-5 py-3 text-center">
                        @if($attended)
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold text-white" style="background:#1a9e5c;">✓ Prezent</span>
                        @elseif($training->scheduled_at->isFuture())
                            <span class="text-xs text-gray-400">E ardhshme</span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold text-white" style="background:#e24b4a;">Munguar</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <a href="{{ route('player.trainings.show', $training) }}"
                           class="text-xs font-medium px-3 py-1.5 rounded-lg text-white"
                           style="background:#f5a623;">Shiko</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $trainings->links() }}</div>
    @endif
</div>
@endsection
