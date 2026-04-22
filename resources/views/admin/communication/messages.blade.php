@extends('layouts.admin')
@section('title', 'Mesazhet direkte')
@section('module-label', 'Komunikimet')

@section('sidebar-nav')
@include('admin.communication._sidebar')
@endsection

@section('content')

<a href="javascript:history.back()" class="btn-back">← Kthehu</a>
<div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Mesazhet direkte</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Biseda private mes përdoruesve</div>
    </div>
    <button class="btn" onclick="document.getElementById('modal-msg-new').style.display='flex'">+ Mesazh i ri</button>
</div>

@if(session('success'))
<div style="background:#e8f7f0;border:1px solid #a8dfc4;border-radius:8px;padding:10px 14px;font-size:12px;color:#0d5c36;margin-bottom:14px;">
    {{ session('success') }}
</div>
@endif

@php
    $roleLabels = ['administrator'=>'Admin','trainer'=>'Trajner','player'=>'Lojtar','parent'=>'Prind','financier'=>'Financier'];
    $roleColors = ['administrator'=>'#1a9e5c','trainer'=>'#1a9e5c','player'=>'#f5a623','parent'=>'#534ab7','financier'=>'#185fa5'];
@endphp

<div style="display:grid;grid-template-columns:260px 1fr;gap:12px;align-items:start;">

    {{-- Conversation list --}}
    <div class="card">
        <div class="card-head"><span class="card-title">Bisedat</span></div>
        <div style="padding:8px;">
            @forelse($conversations as $conv)
            @php
                $isActive = $activeUser && $activeUser->id === $conv->id;
                $col      = $roleColors[$conv->role] ?? '#6b6b6b';
            @endphp
            <a href="{{ route('admin.communication.messages', ['with' => $conv->id]) }}"
               style="display:flex;align-items:center;gap:10px;padding:8px;border-radius:8px;text-decoration:none;border:0.5px solid {{ $isActive ? '#1a9e5c44' : 'transparent' }};background:{{ $isActive ? '#1a9e5c08' : 'transparent' }};"
               class="conv-item">
                <div style="width:32px;height:32px;border-radius:50%;background:{{ $col }}22;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:500;color:{{ $col }};flex-shrink:0;">
                    {{ strtoupper(substr($conv->name,0,2)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;font-weight:{{ $conv->unread_count > 0 ? '600' : '400' }};color:#1a1a1a;">{{ $conv->name }}</span>
                        @if($conv->unread_count > 0)
                        <span style="background:#e24b4a;color:#fff;font-size:9px;border-radius:20px;padding:1px 5px;">{{ $conv->unread_count }}</span>
                        @endif
                    </div>
                    <div style="font-size:10px;color:#9a9a9a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        {{ Str::limit($conv->last_message?->body ?? '', 34) }}
                    </div>
                </div>
            </a>
            @empty
            <div style="padding:20px;text-align:center;font-size:12px;color:#9a9a9a;">Nuk ka biseda.</div>
            @endforelse
        </div>
    </div>

    {{-- Chat area --}}
    <div class="card">
        @if($activeUser)
        @php $col = $roleColors[$activeUser->role] ?? '#6b6b6b'; @endphp
        <div class="card-head">
            <div style="display:flex;align-items:center;gap:8px;">
                <div style="width:28px;height:28px;border-radius:50%;background:{{ $col }}22;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:500;color:{{ $col }};">
                    {{ strtoupper(substr($activeUser->name,0,2)) }}
                </div>
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $activeUser->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;">{{ $roleLabels[$activeUser->role] ?? $activeUser->role }}</div>
                </div>
            </div>
        </div>
        <div style="padding:14px;min-height:300px;max-height:480px;overflow-y:auto;display:flex;flex-direction:column;gap:6px;" id="chat-area">
            @forelse($thread as $msg)
            @php $isMe = $msg->sender_id === auth()->id(); @endphp
            <div style="display:flex;{{ $isMe ? 'justify-content:flex-end;' : '' }}">
                <div style="max-width:75%;padding:9px 12px;border-radius:10px;font-size:12px;line-height:1.5;
                    background:{{ $isMe ? '#1a9e5c18' : '#f5f5f5' }};
                    color:{{ $isMe ? '#0d5c36' : '#1a1a1a' }};">
                    @if(!$isMe)<div style="font-size:10px;font-weight:500;color:#6b6b6b;margin-bottom:2px;">{{ $msg->sender->name }}</div>@endif
                    {{ $msg->body }}
                    <div style="font-size:9.5px;color:#9a9a9a;margin-top:3px;text-align:right;">{{ $msg->created_at->format('H:i') }}</div>
                </div>
            </div>
            @empty
            <div style="flex:1;display:flex;align-items:center;justify-content:center;padding:40px;font-size:12px;color:#9a9a9a;">
                Filloni bisedën duke dërguar mesazhin e parë.
            </div>
            @endforelse
        </div>
        <div style="padding:10px 14px;border-top:1px solid #f5f5f5;">
            <form method="POST" action="{{ route('admin.communication.message') }}" style="display:flex;gap:8px;">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
                <input type="hidden" name="redirect_to" value="{{ route('admin.communication.messages', ['with' => $activeUser->id]) }}">
                <input type="text" name="body" class="input" style="flex:1;" placeholder="Shkruaj mesazh..." required>
                <button type="submit" class="btn" style="padding:6px 14px;">Dërgo</button>
            </form>
        </div>
        @else
        <div style="display:flex;align-items:center;justify-content:center;min-height:360px;flex-direction:column;gap:10px;">
            <div style="width:48px;height:48px;border-radius:50%;background:#f0f0f0;display:flex;align-items:center;justify-content:center;">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"><path d="M3 3h16a1 1 0 011 1v9a1 1 0 01-1 1H8l-5 4V4a1 1 0 011-1z" stroke="#9a9a9a" stroke-width="1.5"/></svg>
            </div>
            <div style="font-size:13px;color:#6b6b6b;">Zgjidh një bisedë nga lista</div>
            <button class="btn-o" onclick="document.getElementById('modal-msg-new').style.display='flex'">+ Mesazh i ri</button>
        </div>
        @endif
    </div>

</div>

{{-- Modal: Mesazh i ri --}}
<div id="modal-msg-new" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.4);align-items:center;justify-content:center;z-index:999;">
    <div style="background:#fff;border-radius:12px;border:0.5px solid #e0e0e0;padding:20px;width:420px;">
        <div style="font-size:14px;font-weight:500;color:#1a1a1a;margin-bottom:14px;">Mesazh i ri</div>
        <form method="POST" action="{{ route('admin.communication.message') }}">
        @csrf
        <div style="margin-bottom:10px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Dërgo tek *</label>
            <select name="receiver_id" class="select" style="width:100%;" required>
                <option value="">— Zgjidh përdoruesin —</option>
                @foreach($users as $u)
                <option value="{{ $u->id }}">{{ $u->name }} ({{ $roleLabels[$u->role] ?? $u->role }})</option>
                @endforeach
            </select>
        </div>
        <div style="margin-bottom:14px;">
            <label style="display:block;font-size:11px;font-weight:500;color:#6b6b6b;margin-bottom:4px;">Mesazhi *</label>
            <textarea name="body" class="input" rows="4" style="width:100%;resize:vertical;" placeholder="Shkruaj mesazhin..." required></textarea>
        </div>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
            <button type="button" class="btn-o" onclick="document.getElementById('modal-msg-new').style.display='none'">Anulo</button>
            <button type="submit" class="btn">Fillo bisedën</button>
        </div>
        </form>
    </div>
</div>

<script>
document.getElementById('modal-msg-new').addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
});
// Scroll chat to bottom
var ca = document.getElementById('chat-area');
if (ca) ca.scrollTop = ca.scrollHeight;
</script>

@endsection
