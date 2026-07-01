@extends('layouts.admin')
@section('title', __('Mesazhet direkte'))
@section('module-label', __('Komunikimet'))

@section('sidebar-nav')
@include('admin.communication._sidebar')
@endsection

@section('content')

@php
$roleLabels = [
    'trainer'          => ['label' => __('Trajner'),      'color' => '#1a9e5c'],
    'assistant_trainer'=> ['label' => __('Asistent'),     'color' => '#185fa5'],
    'technical_staff'  => ['label' => __('Staf Teknik'),  'color' => '#534ab7'],
    'financier'        => ['label' => __('Financier'),    'color' => '#185fa5'],
];
$groupOrder = ['trainer', 'assistant_trainer', 'technical_staff', 'financier'];
$contactGroups = $contacts->groupBy('role');
$totalUnread = $contacts->sum('unread_count') + $groups->sum('unread_count');
@endphp

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">{{ __('Mesazhet direkte') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">{{ __('Komunikimet me stafin e klubit') }}</div>
    </div>
    <div style="display:flex;gap:8px;align-items:center;">
        @if($totalUnread > 0)
        <form method="POST" action="{{ route('admin.communication.mark.read') }}">
            @csrf
            <button type="submit" class="btn-o" style="font-size:11px;padding:6px 12px;">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" style="flex-shrink:0;"><path d="M2 6l3 3 5-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ __('Shëno të gjitha si të lexuara') }}
            </button>
        </form>
        @endif
        <button class="btn" onclick="document.getElementById('modal-group').style.display='flex'">{{ __('+ Grup i ri') }}</button>
    </div>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

