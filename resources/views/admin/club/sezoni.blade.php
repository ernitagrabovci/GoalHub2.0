@extends('layouts.admin')
@section('title', 'Sezoni')
@section('module-label', 'Klubi')

@section('sidebar-nav')
@include('admin.club._sidebar')
@endsection

@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;flex-wrap:wrap;gap:10px;">
    <div>
        <div style="font-size:17px;font-weight:600;color:#1a1a1a;">Sezoni</div>
        <div style="font-size:11px;color:#9a9a9a;margin-top:2px;">Menaxhimi i sezoneve sportive</div>
    </div>
    <button onclick="document.getElementById('modal-sezon').classList.add('open')" class="btn">+ Hap sezon të ri</button>
</div>

{{-- Sezoni aktiv --}}
@if($season)


@php
    $clubId = $club?->id;
    $competitions = $season->competitions ?? [];
    $selectedComp = request('comp', $competitions[0] ?? null);
@endphp

@if(!empty($competitions))

    {{-- Dropdown zgjedhës --}}
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
        <label style="font-size:12px;font-weight:600;color:#6b6b6b;white-space:nowrap;">Kompeticion:</label>
        <form method="GET" action="{{ route('admin.club.sezoni') }}" style="display:flex;align-items:center;gap:8px;flex:1;">
            <select name="comp" class="select" onchange="this.form.submit()" style="min-width:220px;">
                @foreach($competitions as $c)
                <option value="{{ $c }}" {{ $selectedComp === $c ? 'selected' : '' }}>{{ $c }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @php
        $comp = $selectedComp;
        $baseQ = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $clubId))
                    ->where('competition', $comp);
        $total   = (clone $baseQ)->count();
        $played  = (clone $baseQ)->where('status','played');
        $wins    = (clone $played)->whereRaw('goals_for > goals_against')->count();
        $draws   = (clone $played)->whereRaw('goals_for = goals_against')->count();
        $losses  = (clone $played)->whereRaw('goals_for < goals_against')->count();
        $goalsF  = (clone $played)->sum('goals_for');
        $goalsA  = (clone $played)->sum('goals_against');
        $played_count = (clone $played)->count();

        // Historia: sezoni e kaluara ku ky kompeticion u luajt
        $history = \App\Models\Season::where('id', '!=', $season->id)
            ->where('is_active', false)
            ->get()
            ->filter(fn($s) => in_array($comp, $s->competitions ?? []));
    @endphp

    <div class="card" style="margin-bottom:14px;">
        {{-- Header kompeticionit --}}
        <div class="card-head">
            <div style="display:flex;align-items:center;gap:8px;">
                <span style="width:8px;height:8px;border-radius:50%;background:#1a9e5c;flex-shrink:0;display:inline-block;"></span>
                <span class="card-title" style="font-size:13px;">{{ $comp }}</span>
            </div>
            <span style="font-size:11px;color:#9a9a9a;">{{ $total }} ndeshje gjithsej</span>
        </div>

        <div style="padding:14px;display:flex;flex-direction:column;gap:16px;">

            {{-- INFORMACIONI --}}
            <div>
                <div style="font-size:10.5px;font-weight:700;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">Informacioni</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;border:1px solid #f0f0f0;border-radius:8px;overflow:hidden;">
                    @php
                        $infoRows = [
                            ['Sezoni',      $season->name],
                            ['Kompeticion', $comp],
                            ['Filloi',      $season->start_date->format('d M Y')],
                            ['Mbaron',      $season->end_date->format('d M Y')],
                            ['Ndeshje luajtur', $played_count . ' / ' . $total],
                            ['Golat',       $goalsF . ' shënuar · ' . $goalsA . ' pësuar'],
                        ];
                    @endphp
                    @foreach($infoRows as [$lbl, $val])
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:7px 12px;border-bottom:1px solid #f5f5f5;{{ $loop->index % 2 === 1 ? 'border-left:1px solid #f5f5f5;' : '' }}">
                        <span style="font-size:11px;color:#9a9a9a;">{{ $lbl }}</span>
                        <span style="font-size:11px;font-weight:500;color:#1a1a1a;">{{ $val }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- STATISTIKAT --}}
            <div>
                <div style="font-size:10.5px;font-weight:700;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">Statistikat e sezonit</div>
                <div style="display:grid;grid-template-columns:repeat(5,1fr);gap:6px;">
                    <div style="background:#f5f5f5;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#1a1a1a;">{{ $total }}</div>
                        <div style="font-size:9px;color:#9a9a9a;margin-top:2px;">Ndeshje</div>
                    </div>
                    <div style="background:#e8f7f0;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#1a9e5c;">{{ $wins }}</div>
                        <div style="font-size:9px;color:#1a9e5c;margin-top:2px;">Fitore</div>
                    </div>
                    <div style="background:#fff8e6;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#f5a623;">{{ $draws }}</div>
                        <div style="font-size:9px;color:#f5a623;margin-top:2px;">Barazime</div>
                    </div>
                    <div style="background:#fce8e8;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#e24b4a;">{{ $losses }}</div>
                        <div style="font-size:9px;color:#e24b4a;margin-top:2px;">Humbje</div>
                    </div>
                    <div style="background:#f5f5f5;border-radius:8px;padding:10px 6px;text-align:center;">
                        <div style="font-size:20px;font-weight:700;color:#185fa5;">{{ $goalsF }}</div>
                        <div style="font-size:9px;color:#9a9a9a;margin-top:2px;">Gola</div>
                    </div>
                </div>
                @if($played_count > 0)
                @php
                    $pct = round(($wins / $played_count) * 100);
                @endphp
                <div style="margin-top:8px;">
                    <div style="display:flex;justify-content:space-between;font-size:10px;color:#9a9a9a;margin-bottom:3px;">
                        <span>Shkalla e fitores</span>
                        <span style="font-weight:600;color:#1a9e5c;">{{ $pct }}%</span>
                    </div>
                    <div style="height:5px;background:#f0f0f0;border-radius:10px;overflow:hidden;">
                        <div style="height:5px;background:#1a9e5c;border-radius:10px;width:{{ $pct }}%;transition:width .4s;"></div>
                    </div>
                </div>
                @endif
            </div>

            {{-- HISTORIA --}}
            <div>
                <div style="font-size:10.5px;font-weight:700;color:#9a9a9a;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px;">
                    Historia — {{ $comp }}
                </div>
                @if($history->isEmpty())
                <div style="font-size:11px;color:#9a9a9a;font-style:italic;padding:8px 0;">
                    Ky kompeticion nuk është luajtur në sezoni e mëparshme.
                </div>
                @else
                <div style="display:flex;flex-direction:column;gap:6px;">
                    @foreach($history as $hs)
                    @php
                        $hQ = \App\Models\GameMatch::whereHas('team', fn($q) => $q->where('club_id', $clubId))
                                ->where('competition', $comp)
                                ->where('status','played');
                        $hW = (clone $hQ)->whereRaw('goals_for > goals_against')->count();
                        $hD = (clone $hQ)->whereRaw('goals_for = goals_against')->count();
                        $hL = (clone $hQ)->whereRaw('goals_for < goals_against')->count();
                        $hG = (clone $hQ)->sum('goals_for');
                        $hN = $hW + $hD + $hL;
                    @endphp
                    <div style="background:#f8f8f8;border-radius:8px;padding:10px 12px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
                        <div>
                            <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $hs->name }}</div>
                            <div style="font-size:10px;color:#9a9a9a;margin-top:1px;">{{ $hs->start_date->format('d M Y') }} — {{ $hs->end_date->format('d M Y') }}</div>
                        </div>
                        <div style="display:flex;gap:10px;font-size:11px;">
                            <span style="color:#1a1a1a;font-weight:600;">{{ $hN }} nd.</span>
                            <span style="color:#1a9e5c;">{{ $hW }}F</span>
                            <span style="color:#f5a623;">{{ $hD }}B</span>
                            <span style="color:#e24b4a;">{{ $hL }}H</span>
                            <span style="color:#185fa5;">{{ $hG }} gola</span>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

        </div>
    </div>

