<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\StoreTrainingRequest;
use App\Http\Requests\Trainer\UpdateTrainingRequest;
use App\Models\Notification;
use App\Models\Team;
use App\Models\Training;
use App\Models\TrainingField;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TrainingController extends Controller
{
    public function __construct(private AttendanceService $attendanceService) {}

    private function trainerTeam(): Team
    {
        $user = auth()->user();
        if (in_array($user->role, ['assistant_trainer', 'technical_staff'])) {
            return Team::findOrFail($user->team_id);
        }
        return Team::where('trainer_id', $user->id)->firstOrFail();
    }

    public function index()
    {
        $team      = $this->trainerTeam();
        $trainings = Training::where('team_id', $team->id)
            ->withCount([
                'attendances',
                'attendances as present_count'           => fn($q) => $q->where('status', 'present'),
                'attendances as reported_absences_count' => fn($q) => $q->where('status', 'absent')->whereNotNull('reason'),
            ])
            ->orderByDesc('scheduled_at')
            ->paginate(20);
        return view('trainer.trainings.index', compact('trainings', 'team'));
    }

    public function create()
    {
        $team   = $this->trainerTeam();
        $fields = TrainingField::where('status', 'active')->orderBy('name')->get();
        return view('trainer.trainings.create', compact('team', 'fields'));
    }

    public function fieldAvailability(Request $request)
    {
        $date     = $request->date;
        $hour     = $request->hour;
        $minute   = $request->minute;
        $duration = (int) $request->duration;

        if (!$date || $hour === null || $minute === null || !$duration) {
            return response()->json([]);
        }

        $start = Carbon::createFromFormat('Y-m-d H:i', $date . ' ' . str_pad($hour, 2, '0', STR_PAD_LEFT) . ':' . str_pad($minute, 2, '0', STR_PAD_LEFT));
        $end   = $start->copy()->addMinutes($duration);

        $dayMap = [0=>'e_diele',1=>'e_hene',2=>'e_marte',3=>'e_merkure',4=>'e_enjte',5=>'e_premte',6=>'e_shtune'];
        $dayKey = $dayMap[$start->dayOfWeek];

        $fields = TrainingField::where('status', 'active')->orderBy('name')->get();

        $result = $fields->map(function ($field) use ($start, $end, $dayKey) {
            $avail = $field->availability[$dayKey] ?? null;

            if (!$avail || !($avail['open'] ?? false)) {
                return ['id'=>$field->id,'name'=>$field->name,'status'=>'closed','reason'=>'Mbyllur këtë ditë'];
            }

            $from = Carbon::createFromFormat('Y-m-d H:i', $start->format('Y-m-d').' '.$avail['from']);
            $to   = Carbon::createFromFormat('Y-m-d H:i', $start->format('Y-m-d').' '.$avail['to']);

            if ($start->lt($from) || $end->gt($to)) {
                return ['id'=>$field->id,'name'=>$field->name,'status'=>'closed','reason'=>'Orari: '.$avail['from'].'–'.$avail['to']];
            }

            $busy = Training::where('training_field_id', $field->id)
                ->where('scheduled_at', '<', $end)
                ->whereRaw('DATE_ADD(scheduled_at, INTERVAL duration_minutes MINUTE) > ?', [$start])
                ->exists();

            if ($busy) {
                return ['id'=>$field->id,'name'=>$field->name,'status'=>'busy','reason'=>'E zënë në këtë orë'];
            }

            return ['id'=>$field->id,'name'=>$field->name,'status'=>'available','reason'=>null];
        });

        return response()->json($result);
    }

    public function store(StoreTrainingRequest $request)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të shtojë stërvitje.');
        $team     = $this->trainerTeam();
        $training = Training::create([
            ...$request->validated(),
            'team_id'    => $team->id,
            'trainer_id' => auth()->id(),
        ]);
        $this->attendanceService->initializeForTraining($training);

        $when = \Carbon\Carbon::parse($training->scheduled_at)->format('d/m/Y H:i');
        $team->players->each(function ($player) use ($training, $when) {
            Notification::create([
                'user_id' => $player->user_id,
                'type'    => 'training_scheduled',
                'source'  => 'trainer',
                'title'   => 'Stërvitje e re e planifikuar',
                'body'    => "Stërvitja e radhës: {$when}" . ($training->field ? " · {$training->field}" : '') . ". Lloji: {$training->type}.",
                'link'    => route('player.trainings.show', $training->id),
            ]);
        });

        return redirect()->route('trainer.trainings.show', $training)->with('success', 'Stërvitja u shtua.');
    }

    public function show(Training $training)
    {
        $this->authorizeTeam($training->team_id);
        $training->load(['attendances.player.user', 'team']);
        return view('trainer.trainings.show', compact('training'));
    }

    public function edit(Training $training)
    {
        $this->authorizeTeam($training->team_id);
        return view('trainer.trainings.edit', compact('training'));
    }

    public function update(UpdateTrainingRequest $request, Training $training)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të editojë stërvitje.');
        $this->authorizeTeam($training->team_id);
        $data = $request->validated();
        if ($training->attendance_finalized) {
            unset($data['scheduled_at']);
        }
        $training->update($data);
        return redirect()->route('trainer.trainings.show', $training)->with('success', 'Stërvitja u përditësua.');
    }

    public function destroy(Training $training)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të fshijë stërvitje.');
        $this->authorizeTeam($training->team_id);
        $training->delete();
        return redirect()->route('trainer.trainings.index')->with('success', 'Stërvitja u fshi.');
    }

    public function attendance(Training $training)
    {
        $this->authorizeTeam($training->team_id);
        $training->load(['attendances.player.user', 'team']);
        return view('trainer.trainings.attendance', compact('training'));
    }

    public function saveAttendance(\Illuminate\Http\Request $request, Training $training)
    {
        $this->authorizeTeam($training->team_id);
        foreach ($request->attendance ?? [] as $playerId => $data) {
            $this->attendanceService->confirmAttendance(
                $training->id, $playerId,
                $data['status'] ?? 'unconfirmed',
                $data['reason'] ?? null
            );
        }
        $training->update(['attendance_finalized' => true]);
        return redirect()->route('trainer.trainings.show', $training)->with('success', 'Prezenca u ruajt me sukses.');
    }

    public function updateAttendance(\Illuminate\Http\Request $request, Training $training)
    {
        $this->authorizeTeam($training->team_id);
        foreach ($request->attendance ?? [] as $playerId => $data) {
            $this->attendanceService->confirmAttendance(
                $training->id, $playerId,
                $data['status'] ?? 'unconfirmed',
                $data['reason'] ?? null
            );
        }
        return redirect()->route('trainer.trainings.show', $training)->with('success', 'Prezenca u përditësua.');
    }

    private function authorizeTeam(int $teamId): void
    {
        $team = $this->trainerTeam();
        abort_if($team->id !== $teamId, 403);
    }
}
