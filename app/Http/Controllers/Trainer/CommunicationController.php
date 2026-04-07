<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\Request;

class CommunicationController extends Controller
{
    public function index()
    {
        $messages = Message::with(['sender', 'receiver'])
            ->where(fn($q) => $q->where('sender_id', auth()->id())->orWhere('receiver_id', auth()->id()))
            ->orderByDesc('created_at')->paginate(20);

        $contacts = User::whereIn('role', ['administrator', 'player', 'parent'])
            ->where('id', '!=', auth()->id())
            ->orderBy('name')->get();

        return view('trainer.communication.index', compact('messages', 'contacts'));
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

    public function channel()
    {
        $user  = auth()->user();
        $team  = $user->role === 'assistant_trainer'
            ? Team::find($user->team_id)
            : Team::where('trainer_id', $user->id)->first();
        $posts = $team
            ? Message::with('sender')->where('team_id', $team->id)->orderBy('created_at')->get()
            : collect();

        return view('trainer.communication.channel', compact('team', 'posts'));
    }

    public function sendToChannel(Request $request)
    {
        $user = auth()->user();
        $team = $user->role === 'assistant_trainer'
            ? Team::findOrFail($user->team_id)
            : Team::where('trainer_id', $user->id)->firstOrFail();
        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'sender_id' => auth()->id(),
            'team_id'   => $team->id,
            'body'      => $request->body,
        ]);

        return back()->with('success', 'Mesazhi u dërgua në kanal.');
    }

    public function conversation(User $user)
    {
        $messages = Message::where(
            fn($q) => $q->where('sender_id', auth()->id())->where('receiver_id', $user->id)
        )->orWhere(
            fn($q) => $q->where('sender_id', $user->id)->where('receiver_id', auth()->id())
        )->orderBy('created_at')->get();

        Message::where('sender_id', $user->id)->where('receiver_id', auth()->id())
            ->update(['is_read' => true, 'read_at' => now()]);

        $contacts = User::whereIn('role', ['administrator', 'player', 'parent'])
            ->where('id', '!=', auth()->id())->orderBy('name')->get();

        return view('trainer.communication.index', compact('messages', 'contacts', 'user'));
    }
}