@else
<div style="background:#f8f8f8;border:1px solid #f0f0f0;border-radius:10px;padding:14px;font-size:12px;color:#9a9a9a;margin-bottom:14px;">
    Sezoni aktiv nuk ka kompeticioneve të regjistruara.
</div>
@endif

@else
<div style="background:#fff8e6;border:1px solid #f5a62344;border-radius:10px;padding:12px 16px;font-size:12px;color:#633806;margin-bottom:14px;">
    Nuk ka sezon aktiv. Krijo një sezon të ri duke klikuar butonin lartë.
</div>
@endif

{{-- Historia e sezoneve --}}
<div class="card">
    <div class="card-head"><span class="card-title">Historia e sezoneve</span></div>
    <div style="padding:14px;display:flex;flex-direction:column;gap:8px;">
        @forelse($club->seasons->where('is_active', false) as $s)
        <div style="background:#f8f8f8;border-radius:8px;border:1px solid #f0f0f0;overflow:hidden;">
            <div style="padding:10px 12px;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <div style="font-size:12px;font-weight:500;color:#1a1a1a;">{{ $s->name }}</div>
                    <div style="font-size:10px;color:#9a9a9a;margin-top:2px;">{{ $s->start_date->format('d M Y') }} — {{ $s->end_date->format('d M Y') }}</div>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <span class="pill pill-gr">I mbyllur</span>
                    <form method="POST" action="{{ route('admin.club.seasons.activate', $s) }}" style="display:inline;">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-o" style="font-size:10px;padding:3px 9px;color:#1a9e5c;border-color:#1a9e5c44;">Aktivizo</button>
                    </form>
                    <form method="POST" action="{{ route('admin.club.seasons.destroy', $s) }}" style="display:inline;"
                          onsubmit="return confirm('Fshi sezonin {{ addslashes($s->name) }}?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-o" style="font-size:10px;padding:3px 9px;color:#e24b4a;border-color:#e24b4a44;">Fshi</button>
                    </form>
                </div>
            </div>
            @if($s->competitions)
            <div style="padding:6px 12px 10px;display:flex;gap:4px;flex-wrap:wrap;">
                @foreach($s->competitions as $comp)
                <span style="font-size:10px;font-weight:500;background:#e6f1fb;color:#185fa5;border-radius:10px;padding:2px 8px;">{{ $comp }}</span>
                @endforeach
            </div>
            @endif
        </div>
        @empty
        <div style="text-align:center;padding:24px;font-size:12px;color:#9a9a9a;">Nuk ka sezone të mëparshme.</div>
        @endforelse
    </div>
