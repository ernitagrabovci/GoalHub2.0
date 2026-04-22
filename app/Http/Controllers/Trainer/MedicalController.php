<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\StoreInjuryRequest;
use App\Http\Requests\Trainer\UpdateInjuryRequest;
use App\Models\Injury;
use App\Models\Team;
use App\Services\InjuryService;

class MedicalController extends Controller
{
    public function __construct(private InjuryService $injuryService) {}

    private function trainerTeam(): Team
    {
        $user = auth()->user();
        if (in_array($user->role, ['assistant_trainer', 'technical_staff'])) {
            return Team::with('players.user')->findOrFail($user->team_id);
        }
        return Team::where('trainer_id', $user->id)->with('players.user')->firstOrFail();
    }

    public function index()
    {
        $team     = $this->trainerTeam();
        $injuries = Injury::whereHas('player', fn($q) => $q->where('team_id', $team->id))
            ->with('player.user')
            ->orderByDesc('injury_date')->paginate(20);
        return view('trainer.medical.index', compact('injuries', 'team'));
    }

    public function create()
    {
        $team = $this->trainerTeam();
        return view('trainer.medical.create', compact('team'));
    }

    public function store(StoreInjuryRequest $request)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të regjistrojë lëndime.');
        $data = $request->validated();
        $data['notify_admin'] = $request->boolean('notify_admin', true);
        $this->injuryService->register($data);
        return redirect()->route('trainer.medical.index')->with('success', 'Lëndimi u regjistrua.');
    }

    public function show(Injury $injury)
    {
        $injury->load('player.user');
        return view('trainer.medical.show', compact('injury'));
    }

    public function edit(Injury $injury)
    {
        $injury->load('player.user');
        return view('trainer.medical.edit', compact('injury'));
    }

    public function update(UpdateInjuryRequest $request, Injury $injury)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të editojë lëndime.');
        $injury->update($request->validated());
        if ($request->status === 'recovered') {
            $this->injuryService->markRecovered($injury);
        } else {
            $injury->player->update(['health_status' => $request->status]);
        }
        return redirect()->route('trainer.medical.show', $injury)->with('success', 'Lëndimi u përditësua.');
    }

    public function showRecover(Injury $injury)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403);
        $injury->load('player.user');
        return view('trainer.medical.recover', compact('injury'));
    }

    public function markRecovered(\Illuminate\Http\Request $request, Injury $injury)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403);
        $request->validate([
            'recovered_at'  => ['required', 'date', 'after_or_equal:' . $injury->injury_date->toDateString()],
            'medical_notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $this->injuryService->markRecovered(
            $injury,
            $request->recovered_at,
            $request->medical_notes
        );
        return redirect()->route('trainer.medical.show', $injury)
            ->with('success', $injury->player->user->name . ' u shënua si i shëruar.');
    }
}
