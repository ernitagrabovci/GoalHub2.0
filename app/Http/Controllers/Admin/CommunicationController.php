<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CommunicationController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    // ── Njoftimet ─────────────────────────────────────────────────────
    public function index()
    {
        $me = auth()->id();

        $recentNotifs = Notification::with('user')
            ->latest('created_at')
            ->limit(12)
            ->get();

        $stats = [
            'today'   => Notification::whereDate('created_at', today())->count(),
            'unread'  => Notification::where('is_read', false)->count(),
            'month'   => Notification::whereMonth('created_at', now()->month)->count(),
        ];

        $users = User::where('id', '!=', $me)->orderBy('name')->get();
        $teams = Team::orderBy('name')->get();

        return view('admin.communication.index', compact('recentNotifs', 'stats', 'users', 'teams'));
    }

    public function sendNotification(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'body'        => 'nullable|string|max:1000',
            'target_type' => 'required|in:all,filtered',
            'team_ids'    => 'nullable|array',
            'team_ids.*'  => 'exists:teams,id',
            'roles'       => 'nullable|array',
            'roles.*'     => 'in:player,trainer,parent',
        ]);

        if ($request->target_type === 'all') {
            $users = User::where('id', '!=', auth()->id())->get();
        } else {
            $teamIds = $request->team_ids ?? [];
            $roles   = $request->roles   ?? [];
            $users   = collect();

            if (in_array('player', $roles)) {
                $playerUserIds = \App\Models\Player::whereIn('team_id', $teamIds)->pluck('user_id');
                $users = $users->merge(User::whereIn('id', $playerUserIds)->get());
            }

            if (in_array('trainer', $roles)) {
                $trainerIds = Team::whereIn('id', $teamIds)->pluck('trainer_id')->filter();
                $assistantIds = Team::whereIn('id', $teamIds)->pluck('assistant_trainer_id')->filter();
                $users = $users->merge(User::whereIn('id', $trainerIds->merge($assistantIds))->get());
            }

            if (in_array('parent', $roles)) {
                $playerIds     = \App\Models\Player::whereIn('team_id', $teamIds)->pluck('id');
                $parentUserIds = DB::table('parent_player')->whereIn('player_id', $playerIds)->pluck('parent_id');
                $users = $users->merge(User::whereIn('id', $parentUserIds)->get());
            }

            $users = $users->unique('id')->values();
        }

        foreach ($users as $user) {
            $this->notificationService->send(
                'admin_notification', 'admin',
                $request->title, $user->id, $request->body ?? null
            );
        }

        return back()->with('success', 'Njoftimi u dërgua tek ' . $users->count() . ' përdorues.');
    }

    // ── Mesazhet direkte ──────────────────────────────────────────────
    public function messages(Request $request)
    {
        $me = auth()->id();

        // Build unique conversation list
        $convUserIds = Message::whereNull('team_id')
            ->where(fn($q) => $q->where('sender_id', $me)->orWhere('receiver_id', $me))
            ->select(DB::raw("IF(sender_id = {$me}, receiver_id, sender_id) as other_id"), DB::raw('MAX(created_at) as last_at'))
            ->groupBy('other_id')
            ->orderByDesc('last_at')
            ->pluck('other_id');

        $conversations = User::whereIn('id', $convUserIds)->get()
            ->map(function ($user) use ($me) {
                $last = Message::whereNull('team_id')
                    ->where(fn($q) => $q->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $user->id))
                        ->orWhere(fn($q2) => $q2->where('sender_id', $user->id)->where('receiver_id', $me)))
                    ->latest()->first();
                $user->last_message = $last;
                $user->unread_count = Message::where('sender_id', $user->id)->where('receiver_id', $me)->where('is_read', false)->count();
                return $user;
            })
            ->sortByDesc(fn($u) => $u->last_message?->created_at);

        $activeUser    = null;
        $thread        = collect();

        if ($request->with) {
            $activeUser = User::find($request->with);
            if ($activeUser) {
                $thread = Message::whereNull('team_id')
                    ->where(fn($q) => $q
                        ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $activeUser->id))
                        ->orWhere(fn($q2) => $q2->where('sender_id', $activeUser->id)->where('receiver_id', $me)))
                    ->orderBy('created_at')
                    ->get();

                // Mark as read
                Message::where('sender_id', $activeUser->id)->where('receiver_id', $me)->where('is_read', false)
                    ->update(['is_read' => true, 'read_at' => now()]);
            }
        }

        $users = User::where('id', '!=', $me)
            ->whereIn('role', ['administrator', 'trainer', 'assistant_trainer'])
            ->orderBy('name')->get();

        return view('admin.communication.messages', compact('conversations', 'activeUser', 'thread', 'users'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body'        => 'required|string|max:2000',
        ]);

        abort_if(
            !in_array(optional(\App\Models\User::find($request->receiver_id))->role, ['administrator','trainer','assistant_trainer']),
            403, 'Admini mund të dërgojë mesazhe vetëm tek trajnerët dhe administratorët.'
        );

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'body'        => $request->body,
        ]);

        $redirect = $request->redirect_to ?? route('admin.communication.messages', ['with' => $request->receiver_id]);
        return redirect($redirect)->with('success', 'Mesazhi u dërgua.');
    }

    // ── Kanalet e ekipit ──────────────────────────────────────────────
    public function channels(Request $request)
    {
        $teams = Team::withCount('players')->orderBy('name')->get();

        $activeTeam = null;
        $posts      = collect();

        if ($request->team) {
            $activeTeam = Team::with('players.user')->find($request->team);
            if ($activeTeam) {
                $posts = Message::with('sender')
                    ->where('team_id', $activeTeam->id)
                    ->orderBy('created_at')
                    ->get();
            }
        }

        return view('admin.communication.channels', compact('teams', 'activeTeam', 'posts'));
    }

    public function sendToChannel(Request $request, Team $team)
    {
        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'sender_id' => auth()->id(),
            'team_id'   => $team->id,
            'body'      => $request->body,
        ]);

        // Also send as notification to all team members
        $team->load('players.user');
        foreach ($team->players as $player) {
            $this->notificationService->send(
                'team_channel', 'admin',
                "Mesazh në kanal [{$team->name}]",
                $player->user_id,
                $request->body
            );
        }

        return redirect()->route('admin.communication.channels', ['team' => $team->id])
            ->with('success', 'Mesazhi u dërgua në kanal.');
    }

    // ── Emailet automatike ─────────────────────────────────────────────
    public function emails()
    {
        $recentNotifs = Notification::with('user')
            ->latest('created_at')
            ->limit(15)
            ->get();

        $stats = [
            'today' => Notification::whereDate('created_at', today())->count(),
            'month' => Notification::whereMonth('created_at', now()->month)->count(),
        ];

        return view('admin.communication.emails', compact('recentNotifs', 'stats'));
    }
}
