<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $query = User::query();

        if ($search = request('search')) {
            $query->where(fn($q) => $q->where('name', 'like', "%$search%")->orWhere('email', 'like', "%$search%"));
        }
        if ($role = request('role')) {
            $query->where('role', $role);
        }
        if (request('status') === 'active') {
            $query->where('is_active', 1);
        } elseif (request('status') === 'inactive') {
            $query->where('is_active', 0);
        }
        if ($teamId = request('team_id')) {
            $query->where(function ($q) use ($teamId) {
                $q->whereHas('player', fn($q2) => $q2->where('team_id', $teamId))
                  ->orWhereHas('trainerTeam', fn($q2) => $q2->where('id', $teamId))
                  ->orWhereHas('assistantTeam', fn($q2) => $q2->where('id', $teamId));
            });
        }

        $users = $query->with('player.team', 'trainerTeam', 'assistantTeam')->orderBy('name')->paginate(20)->withQueryString();

        $teams = \App\Models\Team::orderBy('name')->get();
        $stats = $this->getStats();

        return view('admin.users.index', compact('users', 'stats', 'teams'));
    }

    public function create()
    {
        $teams   = Team::orderBy('name')->get();
        $players = Player::with('user')->orderBy('id')->get();
        $stats   = $this->getStats();
        return view('admin.users.create', compact('teams', 'players', 'stats'));
    }

    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $request->role,
            'role_label' => $request->filled('role_label') ? $request->role_label : null,
        ]);

        if ($request->role === 'trainer' && $request->team_id) {
            Team::find($request->team_id)->update(['trainer_id' => $user->id]);
        }

        if (in_array($request->role, ['assistant_trainer', 'technical_staff']) && $request->team_id) {
            $user->update(['team_id' => $request->team_id]);
        }

        if ($request->role === 'parent' && $request->filled('player_ids')) {
            $rows = array_map(fn($pid) => ['parent_id' => $user->id, 'player_id' => $pid], $request->player_ids);
            DB::table('parent_player')->insert($rows);
        }

        return redirect()->route('admin.users.roles')->with('success', 'Llogaria u krijua.');
    }

    public function edit(User $user)
    {
        $teams   = \App\Models\Team::orderBy('name')->get();
        $players = Player::with('user')->orderBy('id')->get();
        $stats   = $this->getStats();

        // Gjej ekipin aktual sipas rolit
        $currentTeamId = null;
        if ($user->role === 'trainer') {
            $currentTeamId = Team::where('trainer_id', $user->id)->value('id');
        } elseif ($user->role === 'assistant_trainer') {
            $currentTeamId = Team::where('assistant_trainer_id', $user->id)->value('id');
        }

        // Fëmijët e prindit (për parent)
        $selectedChildren = DB::table('parent_player')->where('parent_id', $user->id)->pluck('player_id')->toArray();

        return view('admin.users.edit', compact('user', 'teams', 'players', 'stats', 'currentTeamId', 'selectedChildren'));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = [
            'name'       => $request->name,
            'email'      => $request->email,
            'role'       => $request->role,
            'role_label' => $request->filled('role_label') ? $request->role_label : null,
        ];
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);

        // Pastro caktimet e vjetra
        Team::where('trainer_id', $user->id)->update(['trainer_id' => null]);
        Team::where('assistant_trainer_id', $user->id)->update(['assistant_trainer_id' => null]);

        // Cakto ekipin e ri sipas rolit
        if ($request->role === 'trainer' && $request->team_id) {
            Team::find($request->team_id)->update(['trainer_id' => $user->id]);
        } elseif ($request->role === 'assistant_trainer' && $request->team_id) {
            Team::find($request->team_id)->update(['assistant_trainer_id' => $user->id]);
        }

        // Përditëso fëmijët e prindit
        DB::table('parent_player')->where('parent_id', $user->id)->delete();
        if ($request->role === 'parent' && $request->filled('player_ids')) {
            $rows = array_map(fn($pid) => ['parent_id' => $user->id, 'player_id' => $pid], $request->player_ids);
            DB::table('parent_player')->insert($rows);
        }

        return redirect()->route('admin.users.roles')->with('success', 'Llogaria u përditësua.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Nuk mund të fshini llogarinë tuaj.');
        }
        $user->delete();
        return redirect()->route('admin.users.roles')->with('success', 'Llogaria u fshi.');
    }

    public function toggle(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        $msg = $user->is_active ? 'aktivizuar' : 'çaktivizuar';
        return back()->with('success', "Llogaria u {$msg}.");
    }

    public function roles()
    {
        $stats = $this->getStats();
        $roleLabels = [
            'administrator'    => 'Administrator',
            'trainer'          => 'Trajner kryesor',
            'assistant_trainer'=> 'Asistent Trajner',
            'technical_staff'  => 'Staf Teknik',
            'player'           => 'Lojtar',
            'parent'           => 'Prind',
            'financier'        => 'Financier',
        ];
        $roleCounts = User::selectRaw('role, count(*) as cnt')->groupBy('role')->pluck('cnt', 'role');
        $users = User::orderBy('name')->get(['id', 'name', 'role']);
        return view('admin.users.roles', compact('stats', 'roleLabels', 'roleCounts', 'users'));
    }

    public function changeRole(User $user)
    {
        $role = request('role');
        $allowed = ['administrator', 'trainer', 'assistant_trainer', 'technical_staff', 'player', 'parent', 'financier'];
        if (!in_array($role, $allowed)) {
            return back()->with('error', 'Rol i pavlefshëm.');
        }
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Nuk mund ta ndryshoni rolin tuaj.');
        }
        $user->update(['role' => $role]);
        return back()->with('success', "Roli i {$user->name} u ndryshua.");
    }

    public function activity()
    {
        $stats = $this->getStats();
        $recentLogins = User::whereNotNull('last_login_at')
            ->orderByDesc('last_login_at')
            ->limit(30)
            ->get(['id', 'name', 'role', 'last_login_at']);
        $recentUsers = User::orderByDesc('created_at')
            ->limit(10)
            ->get(['id', 'name', 'role', 'created_at', 'is_active']);
        return view('admin.users.activity', compact('stats', 'recentLogins', 'recentUsers'));
    }

    private function getStats(): array
    {
        $roles = ['administrator','trainer','assistant_trainer','technical_staff','player','parent','financier'];
        $byRole = [];
        foreach ($roles as $role) {
            $byRole[$role] = User::where('role', $role)->count();
        }
        return [
            'total'   => User::count(),
            'active'  => User::where('is_active', 1)->count(),
            'blocked' => User::where('is_active', 0)->where('role', '!=', 'administrator')->count(),
            'by_role' => $byRole,
        ];
    }
}