</div>

{{-- MODAL: Sezon i ri --}}
<div id="modal-sezon" class="modal-bg" onclick="if(event.target===this)this.classList.remove('open')">
    <div class="modal">
        <button class="modal-close" onclick="document.getElementById('modal-sezon').classList.remove('open')">✕</button>
        <h3>Hap sezon të ri</h3>
        <div style="background:#fff8e6;border:1px solid #f5a62344;border-radius:6px;padding:8px 10px;font-size:11px;color:#633806;margin-bottom:14px;">
            Sezoni aktual do të mbetet aktiv derisa ta mbyllni manualisht.
        </div>
        <form method="POST" action="{{ route('admin.club.seasons.store') }}">
            @csrf
            <div style="margin-bottom:10px;">
                <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Emri i sezonit *</label>
                <input type="text" name="name" placeholder="p.sh. Sezoni 2025/26" required class="input" style="width:100%;box-sizing:border-box;">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:10px;">
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Data e fillimit</label>
                    <input type="date" name="start_date" required class="input" style="width:100%;box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block;font-size:11px;font-weight:600;color:#6b6b6b;margin-bottom:4px;">Data e mbarimit</label>
                    <input type="date" name="end_date" required class="input" style="width:100%;box-sizing:border-box;">
                </div>
            </div>
            <div style="margin-bottom:16px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                    <label style="font-size:11px;font-weight:600;color:#6b6b6b;">Kompeticionet</label>
                    <button type="button" onclick="addCompetition()"
                            style="font-size:10px;font-weight:600;color:#1a9e5c;background:#e8f7f0;border:1px solid #a8dfc4;border-radius:6px;padding:3px 9px;cursor:pointer;">
                        + Shto të ri
                    </button>
                </div>
                <div id="competitions-list" style="display:flex;flex-direction:column;gap:6px;">
                    {{-- rreshtat dinamike shtohen këtu --}}
                </div>
                <div id="competitions-empty" style="font-size:11px;color:#9a9a9a;font-style:italic;padding:6px 0;">
                    Asnjë kompeticion i shtuar. Kliko "Shto të ri".
                </div>
            </div>
            <div style="display:flex;gap:8px;justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modal-sezon').classList.remove('open')" class="btn-o">Anulo</button>
                <button type="submit" class="btn">Krijo sezonin</button>
            </div>
        </form>
    </div>
</div>

<script>
function addCompetition(value) {
    var list = document.getElementById('competitions-list');
    var empty = document.getElementById('competitions-empty');

    var row = document.createElement('div');
    row.style.cssText = 'display:flex;align-items:center;gap:6px;';
    row.innerHTML =
        '<input type="text" name="competitions[]" value="' + (value || '') + '" placeholder="p.sh. Superliga, Kupa e Kosovës…"' +
        ' style="flex:1;padding:6px 10px;border:1px solid #e0e0e0;border-radius:6px;font-size:12px;color:#1a1a1a;background:#f9f9f9;">' +
        '<button type="button" onclick="removeCompetition(this)"' +
        ' style="width:26px;height:26px;flex-shrink:0;border-radius:6px;border:1px solid #e24b4a44;background:#fff5f5;color:#e24b4a;font-size:14px;cursor:pointer;line-height:1;">✕</button>';

    list.appendChild(row);
    empty.style.display = 'none';
}

function removeCompetition(btn) {
    var list = document.getElementById('competitions-list');
    btn.parentElement.remove();
    if (list.children.length === 0) {
        document.getElementById('competitions-empty').style.display = 'block';
    }
}
</script>

@endsection
