<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guardian\SendMessageRequest;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;

class CommunicationController extends Controller
{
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

        return view('parent.communication.index', compact('contacts'));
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

        return view('parent.communication.show', compact('contact', 'messages'));
    }

    public function notifications()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest('created_at')
            ->paginate(20);

        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('parent.communication.notifications', compact('notifications'));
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
}
