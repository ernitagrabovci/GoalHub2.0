<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Http\Requests\Player\SendMessageRequest;
use App\Models\Message;
use App\Models\MessageGroup;
use App\Models\Notification;
use App\Models\Team;
use App\Models\User;
use App\Services\NotificationService;

class CommunicationController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    private function allowedContactIds(): array
    {
        $player = auth()->user()->player;
        $team   = $player ? Team::find($player->team_id) : null;

        $ids = [];

        if ($team) {
            if ($team->trainer_id)           $ids[] = $team->trainer_id;
            if ($team->assistant_trainer_id) $ids[] = $team->assistant_trainer_id;
            $techIds = User::where('role', 'technical_staff')
                ->where('team_id', $team->id)
                ->where('is_active', true)
                ->pluck('id')->toArray();
            $ids = array_merge($ids, $techIds);
        }

        return array_unique($ids);
    }

    public function index()
    {
        $contacts = $this->buildContacts();
        $messages = collect();
        return view('player.communication.index', compact('contacts', 'messages'));
    }

    public function show(User $contact)
    {
        abort_unless(in_array($contact->id, $this->allowedContactIds()), 403);

        $me = auth()->id();

        Message::where('sender_id', $contact->id)->where('receiver_id', $me)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $messages = Message::whereNull('team_id')
            ->where(fn($q) => $q
                ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $contact->id))
                ->orWhere(fn($q2) => $q2->where('sender_id', $contact->id)->where('receiver_id', $me))
            )->orderBy('created_at')->get();

        $contacts = $this->buildContacts();

        return view('player.communication.index', compact('contacts', 'messages', 'contact'));
    }

    private function buildContacts(): \Illuminate\Support\Collection
    {
        $me         = auth()->id();
        $allowedIds = $this->allowedContactIds();
        $player     = auth()->user()->player;
        $team       = $player ? Team::find($player->team_id) : null;

        $roleOrder = ['trainer' => 0, 'assistant_trainer' => 1, 'technical_staff' => 2];

        return User::whereIn('id', $allowedIds)->where('is_active', true)->get()
            ->map(function ($contact) use ($me, $team) {
                $contact->unread_count = Message::where('sender_id', $contact->id)
                    ->where('receiver_id', $me)->where('is_read', false)->count();
                $contact->last_message = Message::whereNull('team_id')
                    ->where(fn($q) => $q
                        ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $contact->id))
                        ->orWhere(fn($q2) => $q2->where('sender_id', $contact->id)->where('receiver_id', $me))
                    )->latest()->first();
                $contact->badge = null;
                if ($team) {
                    if ($contact->id === $team->trainer_id)           $contact->badge = 'Trajneri im';
                    if ($contact->id === $team->assistant_trainer_id) $contact->badge = 'Asistenti im';
                    if ($contact->role === 'technical_staff')         $contact->badge = 'Stafi teknik';
                }
                return $contact;
            })
            ->sort(function ($a, $b) use ($roleOrder) {
                $ra = $roleOrder[$a->role] ?? 99;
                $rb = $roleOrder[$b->role] ?? 99;
                return $ra !== $rb ? $ra - $rb : strcmp($a->name, $b->name);
            })
            ->values();
    }

    public function channel()
    {
        $player = auth()->user()->player;
        $team   = $player?->team;
        $posts  = $team
            ? Message::with('sender')->where('team_id', $team->id)->orderBy('created_at')->get()
            : collect();

        Notification::where('user_id', auth()->id())
            ->where('type', 'team_channel')->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('player.communication.channel', compact('team', 'posts'));
    }

    public function sendToChannel(\Illuminate\Http\Request $request)
    {
        $player = auth()->user()->player;
        abort_unless($player && $player->team_id, 403);

        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'sender_id' => auth()->id(),
            'team_id'   => $player->team_id,
            'body'      => $request->body,
        ]);

        // Njofto të gjithë anëtarët e ekipit (përveç dërguesit)
        $team = Team::with('players.user')->find($player->team_id);
        if ($team) {
            foreach ($team->players as $p) {
                if ($p->user_id !== auth()->id()) {
                    $this->notificationService->send(
                        'team_channel', 'player',
                        "Mesazh i ri në kanalin [{$team->name}]",
                        $p->user_id,
                        $request->body
                    );
                }
            }
            // Njofto edhe trajnerin dhe stafin
            collect([$team->trainer_id, $team->assistant_trainer_id])
                ->filter(fn($id) => $id && $id !== auth()->id())
                ->each(fn($id) => $this->notificationService->send(
                    'team_channel', 'player',
                    "Mesazh i ri në kanalin [{$team->name}]",
                    $id,
                    $request->body
                ));
        }

        return back();
    }

    public function send(SendMessageRequest $request, User $contact)
    {
        abort_unless(in_array($contact->id, $this->allowedContactIds()), 403);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $contact->id,
            'body'        => $request->validated('body'),
        ]);

        // Njofto marrësin
        $this->notificationService->send(
            'direct_message', 'player',
            'Mesazh i ri nga ' . auth()->user()->name,
            $contact->id,
            $request->validated('body')
        );

        return back()->with('success', 'Mesazhi u dërgua.');
    }

    public function groups()
    {
        $groups = MessageGroup::with(['team', 'members', 'lastMessage'])
            ->whereHas('members', fn($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('player.communication.groups', compact('groups'));
    }

    public function group(MessageGroup $group)
    {
        abort_unless(
            $group->members()->where('user_id', auth()->id())->exists(),
            403
        );

        $group->load(['members', 'team', 'trainer']);

        $messages = Message::with('sender')
            ->where('group_id', $group->id)
            ->orderBy('created_at')
            ->get();

        // Mark unread as read
        Message::where('group_id', $group->id)
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $groups = MessageGroup::with(['team', 'members', 'lastMessage'])
            ->whereHas('members', fn($q) => $q->where('user_id', auth()->id()))
            ->latest()
            ->get();

        return view('player.communication.group', compact('group', 'messages', 'groups'));
    }

    public function notifications()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->whereNotIn('type', ['team_channel'])
            ->orderBy('id', 'desc')
            ->paginate(20);

        // Mark all as read
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->whereNotIn('type', ['team_channel'])
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('player.communication.notifications', compact('notifications'));
    }

    public function sendToGroup(MessageGroup $group, \Illuminate\Http\Request $request)
    {
        abort_unless(
            $group->members()->where('user_id', auth()->id())->exists(),
            403
        );

        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'sender_id' => auth()->id(),
            'group_id'  => $group->id,
            'body'      => $request->body,
        ]);

        return back();
    }
}
