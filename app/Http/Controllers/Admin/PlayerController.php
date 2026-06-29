<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePlayerRequest;
use App\Http\Requests\Admin\UpdatePlayerRequest;
use App\Models\Injury;
use App\Models\MatchPlayerStat;
use App\Models\MembershipFee;
use App\Models\Notification;
use App\Models\Player;
use App\Models\PlayerRating;
use App\Models\Position;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $accountStatus = $request->account_status ?? 'active';

        $query = Player::with(['user', 'team'])
            ->when($accountStatus === 'inactive', fn($q) => $q->whereHas('user', fn($u) => $u->where('is_active', false)))
            ->when($accountStatus !== 'inactive', fn($q) => $q->whereHas('user', fn($u) => $u->where('is_active', true)))
            ->when($request->team_id,       fn($q) => $q->where('team_id', $request->team_id))
            ->when($request->position,      fn($q) => $q->where('position', $request->position))
            ->when($request->health_status, fn($q) => $q->where('health_status', $request->health_status))
            ->when($request->search,        fn($q) => $q->whereHas('user',
                fn($u) => $u->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
            ));

        $players   = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $teams     = Team::orderBy('name')->get();
        $positions = Player::distinct()->orderBy('position')->pluck('position')->filter()->values();
        $stats     = $this->buildStats();

        return view('admin.players.index', compact('players', 'teams', 'positions', 'stats'));
    }

    public function create()
    {
        $teams     = Team::orderBy('name')->get();
        $positions = Position::where('is_active', true)->orderBy('id')->get();
        $stats     = $this->buildStats();
        return view('admin.players.create', compact('teams', 'positions', 'stats'));
    }

    public function store(StorePlayerRequest $request)
    {
        $player = null;

        DB::transaction(function () use ($request, &$player) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'player',
            ]);

            if ($request->hasFile('avatar')) {
                $user->update(['avatar' => $request->file('avatar')->store('avatars', 'public')]);
            }

            $deadlineDays = (int) ($request->payment_deadline_days ?? 7);

            $player = Player::create([
                'user_id'                => $user->id,
                'team_id'                => $request->team_id,
                'jersey_number'          => $request->jersey_number,
                'position'               => $request->position,
                'date_of_birth'          => $request->date_of_birth,
                'nationality'            => $request->nationality ?? 'Kosovar',
                'contract_start'         => $request->contract_start,
                'contract_end'           => $request->contract_end,
                'ffk_license'            => $request->ffk_license,
                'contract_type'          => $request->contract_type,
                'monthly_amount'         => $request->monthly_amount,
                'payment_deadline_days'  => $deadlineDays,
                'billing_cycle'          => $request->billing_cycle ?? 'anniversary',
            ]);

            // Auto-create first fee based on contract_start (or today)
            if ($request->monthly_amount > 0 && $request->contract_type === 'anetare') {
                $amount       = (float) $request->monthly_amount;
                $billingCycle = $request->billing_cycle ?? 'anniversary';
                $start        = $request->contract_start
                    ? \Carbon\Carbon::parse($request->contract_start)
                    : now()->startOfDay();

                if ($billingCycle === 'calendar_month') {
                    // First period: from start date to end of that calendar month
                    $periodStart = $start->copy();
                    $periodEnd   = $start->copy()->endOfMonth()->startOfDay();
                    // First fee due date = start + deadline_days (personal grace period)
                    $dueDate     = $start->copy()->addDays($deadlineDays);
                } else {
                    // Anniversary: start date → same date next month
                    $periodStart = $start->copy();
                    $periodEnd   = $start->copy()->addMonth();
                    $dueDate     = $start->copy()->addDays($deadlineDays);
                }

                // Proration for partial first period
                $daysInMonth = $periodStart->daysInMonth;
                $daysActive  = $periodStart->copy()->startOfDay()->diffInDays($periodEnd->copy()->addDay());
                $discount    = 0;
                $note        = null;

                if ($daysActive < $daysInMonth - 2) {
                    $prorated = round(($amount / $daysInMonth) * $daysActive, 2);
                    $discount = round($amount - $prorated, 2);
                    $note     = "Fillim {$periodStart->format('d/m/Y')} ({$daysActive}/{$daysInMonth} ditë)";
                }

                MembershipFee::create([
                    'player_id'     => $player->id,
                    'month'         => $periodStart->toDateString(),
                    'period_end'    => $periodEnd->toDateString(),
                    'amount'        => $amount,
                    'discount'      => $discount,
                    'discount_note' => $note,
                    'due_date'      => $dueDate->toDateString(),
                    'status'        => 'unpaid',
                ]);

                // Notify the player about their first fee
                Notification::create([
                    'user_id'    => $user->id,
                    'type'       => 'fee_created',
                    'source'     => 'admin',
                    'title'      => 'Mirë se vini! Kuota juaj e parë është e gatshme.',
                    'body'       => "Periudha: {$periodStart->format('d/m/Y')} — {$periodEnd->format('d/m/Y')}. "
                                 . "Shuma: €" . number_format($amount - $discount, 2) . ". "
                                 . "Afati i pagesës: {$dueDate->format('d/m/Y')}.",
                    'created_at' => now(),
                ]);
            }
        });

        // Njofto Financierin dhe Trajnerin
        $recipients = User::whereIn('role', ['financier', 'trainer'])->get();
        foreach ($recipients as $recipient) {
            Notification::create([
                'user_id' => $recipient->id,
                'type'    => 'player_registered',
                'source'  => 'admin',
                'title'   => "Lojtar i ri u regjistrua: {$request->name}",
                'body'    => $recipient->role === 'financier'
                    ? "Lojtari {$request->name} u shtua. Cakto kuotën mujore te Financat."
                    : "Lojtari {$request->name} u shtua në ekip.",
            ]);
        }

        return redirect()->route('admin.players.index')->with('success', 'Lojtari u shtua me sukses.');
    }

    public function show(Player $player)
    {
        $player->load([
            'user', 'team',
            'injuries'    => fn($q) => $q->latest(),
            'ratings'     => fn($q) => $q->latest(),
            'fees',
            'attendances',
        ]);

        $filterTeamId = request('team_id') ?: $player->team_id;
        $teamPlayers  = $filterTeamId
            ? Player::with('user')->where('team_id', $filterTeamId)->orderBy('jersey_number')->get()
            : collect();

        $totalTrainings = $player->team
            ? \App\Models\Training::where('team_id', $player->team_id)->count()
            : 0;

        $attended      = $player->attendances->where('status', 'present')->count();
        $attendancePct = $totalTrainings > 0 ? round($attended / $totalTrainings * 100) : 0;

        $matchStats = MatchPlayerStat::where('player_id', $player->id)
            ->selectRaw('SUM(goals) as goals, SUM(assists) as assists,
                         SUM(minutes_played) as minutes, SUM(yellow_cards) as yellow,
                         SUM(red_cards) as red, COUNT(*) as matches')
            ->first();

        $playerStats = [
            'prani'        => $attendancePct,
            'matches'      => $matchStats->matches ?? 0,
            'goals'        => $matchStats->goals   ?? 0,
            'assists'      => $matchStats->assists  ?? 0,
            'yellow_cards' => $matchStats->yellow  ?? 0,
            'red_cards'    => $matchStats->red      ?? 0,
            'minutes'      => $matchStats->minutes  ?? 0,
        ];

        $lastRating = $player->ratings->first();

        $feeSummary = [
            'paid'       => $player->fees->where('status', 'paid')->count(),
            'unpaid'     => $player->fees->where('status', 'unpaid')->count(),
            'delayed'    => $player->fees->where('status', 'delayed')->count(),
            'critical'   => $player->fees->where('status', 'critical')->count(),
            'total_paid' => $player->fees->where('status', 'paid')->sum('amount'),
        ];

        return view('admin.players.show', compact(
            'player', 'teamPlayers', 'totalTrainings',
            'playerStats', 'lastRating', 'feeSummary', 'attendancePct'
        ));
    }

    public function edit(Player $player)
    {
        $player->load('user');
        $teams     = Team::orderBy('name')->get();
        $positions = Position::where('is_active', true)->orderBy('id')->get();
        $stats     = $this->buildStats();
        return view('admin.players.edit', compact('player', 'teams', 'positions', 'stats'));
    }

    public function update(UpdatePlayerRequest $request, Player $player)
    {
        DB::transaction(function () use ($request, $player) {
            $userData = ['name' => $request->name, 'email' => $request->email];

            if ($request->hasFile('avatar')) {
                if ($player->user->avatar) {
                    Storage::disk('public')->delete($player->user->avatar);
                }
                $userData['avatar'] = $request->file('avatar')->store('avatars', 'public');
            } elseif ($request->input('remove_avatar') === '1') {
                if ($player->user->avatar) {
                    Storage::disk('public')->delete($player->user->avatar);
                }
                $userData['avatar'] = null;
            }

            $player->user->update($userData);
            $player->update([
                'team_id'               => $request->team_id,
                'jersey_number'         => $request->jersey_number,
                'position'              => $request->position,
                'date_of_birth'         => $request->date_of_birth,
                'nationality'           => $request->nationality,
                'contract_start'        => $request->contract_start,
                'contract_end'          => $request->contract_end,
                'ffk_license'           => $request->ffk_license,
                'health_status'         => $request->health_status ?? $player->health_status,
                'contract_type'         => $request->contract_type,
                'monthly_amount'        => $request->monthly_amount,
                'payment_deadline_days' => $request->payment_deadline_days,
                'billing_cycle'         => $request->billing_cycle,
            ]);
        });

        return redirect()->route('admin.players.show', $player)->with('success', 'Lojtari u përditësua.');
    }

    public function destroy(Player $player)
    {
        $player->user->delete();
        return redirect()->route('admin.players.index')->with('success', 'Lojtari u fshi.');
    }

    public function updateHealth(Request $request, Player $player)
    {
        $request->validate(['health_status' => ['required', 'in:active,injured,rehabilitation,suspended']]);
        $player->update(['health_status' => $request->health_status]);
        return back()->with('success', 'Statusi u përditësua.');
    }

    public function medical()
    {
        $stats = $this->buildStats();
        $injured = Player::with(['user', 'team', 'injuries' => fn($q) => $q->latest()->limit(1)])
            ->whereIn('health_status', ['injured', 'rehabilitation', 'suspended'])
            ->get();
        $injuries = Injury::with(['player.user', 'player.team'])
            ->when(request('team_id'), fn($q) => $q->whereHas('player', fn($q2) => $q2->where('team_id', request('team_id'))))
            ->when(request('status'), fn($q) => $q->where('status', request('status')))
            ->latest('injury_date')
            ->paginate(20)
            ->withQueryString();
        $teams = Team::orderBy('name')->get();
        return view('admin.players.medical', compact('stats', 'injured', 'injuries', 'teams'));
    }

    public function storeInjury(Request $request, Player $player)
    {
        $request->validate([
            'injury_type'      => ['required', 'string', 'max:200'],
            'occurred_during'  => ['required', 'in:training,match,other'],
            'injury_date'      => ['required', 'date'],
            'expected_return'  => ['nullable', 'date', 'after:injury_date'],
            'status'           => ['required', 'in:injured,rehabilitation,recovered'],
            'description'      => ['nullable', 'string'],
        ]);

        Injury::create([
            'player_id'       => $player->id,
            'injury_type'     => $request->injury_type,
            'occurred_during' => $request->occurred_during,
            'injury_date'     => $request->injury_date,
            'expected_return' => $request->expected_return,
            'status'          => $request->status,
            'description'     => $request->description,
            'notify_admin'    => true,
        ]);

        if ($request->status !== 'recovered') {
            $player->update(['health_status' => $request->status]);
        }

        return back()->with('success', "Lëndimi i {$player->user->name} u regjistrua.");
    }

    public function statistics()
    {
        $stats   = $this->buildStats();
        $teams   = Team::orderBy('name')->get();
        $players = Player::with(['user', 'team'])
            ->when(request('team_id'), fn($q) => $q->where('team_id', request('team_id')))
            ->get()
            ->map(function ($p) {
                $ms = MatchPlayerStat::where('player_id', $p->id)
                    ->selectRaw('COUNT(*) as matches, SUM(goals) as goals, SUM(assists) as assists,
                                 SUM(minutes_played) as minutes, SUM(yellow_cards) as yellow,
                                 SUM(red_cards) as red')
                    ->first();
                $p->ms = $ms;
                return $p;
            })
            ->sortByDesc(fn($p) => $p->ms->goals ?? 0);

        return view('admin.players.statistics', compact('stats', 'teams', 'players'));
    }

    public function ratings()
    {
        $stats   = $this->buildStats();
        $teams   = Team::orderBy('name')->get();
        $players = Player::with(['user', 'team',
            'ratings' => fn($q) => $q->latest('rated_at')->limit(1)])
            ->when(request('team_id'), fn($q) => $q->where('team_id', request('team_id')))
            ->get();
        $allPlayers = Player::with('user')->orderBy('user_id')->get();

        return view('admin.players.ratings', compact('stats', 'teams', 'players', 'allPlayers'));
    }

    public function storeRating(Request $request, Player $player)
    {
        $request->validate([
            'technique'   => ['required', 'numeric', 'min:1', 'max:10'],
            'physical'    => ['required', 'numeric', 'min:1', 'max:10'],
            'tactics'     => ['required', 'numeric', 'min:1', 'max:10'],
            'consistency' => ['required', 'numeric', 'min:1', 'max:10'],
            'teamwork'    => ['required', 'numeric', 'min:1', 'max:10'],
            'comment'     => ['nullable', 'string'],
            'rated_at'    => ['required', 'date'],
        ]);

        PlayerRating::create([
            'player_id'   => $player->id,
            'trainer_id'  => auth()->id(),
            'technique'   => $request->technique,
            'physical'    => $request->physical,
            'tactics'     => $request->tactics,
            'consistency' => $request->consistency,
            'teamwork'    => $request->teamwork,
            'comment'     => $request->comment,
            'rated_at'    => $request->rated_at,
        ]);

        return back()->with('success', "Vlerësimi i {$player->user->name} u ruajt.");
    }

    public function storePosition(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:positions,name'],
        ]);

        // Gjenero kodin nga emri: shkronja e parë e secilës fjalë
        $words = explode(' ', $request->name);
        $code = '';
        foreach ($words as $w) {
            $code .= mb_substr($w, 0, 1);
        }
        $code = strtoupper($code);

        // Sigurohu që kodi të jetë unik (shto numër nëse ekziston)
        $baseCode = $code;
        $i = 1;
        while (\App\Models\Position::where('code', $code)->exists()) {
            $code = $baseCode . $i;
            $i++;
        }

        // Ngjyra nga lista rrotulluese
        $palette = ['#e24b4a', '#1a9e5c', '#185fa5', '#f5a623', '#534ab7', '#0ea5e9', '#e879a0', '#ba7517'];
        $maxPos = \App\Models\Position::count();
        $color  = $palette[$maxPos % count($palette)];

        $position = Position::create([
            'code'  => $code,
            'name'  => $request->name,
            'color' => $color,
        ]);

        return response()->json([
            'success'  => true,
            'position' => $position,
        ]);
    }

    public function updatePosition(Request $request, \App\Models\Position $position)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:positions,name,' . $position->id],
        ]);

        $position->update(['name' => $request->name]);

        return response()->json([
            'success'  => true,
            'position' => $position->fresh(),
        ]);
    }

    public function destroyPosition(\App\Models\Position $position)
    {
        $position->update(['is_active' => false]);

        return response()->json(['success' => true]);
    }

    private function buildStats(): array
    {
        return [
            'total'          => Player::count(),
            'active'         => Player::where('health_status', 'active')->count(),
            'injured'        => Player::where('health_status', 'injured')->count(),
            'rehabilitation' => Player::where('health_status', 'rehabilitation')->count(),
            'suspended'      => Player::where('health_status', 'suspended')->count(),
        ];
    }
}
