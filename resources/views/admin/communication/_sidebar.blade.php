<div class="shead">Nënmodulet</div>
<a href="{{ route('admin.communication.index') }}" class="sitem {{ request()->routeIs('admin.communication.index') ? 'act' : '' }}">
    Njoftimet
    @php $unread = \App\Models\Notification::where('is_read', false)->count(); @endphp
    @if($unread > 0)<span class="sbadge">{{ $unread }}</span>@endif
</a>
<a href="{{ route('admin.communication.messages') }}" class="sitem {{ request()->routeIs('admin.communication.messages') ? 'act' : '' }}">
    Mesazhet direkte
    @php $unreadMsgs = \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->whereNull('team_id')->count(); @endphp
    @if($unreadMsgs > 0)<span class="sbadge" style="background:#185fa5;">{{ $unreadMsgs }}</span>@endif
</a>
<a href="{{ route('admin.communication.channels') }}" class="sitem {{ request()->routeIs('admin.communication.channels') ? 'act' : '' }}">Kanalet e ekipit</a>
<a href="{{ route('admin.communication.emails') }}"   class="sitem {{ request()->routeIs('admin.communication.emails') ? 'act' : '' }}">Emailet automatike</a>
