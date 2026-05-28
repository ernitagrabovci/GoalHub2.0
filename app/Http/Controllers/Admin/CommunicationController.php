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

        // Njoftime të marra nga sistemi/trajneri për adminë
        $received = Notification::with('user')
            ->where('user_id', $me)
            ->whereIn('source', ['trainer', 'platform'])
            ->latest('created_at')
            ->limit(10)
            ->get();

        // Log i njoftimeve të dërguara nga admini
        $sent = Notification::with('user')
            ->where('source', 'admin')
            ->latest('created_at')
            ->limit(15)
            ->get();

        // Shëno njoftime të marra si të lexuara
        Notification::where('user_id', $me)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $stats = [
            'unread'     => Notification::where('user_id', $me)->where('source', '!=', 'admin')->where('is_read', false)->count(),
            'sent_today' => Notification::where('source', 'admin')->whereDate('created_at', today())->count(),
            'sent_month' => Notification::where('source', 'admin')->whereMonth('created_at', now()->month)->count(),
        ];

        $users = User::where('id', '!=', $me)->orderBy('name')->get();
        $teams = Team::orderBy('name')->get();

        return view('admin.communication.index', compact('received', 'sent', 'stats', 'users', 'teams'));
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

        $contacts = User::where('id', '!=', $me)
            ->whereIn('role', ['trainer', 'assistant_trainer', 'technical_staff', 'financier'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($user) use ($me) {
                $user->last_message = Message::whereNull('team_id')->whereNull('group_id')
                    ->where(fn($q) => $q
                        ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $user->id))
                        ->orWhere(fn($q2) => $q2->where('sender_id', $user->id)->where('receiver_id', $me)))
                    ->latest()->first();
                $user->unread_count = Message::whereNull('group_id')
                    ->where('sender_id', $user->id)
                    ->where('receiver_id', $me)->where('is_read', false)->count();
                return $user;
            });

        $groups = \App\Models\MessageGroup::with(['members', 'lastMessage'])
            ->whereNull('team_id')
            ->where(fn($q) => $q
                ->where('created_by', $me)
                ->orWhereHas('members', fn($q2) => $q2->where('user_id', $me)))
            ->latest()
            ->get()
            ->map(function ($group) use ($me) {
                $group->unread_count = Message::where('group_id', $group->id)
                    ->where('sender_id', '!=', $me)->where('is_read', false)->count();
                return $group;
            });

        $activeUser  = null;
        $activeGroup = null;
        $thread      = collect();

        if ($request->with) {
            $activeUser = User::find($request->with);
            if ($activeUser) {
                $thread = Message::with('sender')->whereNull('team_id')->whereNull('group_id')
                    ->where(fn($q) => $q
                        ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $activeUser->id))
                        ->orWhere(fn($q2) => $q2->where('sender_id', $activeUser->id)->where('receiver_id', $me)))
                    ->orderBy('created_at')->get();

                Message::whereNull('group_id')->where('sender_id', $activeUser->id)
                    ->where('receiver_id', $me)->where('is_read', false)
                    ->update(['is_read' => true, 'read_at' => now()]);
            }
        } elseif ($request->group) {
            $activeGroup = \App\Models\MessageGroup::with('members')->find($request->group);
            if ($activeGroup) {
                $thread = Message::with('sender')->where('group_id', $activeGroup->id)
                    ->orderBy('created_at')->get();

                Message::where('group_id', $activeGroup->id)
                    ->where('sender_id', '!=', $me)->where('is_read', false)
                    ->update(['is_read' => true, 'read_at' => now()]);
            }
        }

        $allUsers = User::where('id', '!=', $me)->where('is_active', true)->orderBy('name')->get();

        return view('admin.communication.messages', compact('contacts', 'groups', 'activeUser', 'activeGroup', 'thread', 'allUsers'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body'        => 'required|string|max:2000',
        ]);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'body'        => $request->body,
        ]);

        $redirect = $request->redirect_to ?? route('admin.communication.messages', ['with' => $request->receiver_id]);
        return redirect($redirect)->with('success', 'Mesazhi u dërgua.');
    }

    public function createGroup(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'member_ids' => 'required|array|min:1',
            'member_ids.*' => 'exists:users,id',
        ]);

        $me    = auth()->id();
        $group = \App\Models\MessageGroup::create([
            'name'       => $request->name,
            'created_by' => $me,
        ]);

        $members = array_unique(array_merge([$me], $request->member_ids));
        $group->members()->attach($members);

        return redirect()->route('admin.communication.messages', ['group' => $group->id])
            ->with('success', 'Grupi "' . $group->name . '" u krijua.');
    }

    public function sendGroupMessage(Request $request, \App\Models\MessageGroup $group)
    {
        $request->validate(['body' => 'required|string|max:2000']);

        $me = auth()->id();
        abort_unless($group->members()->where('user_id', $me)->exists(), 403);

        Message::create([
            'sender_id' => $me,
            'group_id'  => $group->id,
            'body'      => $request->body,
        ]);

        return redirect()->route('admin.communication.messages', ['group' => $group->id]);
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

    // ── Shëno të gjitha mesazhet si të lexuara ────────────────────────
    public function markAllRead()
    {
        $me = auth()->id();

        Message::where('receiver_id', $me)
            ->where('is_read', false)
            ->whereNull('group_id')
            ->update(['is_read' => true, 'read_at' => now()]);

        Message::whereHas('group', fn($q) => $q->whereHas('members', fn($q2) => $q2->where('user_id', $me)))
            ->where('sender_id', '!=', $me)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return back()->with('success', 'Të gjitha mesazhet u shënuan si të lexuara.');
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
