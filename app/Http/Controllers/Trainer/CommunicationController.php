<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Notification;
use App\Models\Team;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class CommunicationController extends Controller
{
    public function __construct(private NotificationService $notificationService) {}

    public function index()
    {
        $me       = auth()->id();
        $contacts = $this->buildContacts($me);
        $messages = collect();
        return view('trainer.communication.index', compact('contacts', 'messages'));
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

        // Njofto marrësin
        $this->notificationService->send(
            'direct_message', 'trainer',
            'Mesazh i ri nga trajneri',
            $request->receiver_id,
            $request->body
        );

        return back()->with('success', 'Mesazhi u dërgua.');
    }

    public function channel()
    {
        $user  = auth()->user();
        $team  = in_array($user->role, ['assistant_trainer', 'technical_staff'])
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
        $team = in_array($user->role, ['assistant_trainer', 'technical_staff'])
            ? Team::findOrFail($user->team_id)
            : Team::where('trainer_id', $user->id)->firstOrFail();
        $request->validate(['body' => 'required|string|max:2000']);

        $msg = Message::create([
            'sender_id' => auth()->id(),
            'team_id'   => $team->id,
            'body'      => $request->body,
        ]);

        // Njofto të gjithë lojtarët e ekipit
        $team->load('players.user');
        foreach ($team->players as $player) {
            $this->notificationService->send(
                'team_channel', 'trainer',
                "Mesazh i ri në kanalin [{$team->name}]",
                $player->user_id,
                $request->body
            );
        }

        // Njofto edhe asistentin dhe stafin teknik të ekipit
        $staffIds = collect([$team->trainer_id, $team->assistant_trainer_id])
            ->filter(fn($id) => $id && $id !== auth()->id())
            ->unique();
        foreach ($staffIds as $sid) {
            $this->notificationService->send(
                'team_channel', 'trainer',
                "Mesazh i ri në kanalin [{$team->name}]",
                $sid,
                $request->body
            );
        }

        return back()->with('success', 'Mesazhi u dërgua në kanal.');
    }

    public function conversation(User $user)
    {
        $me = auth()->id();

        $messages = Message::whereNull('team_id')
            ->where(fn($q) => $q
                ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $user->id))
                ->orWhere(fn($q2) => $q2->where('sender_id', $user->id)->where('receiver_id', $me))
            )->orderBy('created_at')->get();

        Message::where('sender_id', $user->id)->where('receiver_id', $me)
            ->update(['is_read' => true, 'read_at' => now()]);

        $contacts = $this->buildContacts($me);

        return view('trainer.communication.index', compact('messages', 'contacts', 'user'));
    }

    public function notifications()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest('created_at')
            ->paginate(20);

        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        return view('trainer.communication.notifications', compact('notifications'));
    }

    private function buildContacts(int $me): \Illuminate\Support\Collection
    {
        $roleOrder = ['administrator' => 0, 'trainer' => 1, 'assistant_trainer' => 2, 'technical_staff' => 3, 'financier' => 4, 'player' => 5, 'parent' => 6];

        return User::whereIn('role', ['administrator', 'trainer', 'assistant_trainer', 'technical_staff', 'financier', 'player', 'parent'])
            ->where('id', '!=', $me)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($contact) use ($me) {
                $contact->unread_count = Message::where('sender_id', $contact->id)
                    ->where('receiver_id', $me)->where('is_read', false)->count();
                $contact->last_message = Message::whereNull('team_id')
                    ->where(fn($q) => $q
                        ->where(fn($q2) => $q2->where('sender_id', $me)->where('receiver_id', $contact->id))
                        ->orWhere(fn($q2) => $q2->where('sender_id', $contact->id)->where('receiver_id', $me))
                    )->latest()->first();
                return $contact;
            })
            ->sort(function ($a, $b) use ($roleOrder) {
                $ra = $roleOrder[$a->role] ?? 99;
                $rb = $roleOrder[$b->role] ?? 99;
                return $ra !== $rb ? $ra - $rb : strcmp($a->name, $b->name);
            })
            ->values();
    }
}
