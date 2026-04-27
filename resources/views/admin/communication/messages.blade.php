@extends('layouts.admin')
@section('title', 'Mesazhet direkte')
@section('module-label', 'Komunikimet')

@section('sidebar-nav')
@include('admin.communication._sidebar')
@endsection

@section('content')

@php
$roleLabels = [
    'trainer'          => ['label' => 'Trajner',      'color' => '#1a9e5c'],
    'assistant_trainer'=> ['label' => 'Asistent',     'color' => '#185fa5'],
    'technical_staff'  => ['label' => 'Staf Teknik',  'color' => '#534ab7'],
    'financier'        => ['label' => 'Financier',    'color' => '#185fa5'],
];
$groupOrder = ['trainer', 'assistant_trainer', 'technical_staff', 'financier'];
$groups     = $contacts->groupBy('role');
@endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Mesazhet direkte</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Komunikimet me stafin e klubit</div>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:260px 1fr;gap:12px;align-items:start;height:calc(100vh - 160px);">

    {{-- Kolona e majtë: kontaktet --}}
    <div class="card" style="height:100%;overflow-y:auto;display:flex;flex-direction:column;">
        <div style="position:sticky;top:0;background:#fff;z-index:1;border-bottom:1px solid #f0f0f0;">
            <div class="card-head" style="border-bottom:none;">
                <span class="card-title">Kontaktet</span>
                @php $totalUnread = $contacts->sum('unread_count'); @endphp
                @if($totalUnread > 0)
                <span style="background:#e24b4a;color:#fff;border-radius:10px;padding:1px 7px;font-size:10px;font-weight:600;">{{ $totalUnread }}</span>
                @endif
            </div>
            <div style="padding:0 10px 8px;">
                <input type="text" id="contact-search" placeholder="Kërko..." oninput="filterContacts()"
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
        @foreach($groups[$role] as $contact)
        <a href="{{ route('admin.communication.messages', ['with' => $contact->id]) }}"
           data-role="{{ $contact->role }}" data-name="{{ strtolower($contact->name) }}" class="contact-item"
           style="display:flex;align-items:center;gap:9px;padding:8px 14px;text-decoration:none;
                  background:{{ isset($activeUser) && $activeUser->id === $contact->id ? '#f0faf5' : 'transparent' }};
                  border-left:3px solid {{ isset($activeUser) && $activeUser->id === $contact->id ? '#1a9e5c' : 'transparent' }};"
           onmouseover="this.style.background='#f8f8f8'"
           onmouseout="this.style.background='{{ isset($activeUser) && $activeUser->id === $contact->id ? '#f0faf5' : 'transparent' }}'">
            <div style="width:34px;height:34px;border-radius:50%;background:{{ $info['color'] }}22;border:1px solid {{ $info['color'] }}44;display:flex;align-items:center;justify-content:center;color:{{ $info['color'] }};font-size:11px;font-weight:700;flex-shrink:0;">
                {{ strtoupper(substr($contact->name, 0, 2)) }}
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:12px;font-weight:{{ $contact->unread_count > 0 ? '700' : '500' }};color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $contact->name }}
                </div>
                @if($contact->last_message)
                <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ Str::limit($contact->last_message->body, 28) }}
                </div>
                @endif
            </div>
            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:2px;flex-shrink:0;">
                @if($contact->unread_count > 0)
                <span style="background:#e24b4a;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;font-weight:600;">{{ $contact->unread_count }}</span>
                @endif
                @if($contact->last_message)
                <span style="font-size:10px;color:#b0b0b0;">{{ $contact->last_message->created_at->format('H:i') }}</span>
                @endif
            </div>
        </a>
        @endforeach
        @endif
        @endforeach
    </div>

    {{-- Kolona e djathtë: biseda --}}
    <div style="height:100%;display:flex;flex-direction:column;gap:10px;">

        @if(isset($activeUser))
        @php $uInfo = $roleLabels[$activeUser->role] ?? ['label'=>$activeUser->role,'color'=>'#6b6b6b']; @endphp

        <div class="card" style="padding:12px 16px;display:flex;align-items:center;gap:10px;flex-shrink:0;">
            <div style="width:38px;height:38px;border-radius:50%;background:{{ $uInfo['color'] }}22;border:1px solid {{ $uInfo['color'] }}44;display:flex;align-items:center;justify-content:center;color:{{ $uInfo['color'] }};font-size:12px;font-weight:700;">
                {{ strtoupper(substr($activeUser->name, 0, 2)) }}
            </div>
            <div>
                <div style="font-size:13px;font-weight:600;color:#1a1a1a;">{{ $activeUser->name }}</div>
                <div style="font-size:10px;color:#9a9a9a;">{{ $uInfo['label'] }}</div>
            </div>
        </div>

        <div class="card" style="flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:8px;" id="msg-thread">
            @forelse($thread as $msg)
            @php $mine = $msg->sender_id === auth()->id(); @endphp
            <div style="display:flex;justify-content:{{ $mine ? 'flex-end' : 'flex-start' }};">
                <div style="max-width:68%;padding:9px 13px;border-radius:{{ $mine ? '14px 14px 4px 14px' : '14px 14px 14px 4px' }};font-size:12px;line-height:1.5;
                            background:{{ $mine ? '#1a9e5c' : '#f0f0f0' }};
                            color:{{ $mine ? '#fff' : '#1a1a1a' }};">
                    {{ $msg->body }}
                    <div style="font-size:10px;margin-top:3px;opacity:0.65;text-align:right;">{{ $msg->created_at->format('d/m H:i') }}</div>
                </div>
            </div>
            @empty
            <div style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px;color:#9a9a9a;">
                <div style="font-size:28px;">💬</div>
                <div style="font-size:12px;">Filloni bisedën me {{ $activeUser->name }}</div>
            </div>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.communication.message') }}"
              class="card" style="padding:10px 14px;display:flex;gap:8px;align-items:center;flex-shrink:0;">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
            <input type="hidden" name="redirect_to" value="{{ route('admin.communication.messages', ['with' => $activeUser->id]) }}">
            <input type="text" name="body" required placeholder="Shkruaj mesazhin për {{ $activeUser->name }}..." class="input" style="flex:1;">
            <button type="submit" class="btn" style="flex-shrink:0;">Dërgo</button>
        </form>

        @else
        <div class="card" style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;">
            <div style="font-size:40px;">💬</div>
            <div style="font-size:14px;font-weight:500;color:#1a1a1a;">Zgjedh një kontakt</div>
            <div style="font-size:12px;color:#9a9a9a;">Kliko mbi një emër në të majtë për të hapur bisedën</div>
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
