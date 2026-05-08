<?php

namespace App\Http\Controllers\Finance;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class CommunicationController extends Controller
{
    public function notifications()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest('created_at')
            ->paginate(20);

        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('finance.communication.notifications', compact('notifications'));
    }

    public function messages()
    {
        $me       = auth()->id();
        $contacts = $this->buildContacts($me);
        $messages = collect();
        return view('finance.communication.messages', compact('contacts', 'messages'));
    }

    public function conversation(User $user)
    {
        $me = auth()->id();

        $messages = Message::whereNull('team_id')->whereNull('group_id')
            ->where(fn($q) => $q
                ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $user->id))
                ->orWhere(fn($q2) => $q2->where('sender_id', $user->id)->where('receiver_id', $me))
            )->orderBy('created_at')->get();

        Message::where('sender_id', $user->id)->where('receiver_id', $me)
            ->update(['is_read' => true, 'read_at' => now()]);

        $contacts = $this->buildContacts($me);

        return view('finance.communication.messages', compact('messages', 'contacts', 'user'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => ['required', 'exists:users,id'],
            'body'        => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'sender_id'   => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'body'        => $request->body,
        ]);

        return back()->with('success', 'Mesazhi u dërgua.');
    }

    private function buildContacts(int $me): \Illuminate\Support\Collection
    {
        return User::whereIn('role', ['administrator', 'trainer', 'player'])
            ->where('id', '!=', $me)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($contact) use ($me) {
                $contact->unread_count = Message::where('sender_id', $contact->id)
                    ->where('receiver_id', $me)->where('is_read', false)->count();
                $contact->last_message = Message::whereNull('team_id')->whereNull('group_id')
                    ->where(fn($q) => $q
                        ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $contact->id))
                        ->orWhere(fn($q2) => $q2->where('sender_id', $contact->id)->where('receiver_id', $me))
                    )->latest()->first();
                return $contact;
            });
    }
}
