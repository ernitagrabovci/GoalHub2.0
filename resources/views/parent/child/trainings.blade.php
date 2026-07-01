@extends('layouts.parent')
@section('title', 'Stërvitjet — ' . ($child->user->name ?? ''))

@section('content')
<div class="mb-5">
    <a href="{{ route('parent.child.show', $child->id) }}" class="text-sm" style="color:#1a9e5c;">← Kthehu</a>
    <h1 class="text-xl font-bold mt-2" style="color:#1a1a1a;">Stërvitjet e {{ $child->user->name ?? '—' }}</h1>
    <p class="text-xs mt-0.5" style="color:#9ca3af;">Prezenca dhe orari i stërvitjeve</p>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden" style="border:1.5px solid #1a9e5c;">
    @if($trainings->isEmpty())
        <div class="p-10 text-center">
            <p class="text-sm" style="color:#9ca3af;">Asnjë stërvitje e regjistruar.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
        <table class="w-full text-sm" style="min-width:520px;">
            <thead style="background:#f8f8f8;border-bottom:1px solid #f0f0f0;">
                <tr>
                    <th class="text-left px-5 py-3 font-medium text-xs" style="color:#9b9b9b;">LLOJI</th>
                    <th class="text-left px-5 py-3 font-medium text-xs" style="color:#9b9b9b;">DATA & ORA</th>
                    <th class="text-left px-5 py-3 font-medium text-xs" style="color:#9b9b9b;">LOKACIONI</th>
                    <th class="text-center px-5 py-3 font-medium text-xs" style="color:#9b9b9b;">PREZENCA</th>
                </tr>
            </thead>
            <tbody>
                @foreach($trainings as $training)
                @php
                    $typeLabels = ['tactical'=>'Taktike','physical'=>'Fizike','recovery'=>'Rikuperim','regular'=>'E rregullt'];
                    $status     = $attendanceMap[$training->id] ?? 'unconfirmed';
                    $isFuture   = $training->scheduled_at->isFuture();
                @endphp
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-5 py-3 font-medium" style="color:#1a1a1a;">{{ $typeLabels[$training->type] ?? $training->type }}</td>
                    <td class="px-5 py-3 text-xs" style="color:#6b6b6b;white-space:nowrap;">{{ $training->scheduled_at->format('d.m.Y H:i') }}</td>
                    <td class="px-5 py-3 text-xs" style="color:#9ca3af;">{{ $training->field ?? '—' }}</td>
                    <td class="px-5 py-3 text-center" style="white-space:nowrap;">
                        @if($status === 'present')
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold" style="background:#ecfdf5;color:#1a9e5c;">✓ Prezent</span>
                        @elseif($status === 'absent' && $isFuture)
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold" style="background:#fff7ed;color:#ea580c;">Mungesa lajmëruar</span>
                        @elseif($status === 'absent')
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold" style="background:#fef2f2;color:#dc2626;">Munguar</span>
                        @elseif($isFuture)
                            <span class="text-xs" style="color:#9ca3af;">E ardhshme</span>
                        @else
                            <span class="text-xs" style="color:#9ca3af;">Pa finalizuar</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="p-4">{{ $trainings->links() }}</div>
    @endif
</div>
@endsection
