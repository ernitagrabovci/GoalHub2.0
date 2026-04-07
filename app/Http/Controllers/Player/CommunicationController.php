<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Http\Requests\Player\SendMessageRequest;
use App\Models\Message;
use App\Models\MessageGroup;
use App\Models\Notification;
use App\Models\Team;
use App\Models\User;

class CommunicationController extends Controller
{
    /** Allowed roles to message */
    private const ALLOWED_ROLES = ['administrator', 'trainer'];

    public function index()
    {
        $userId = auth()->id();

        $contacts = User::whereIn('role', self::ALLOWED_ROLES)
            ->where('is_active', true)
            ->get()
            ->map(function ($contact) use ($userId) {
                $contact->unread = Message::where('sender_id', $contact->id)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();
                $contact->last_message = Message::where(function ($q) use ($userId, $contact) {
                    $q->where('sender_id', $userId)->where('receiver_id', $contact->id);
                })->orWhere(function ($q) use ($userId, $contact) {
                    $q->where('sender_id', $contact->id)->where('receiver_id', $userId);
                })->latest()->first();
                return $contact;
            });

        return view('player.communication.index', compact('contacts'));
    }

    public function show(User $contact)
    {
        abort_unless(in_array($contact->role, self::ALLOWED_ROLES), 403);

        $userId = auth()->id();

        Message::where('sender_id', $contact->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $messages = Message::where(function ($q) use ($userId, $contact) {
            $q->where('sender_id', $userId)->where('receiver_id', $contact->id);
        })->orWhere(function ($q) use ($userId, $contact) {
            $q->where('sender_id', $contact->id)->where('receiver_id', $userId);
        })->orderBy('created_at')->get();

        return view('player.communication.show', compact('contact', 'messages'));
    }

    public function channel()
    {
        $player = auth()->user()->player;
        $team   = $player?->team;
        $posts  = $team
            ? Message::with('sender')->where('team_id', $team->id)->orderBy('created_at')->get()
            : collect();

        // Shëno njoftimet e kanalit si të lexuara
        Notification::where('user_id', auth()->id())
            ->where('type', 'team_channel')
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('player.communication.channel', compact('team', 'posts'));
    }

    public function send(SendMessageRequest $request, User $contact)
    {
        abort_unless(in_array($contact->role, self::ALLOWED_ROLES), 403);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $contact->id,
            'body'        => $request->validated('body'),
        ]);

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
