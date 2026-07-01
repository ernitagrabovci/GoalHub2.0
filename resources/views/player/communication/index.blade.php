@extends('layouts.player')
@section('title', __('Mesazhet'))

@push('styles')
<style>
@media(max-width:768px){
    #msg-outer{grid-template-columns:1fr!important;height:auto!important;}
    #contacts-col{height:300px!important;}
    #chat-col{height:calc(100vh - 420px)!important;min-height:220px;}
}
</style>
@endpush

@section('content')

@php
$roleLabels = [
    'trainer'           => ['label' => __('Trajner'),     'color' => '#185fa5'],
    'assistant_trainer' => ['label' => __('Asistent'),    'color' => '#534ab7'],
    'technical_staff'   => ['label' => __('Staf Teknik'), 'color' => '#c97d0a'],
];
$groups     = $contacts->groupBy('role');
$groupOrder = ['trainer','assistant_trainer','technical_staff'];
@endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Mesazhet') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Komuniko me trajnerin dhe administratorin') }}</div>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div id="msg-outer" style="display:grid;grid-template-columns:260px 1fr;gap:12px;align-items:start;height:calc(100vh - 160px);">

    {{-- ═══ Kolona e majtë: kontaktet ═══ --}}
    <div id="contacts-col" class="card" style="height:100%;overflow-y:auto;display:flex;flex-direction:column;border:1.5px solid #1a9e5c;">

        <div style="position:sticky;top:0;background:#fff;z-index:1;border-bottom:1px solid #f0f0f0;">
            <div class="card-head" style="border-bottom:none;">
                <span class="card-title">{{ __('Kontaktet') }}</span>
                @php $totalUnread = $contacts->sum('unread_count'); @endphp
                @if($totalUnread > 0)
                <span style="background:#e24b4a;color:#fff;border-radius:10px;padding:1px 7px;font-size:10px;font-weight:600;">{{ $totalUnread }}</span>
                @endif
            </div>
            {{-- Kërkim --}}
            <div style="padding:0 10px 8px;">
                <input type="text" id="contact-search" placeholder="{{ __('Kërko...') }}" oninput="filterContacts()"
                       style="width:100%;box-sizing:border-box;padding:6px 10px;font-size:11px;border:1px solid #e5e7eb;border-radius:7px;outline:none;color:#1a1a1a;">
            </div>
        </div>

        @foreach($groupOrder as $role)
        @if($groups->has($role))
        @php $info = $roleLabels[$role] ?? ['label'=>$role,'color'=>'#6b6b6b']; @endphp
        <div class="contact-group" data-role="{{ $role }}"
             style="padding:6px 14px 2px;font-size:10px;font-weight:600;color:#9a9a9a;text-transform:uppercase;letter-spacing:.5px;border-top:1px solid #f5f5f5;">
            {{ $info['label'] }}
        </div>
        @foreach($groups[$role] as $c)
        <a href="{{ route('player.communication.show', $c) }}"
           data-role="{{ $c->role }}" data-name="{{ strtolower($c->name) }}" class="contact-item"
           style="display:flex;align-items:center;gap:9px;padding:9px 14px;text-decoration:none;
                  background:{{ isset($contact) && $contact->id === $c->id ? '#f0faf5' : 'transparent' }};
                  border-left:3px solid {{ isset($contact) && $contact->id === $c->id ? '#f5a623' : 'transparent' }};"
           onmouseover="this.style.background='#f8f8f8'"
           onmouseout="this.style.background='{{ isset($contact) && $contact->id === $c->id ? '#f0faf5' : 'transparent' }}'">
            <div style="width:34px;height:34px;border-radius:50%;background:{{ $info['color'] }}22;border:1px solid {{ $info['color'] }}44;display:flex;align-items:center;justify-content:center;color:{{ $info['color'] }};font-size:11px;font-weight:700;flex-shrink:0;">
                {{ strtoupper(substr($c->name, 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:5px;flex-wrap:wrap;">
                    <span style="font-size:12px;font-weight:{{ $c->unread_count > 0 ? '700' : '500' }};color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:110px;">{{ $c->name }}</span>
                    @if($c->badge)
                    <span style="font-size:9px;padding:1px 5px;border-radius:5px;background:#e8f7f0;color:#0d5c36;font-weight:600;flex-shrink:0;">{{ $c->badge }}</span>
                    @endif
                </div>
                @if($c->last_message)
                <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ Str::limit($c->last_message->body, 28) }}
                </div>
                @else
                <div style="font-size:10px;color:#c0c0c0;">{{ __('Asnjë mesazh akoma') }}</div>
                @endif
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:2px;flex-shrink:0;">
                @if($c->unread_count > 0)
                <span style="background:#e24b4a;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;font-weight:600;">{{ $c->unread_count }}</span>
                @endif
                @if($c->last_message)
                <span style="font-size:10px;color:#b0b0b0;">{{ $c->last_message->created_at->format('H:i') }}</span>
                @endif
            </div>
        </a>
        @endforeach
        @endif
        @endforeach

        @if($contacts->isEmpty())
        <div style="padding:24px;text-align:center;font-size:12px;color:#9a9a9a;">{{ __('Asnjë kontakt i disponueshëm.') }}</div>
        @endif
    </div>

    {{-- ═══ Kolona e djathtë: biseda ═══ --}}
    <div id="chat-col" style="height:100%;display:flex;flex-direction:column;gap:10px;">

        @if(isset($contact))
        @php $cInfo = $roleLabels[$contact->role] ?? ['label'=>$contact->role,'color'=>'#6b6b6b']; @endphp

        {{-- Header --}}
        <div class="card" style="padding:12px 16px;display:flex;align-items:center;gap:10px;flex-shrink:0;border:1.5px solid #1a9e5c;">
            <div style="width:38px;height:38px;border-radius:50%;background:{{ $cInfo['color'] }}22;border:1px solid {{ $cInfo['color'] }}44;display:flex;align-items:center;justify-content:center;color:{{ $cInfo['color'] }};font-size:12px;font-weight:700;">
                {{ strtoupper(substr($contact->name, 0, 2)) }}
            </div>
            <div>
                <div style="font-size:13px;font-weight:600;color:#1a1a1a;">{{ $contact->name }}</div>
                <div style="font-size:10px;color:#9a9a9a;">{{ $cInfo['label'] }}</div>
            </div>
        </div>

        {{-- Thread --}}
        <div class="card" style="flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:8px;border:1.5px solid #1a9e5c;" id="msg-thread">
            @forelse($messages as $msg)
            @php $mine = $msg->sender_id === auth()->id(); @endphp
            <div style="display:flex;justify-content:{{ $mine ? 'flex-end' : 'flex-start' }};">
                <div style="max-width:68%;padding:9px 13px;border-radius:{{ $mine ? '14px 14px 4px 14px' : '14px 14px 14px 4px' }};font-size:12px;line-height:1.5;
                            background:{{ $mine ? '#f5a623' : '#f0f0f0' }};
                            color:{{ $mine ? '#fff' : '#1a1a1a' }};">
                    {{ $msg->body }}
                    <div style="font-size:10px;margin-top:3px;opacity:0.65;text-align:right;">{{ $msg->created_at->format('d/m H:i') }}</div>
                </div>
            </div>
            @empty
            <div style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px;color:#9a9a9a;">
                <div style="font-size:28px;">💬</div>
                <div style="font-size:12px;">{{ __('Filloni bisedën me') }} {{ $contact->name }}</div>
            </div>
            @endforelse
        </div>

        {{-- Send --}}
        <form method="POST" action="{{ route('player.communication.send', $contact) }}"
              class="card" style="padding:10px 14px;display:flex;gap:8px;align-items:center;flex-shrink:0;border:1.5px solid #1a9e5c;">
            @csrf
            <input type="text" name="body" required placeholder="{{ __('Shkruaj mesazhin për') }} {{ $contact->name }}..." class="input" style="flex:1;">
            <button type="submit" class="btn" style="flex-shrink:0;background:#f5a623;border-color:#f5a623;">{{ __('Dërgo') }}</button>
        </form>

        @else
        <div class="card" style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;border:1.5px solid #1a9e5c;">
            <div style="font-size:40px;">💬</div>
            <div style="font-size:14px;font-weight:500;color:#1a1a1a;">{{ __('Zgjedh një kontakt') }}</div>
            <div style="font-size:12px;color:#9a9a9a;">{{ __('Kliko mbi një emër në të majtë për të hapur bisedën') }}</div>
        </div>
        @endif

    </div>
</div>

<script>
var thread = document.getElementById('msg-thread');
if (thread) thread.scrollTop = thread.scrollHeight;

function filterContacts() {
    var search = document.getElementById('contact-search').value.toLowerCase().trim();
    document.querySelectorAll('.contact-item').forEach(function(el) {
        var name = el.getAttribute('data-name') || '';
        el.style.display = name.includes(search) ? 'flex' : 'none';
    });
    document.querySelectorAll('.contact-group').forEach(function(header) {
        var role = header.getAttribute('data-role');
        var hasVisible = Array.from(document.querySelectorAll('.contact-item[data-role="' + role + '"]'))
            .some(el => el.style.display !== 'none');
        header.style.display = hasVisible ? 'block' : 'none';
    });
}
</script>

@endsection