<div style="display:grid;grid-template-columns:260px 1fr;gap:12px;align-items:start;height:calc(100vh - 160px);">

    {{-- Left column --}}
    <div class="card" style="height:100%;overflow-y:auto;display:flex;flex-direction:column;border:1.5px solid #1a9e5c;">
        <div style="position:sticky;top:0;background:#fff;z-index:1;border-bottom:1px solid #f0f0f0;">
            <div class="card-head" style="border-bottom:none;">
                <span class="card-title">{{ __('Bisedat') }}</span>
                @if($totalUnread > 0)
                <span style="background:#e24b4a;color:#fff;border-radius:10px;padding:1px 7px;font-size:10px;font-weight:600;">{{ $totalUnread }}</span>
                @endif
            </div>
            <div style="padding:0 10px 8px;">
                <input type="text" id="contact-search" placeholder="{{ __('Kërko...') }}" oninput="filterContacts()"
                       style="width:100%;box-sizing:border-box;padding:6px 10px;font-size:11px;border:1px solid #e5e7eb;border-radius:7px;outline:none;color:#1a1a1a;">
            </div>
        </div>

        {{-- Groups --}}
        @if($groups->isNotEmpty())
        <div style="padding:6px 14px 2px;font-size:10px;font-weight:600;color:#9a9a9a;text-transform:uppercase;letter-spacing:.5px;border-top:1px solid #f5f5f5;">
            {{ __('Grupet') }}
        </div>
        @foreach($groups as $grp)
        <a href="{{ route('admin.communication.messages', ['group' => $grp->id]) }}"
           class="contact-item" data-name="{{ strtolower($grp->name) }}"
           style="display:flex;align-items:center;gap:9px;padding:8px 14px;text-decoration:none;
                  background:{{ isset($activeGroup) && $activeGroup->id === $grp->id ? '#f0faf5' : 'transparent' }};
                  border-left:3px solid {{ isset($activeGroup) && $activeGroup->id === $grp->id ? '#1a9e5c' : 'transparent' }};"
           onmouseover="this.style.background='#f8f8f8'"
           onmouseout="this.style.background='{{ isset($activeGroup) && $activeGroup->id === $grp->id ? '#f0faf5' : 'transparent' }}'">
            <div style="width:34px;height:34px;border-radius:50%;background:#1a9e5c22;border:1px solid #1a9e5c44;display:flex;align-items:center;justify-content:center;color:#1a9e5c;font-size:13px;flex-shrink:0;">
                &#128101;
            </div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:12px;font-weight:{{ $grp->unread_count > 0 ? '700' : '500' }};color:#1a1a1a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ $grp->name }}
                </div>
                <div style="font-size:10px;color:#9a9a9a;">{{ $grp->members->count() }} {{ __('anëtarë') }}</div>
            </div>
            @if($grp->unread_count > 0)
            <span style="background:#e24b4a;color:#fff;border-radius:10px;padding:1px 6px;font-size:10px;font-weight:600;flex-shrink:0;">{{ $grp->unread_count }}</span>
            @endif
        </a>
        @endforeach
        @endif

        {{-- Individual contacts --}}
        @foreach($groupOrder as $role)
        @if($contactGroups->has($role))
        @php $info = $roleLabels[$role] ?? ['label'=>$role,'color'=>'#6b6b6b']; @endphp
        <div class="contact-group" data-role="{{ $role }}"
             style="padding:6px 14px 2px;font-size:10px;font-weight:600;color:#9a9a9a;text-transform:uppercase;letter-spacing:.5px;border-top:1px solid #f5f5f5;">
            {{ $info['label'] }}
        </div>
        @foreach($contactGroups[$role] as $contact)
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

    {{-- Right column: conversation --}}
    <div style="height:100%;display:flex;flex-direction:column;gap:10px;">

        @if(isset($activeGroup))
        {{-- Group header --}}
        <div class="card" style="padding:12px 16px;display:flex;align-items:center;justify-content:space-between;flex-shrink:0;border:1.5px solid #1a9e5c;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:38px;height:38px;border-radius:50%;background:#1a9e5c22;border:1px solid #1a9e5c44;display:flex;align-items:center;justify-content:center;color:#1a9e5c;font-size:15px;">
                    &#128101;
                </div>
                <div>
                    <div style="font-size:13px;font-weight:600;color:#1a1a1a;">{{ $activeGroup->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">
                        {{ $activeGroup->members->pluck('name')->join(', ') }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Group thread --}}
        <div class="card" style="flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:8px;border:1.5px solid #1a9e5c;" id="msg-thread">
            @forelse($thread as $msg)
            @php $mine = $msg->sender_id === auth()->id(); @endphp
            <div style="display:flex;justify-content:{{ $mine ? 'flex-end' : 'flex-start' }};gap:7px;align-items:flex-end;">
                @if(!$mine)
                <div style="width:26px;height:26px;border-radius:50%;background:#e0e0e0;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:#6b6b6b;flex-shrink:0;">
                    {{ strtoupper(substr($msg->sender?->name ?? '?', 0, 2)) }}
                </div>
                @endif
                <div style="max-width:65%;">
                    @if(!$mine)
                    <div style="font-size:10px;color:#9a9a9a;margin-bottom:2px;padding-left:2px;">{{ $msg->sender?->name }}</div>
                    @endif
                    <div style="padding:9px 13px;border-radius:{{ $mine ? '14px 14px 4px 14px' : '14px 14px 14px 4px' }};font-size:12px;line-height:1.5;
                                background:{{ $mine ? '#1a9e5c' : '#f0f0f0' }};
                                color:{{ $mine ? '#fff' : '#1a1a1a' }};">
                        {{ $msg->body }}
                        <div style="font-size:10px;margin-top:3px;opacity:0.65;text-align:right;">{{ $msg->created_at->format('d/m H:i') }}</div>
                    </div>
                </div>
            </div>
            @empty
            <div style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px;color:#9a9a9a;">
                <div style="font-size:28px;">💬</div>
                <div style="font-size:12px;">{{ __('Filloni bisedën në grup') }}</div>
            </div>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.communication.group.send', $activeGroup) }}"
              class="card" style="padding:10px 14px;display:flex;gap:8px;align-items:center;flex-shrink:0;border:1.5px solid #1a9e5c;">
            @csrf
            <input type="text" name="body" required placeholder="{{ __('Shkruaj mesazhin...') }}" class="input" style="flex:1;">
            <button type="submit" class="btn" style="flex-shrink:0;">{{ __('Dërgo') }}</button>
        </form>

        @elseif(isset($activeUser))
        @php $uInfo = $roleLabels[$activeUser->role] ?? ['label'=>$activeUser->role,'color'=>'#6b6b6b']; @endphp

        <div class="card" style="padding:12px 16px;display:flex;align-items:center;gap:10px;flex-shrink:0;border:1.5px solid #1a9e5c;">
            <div style="width:38px;height:38px;border-radius:50%;background:{{ $uInfo['color'] }}22;border:1px solid {{ $uInfo['color'] }}44;display:flex;align-items:center;justify-content:center;color:{{ $uInfo['color'] }};font-size:12px;font-weight:700;">
                {{ strtoupper(substr($activeUser->name, 0, 2)) }}
            </div>
            <div>
                <div style="font-size:13px;font-weight:600;color:#1a1a1a;">{{ $activeUser->name }}</div>
                <div style="font-size:10px;color:#9a9a9a;">{{ $uInfo['label'] }}</div>
            </div>
        </div>

        <div class="card" style="flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:8px;border:1.5px solid #1a9e5c;" id="msg-thread">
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
                <div style="font-size:12px;">{{ __('Filloni bisedën me') }} {{ $activeUser->name }}</div>
            </div>
            @endforelse
        </div>

        <form method="POST" action="{{ route('admin.communication.message') }}"
              class="card" style="padding:10px 14px;display:flex;gap:8px;align-items:center;flex-shrink:0;border:1.5px solid #1a9e5c;">
            @csrf
            <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
            <input type="hidden" name="redirect_to" value="{{ route('admin.communication.messages', ['with' => $activeUser->id]) }}">
            <input type="text" name="body" required placeholder="{{ __('Shkruaj mesazhin për') }} {{ $activeUser->name }}..." class="input" style="flex:1;">
            <button type="submit" class="btn" style="flex-shrink:0;">{{ __('Dërgo') }}</button>
        </form>

        @else
        <div class="card" style="flex:1;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:10px;border:1.5px solid #1a9e5c;">
            <div style="font-size:40px;">💬</div>
            <div style="font-size:14px;font-weight:500;color:#1a1a1a;">{{ __('Zgjedh një bisedë') }}</div>
            <div style="font-size:12px;color:#9a9a9a;">{{ __('Kliko mbi një kontakt ose grup në të majtë') }}</div>
        </div>
        @endif

    </div>
</div>

{{-- Modal: New group --}}
<div id="modal-group" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;padding:20px;width:440px;max-height:90vh;overflow-y:auto;">
        <div style="font-size:14px;font-weight:600;color:#1a1a1a;margin-bottom:4px;">{{ __('Grup i ri') }}</div>
        <div style="font-size:11px;color:#9a9a9a;margin-bottom:14px;">{{ __('Zgjidh anëtarët dhe vendos emrin e grupit') }}</div>
        <form method="POST" action="{{ route('admin.communication.group.create') }}">
        @csrf
        <div style="margin-bottom:12px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">{{ __('Emri i grupit *') }}</label>
            <input type="text" name="name" class="input" style="width:100%;" placeholder="{{ __('p.sh. Stafi teknik') }}" required maxlength="100">
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:6px;">{{ __('Anëtarët *') }}</label>
            <div style="display:flex;flex-direction:column;gap:4px;max-height:220px;overflow-y:auto;border:1px solid #e5e7eb;border-radius:8px;padding:8px;">
                @foreach($contacts as $u)
                @php $uInfo = $roleLabels[$u->role] ?? ['label'=>$u->role,'color'=>'#6b6b6b']; @endphp
                <label style="display:flex;align-items:center;gap:8px;padding:5px 6px;border-radius:6px;cursor:pointer;"
                       onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='none'">
                    <input type="checkbox" name="member_ids[]" value="{{ $u->id }}" style="accent-color:#1a9e5c;">
                    <div style="width:26px;height:26px;border-radius:50%;background:{{ $uInfo['color'] }}22;display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:700;color:{{ $uInfo['color'] }};flex-shrink:0;">
                        {{ strtoupper(substr($u->name, 0, 2)) }}
                    </div>
                    <div>
                        <div style="font-size:12px;color:#1a1a1a;">{{ $u->name }}</div>
                        <div style="font-size:10px;color:#9a9a9a;">{{ $uInfo['label'] }}</div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-group').style.display='none'">{{ __('Anulo') }}</button>
            <button type="submit" class="btn">{{ __('Krijo grupin') }}</button>
        </div>
        </form>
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
        if (!role) return;
        var hasVisible = Array.from(document.querySelectorAll('.contact-item[data-role="' + role + '"]'))
            .some(el => el.style.display !== 'none');
        header.style.display = hasVisible ? 'block' : 'none';
    });
}

document.getElementById('modal-group').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
</script>

@endsection
