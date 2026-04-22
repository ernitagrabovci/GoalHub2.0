<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\MessageGroup;
use App\Models\Team;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    private function trainerTeams()
    {
        $user = auth()->user();
        if (in_array($user->role, ['assistant_trainer', 'technical_staff'])) {
            return Team::where('id', $user->team_id)->get();
        }
        return Team::where('trainer_id', $user->id)->get();
    }

    public function index()
    {
        $teams  = $this->trainerTeams();
        $teamIds = $teams->pluck('id');

        $groups = MessageGroup::with(['team', 'members', 'lastMessage'])
            ->whereIn('team_id', $teamIds)
            ->latest()
            ->get();

        return view('trainer.communication.groups', compact('groups', 'teams'));
    }

    public function store(Request $request)
    {
        $teams   = $this->trainerTeams();
        $teamIds = $teams->pluck('id')->toArray();

        $request->validate([
            'name'       => 'required|string|max:100',
            'team_id'    => 'required|in:' . implode(',', $teamIds),
            'member_ids' => 'required|array|min:2',
            'member_ids.*' => 'exists:users,id',
        ]);

        $group = MessageGroup::create([
            'trainer_id' => auth()->id(),
            'team_id'    => $request->team_id,
            'name'       => $request->name,
        ]);

        $group->members()->attach($request->member_ids);

        return redirect()->route('trainer.groups.show', $group)
            ->with('success', 'Grupi u krijua.');
    }

    public function show(MessageGroup $group)
    {
        $teams   = $this->trainerTeams();
        $teamIds = $teams->pluck('id');
        abort_unless($teamIds->contains($group->team_id), 403);

        $group->load(['members', 'team']);

        $messages = Message::with('sender')
            ->where('group_id', $group->id)
            ->orderBy('created_at')
            ->get();

        // Mark unread messages as read for current user
        Message::where('group_id', $group->id)
            ->where('sender_id', '!=', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true, 'read_at' => now()]);

        $groups  = MessageGroup::with(['team', 'members', 'lastMessage'])
            ->whereIn('team_id', $teamIds)
            ->latest()
            ->get();

        return view('trainer.communication.group', compact('group', 'messages', 'groups', 'teams'));
    }

    public function sendMessage(Request $request, MessageGroup $group)
    {
        $teams   = $this->trainerTeams();
        $teamIds = $teams->pluck('id');
        abort_unless($teamIds->contains($group->team_id), 403);

        $request->validate(['body' => 'required|string|max:2000']);

        Message::create([
            'sender_id' => auth()->id(),
            'group_id'  => $group->id,
            'body'      => $request->body,
        ]);

        return back();
    }

    public function destroy(MessageGroup $group)
    {
        $teams   = $this->trainerTeams();
        $teamIds = $teams->pluck('id');
        abort_unless($teamIds->contains($group->team_id), 403);
        abort_unless($group->trainer_id === auth()->id(), 403);

        $group->delete();

        return redirect()->route('trainer.groups.index')
            ->with('success', 'Grupi u fshi.');
    }
}
