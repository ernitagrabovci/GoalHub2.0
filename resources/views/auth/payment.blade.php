<x-guest-layout>
    <div style="text-align:center;">
        <div style="font-size:28px;font-weight:700;color:#1a9e5c;margin-bottom:4px;">GoalHub</div>
        <div style="font-size:13px;color:#6b6b6b;margin-bottom:20px;">Platforma për menaxhimin e klubeve sportive</div>
    </div>

    <div style="text-align:center;margin-bottom:20px;">
        <div style="font-size:18px;font-weight:600;color:#1a1a1a;">{{ __('Përfundo regjistrimin') }}</div>
        <div style="font-size:12px;color:#9a9a9a;margin-top:4px;">{{ __('Zgjidh paketën dhe aktivizo llogarinë tënde') }}</div>
    </div>

    @if(session('error'))
    <div style="background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;padding:10px 14px;font-size:12px;color:#a32d2d;margin-bottom:14px;">
        {{ session('error') }}
    </div>
    @endif

    <div style="background:#f5f5f4;border-radius:12px;padding:20px;text-align:center;margin-bottom:16px;">
        <div style="font-size:11px;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;font-weight:500;">{{ __('Paketa Administrator') }}</div>
        <div style="font-size:36px;font-weight:700;color:#1a1a1a;margin:8px 0;">
            &euro;49
            <span style="font-size:14px;font-weight:400;color:#9a9a9a;">{{ __('/muaj') }}</span>
        </div>
        <div style="font-size:12px;color:#6b6b6b;max-width:240px;margin:0 auto;">
            {{ __('Menaxho klubin, ekipet, lojtarët, financat dhe më shumë') }}
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:20px;">
        <div style="display:flex;align-items:center;gap:10px;font-size:12px;color:#1a1a1a;">
            <svg viewBox="0 0 16 16" fill="#1a9e5c" style="width:16px;height:16px;flex-shrink:0;"><path d="M8 1a7 7 0 100 14A7 7 0 008 1zm3.4 5.4l-4 4a.5.5 0 01-.7 0l-2-2a.5.5 0 11.7-.7L7 9.3l3.7-3.7a.5.5 0 01.7.7z"/></svg>
            {{ __('Qasje e plotë në të gjitha modulet') }}
        </div>
        <div style="display:flex;align-items:center;gap:10px;font-size:12px;color:#1a1a1a;">
            <svg viewBox="0 0 16 16" fill="#1a9e5c" style="width:16px;height:16px;flex-shrink:0;"><path d="M8 1a7 7 0 100 14A7 7 0 008 1zm3.4 5.4l-4 4a.5.5 0 01-.7 0l-2-2a.5.5 0 11.7-.7L7 9.3l3.7-3.7a.5.5 0 01.7.7z"/></svg>
            {{ __('Krijimi i llogarive për trajnerë, lojtarë dhe prindër') }}
        </div>
        <div style="display:flex;align-items:center;gap:10px;font-size:12px;color:#1a1a1a;">
            <svg viewBox="0 0 16 16" fill="#1a9e5c" style="width:16px;height:16px;flex-shrink:0;"><path d="M8 1a7 7 0 100 14A7 7 0 008 1zm3.4 5.4l-4 4a.5.5 0 01-.7 0l-2-2a.5.5 0 11.7-.7L7 9.3l3.7-3.7a.5.5 0 01.7.7z"/></svg>
            {{ __('Raporte dhe statistika të avancuara') }}
        </div>
        <div style="display:flex;align-items:center;gap:10px;font-size:12px;color:#1a1a1a;">
            <svg viewBox="0 0 16 16" fill="#1a9e5c" style="width:16px;height:16px;flex-shrink:0;"><path d="M8 1a7 7 0 100 14A7 7 0 008 1zm3.4 5.4l-4 4a.5.5 0 01-.7 0l-2-2a.5.5 0 11.7-.7L7 9.3l3.7-3.7a.5.5 0 01.7.7z"/></svg>
            {{ __('Tavola taktike dhe mjete stërvitore') }}
        </div>
    </div>

    <form method="POST" action="{{ route('payment.confirm') }}">
        @csrf
        <div style="background:#f0f7ff;border:1px solid #c8daf5;border-radius:8px;padding:12px 14px;margin-bottom:16px;">
            <div style="font-size:11px;font-weight:500;color:#185fa5;margin-bottom:6px;">{{ __('Të dhënat e pagesës') }}</div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                <div>
                    <label style="display:block;font-size:10px;color:#6b6b6b;margin-bottom:2px;">{{ __('Emri në kartelë') }}</label>
                    <input type="text" value="{{ $user->name }}" class="input" style="width:100%;font-size:11px;padding:6px 8px;" readonly>
                </div>
                <div>
                    <label style="display:block;font-size:10px;color:#6b6b6b;margin-bottom:2px;">{{ __('Numri i kartelës') }}</label>
                    <input type="text" value="**** **** **** 4242" class="input" style="width:100%;font-size:11px;padding:6px 8px;" readonly>
                </div>
            </div>
            <div style="font-size:10px;color:#9a9a9a;margin-top:6px;text-align:center;">
                {{ __('Kjo është një pagesë simuluese — asnjë shumë reale nuk do të debitohet.') }}
            </div>
        </div>

        <button type="submit" style="width:100%;background:#1a9e5c;color:white;border:none;border-radius:8px;padding:12px;font-size:14px;font-weight:600;cursor:pointer;">
            {{ __('Kompleto pagesën') }} &euro;49
        </button>
    </form>

    <div style="text-align:center;margin-top:16px;">
        <a href="{{ route('admin.dashboard') }}" style="font-size:12px;color:#9a9a9a;text-decoration:underline;">{{ __('Vazhdo pa pagesë (falas)') }}</a>
    </div>
</x-guest-layout>
