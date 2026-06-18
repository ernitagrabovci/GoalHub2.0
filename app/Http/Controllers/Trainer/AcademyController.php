<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\StoreLibraryRequest;
use App\Models\Notification;
use App\Models\Team;
use App\Models\TrainingLibrary;
use Illuminate\Http\Request;

class AcademyController extends Controller
{
    public function index(Request $request)
    {
        $query = TrainingLibrary::with('trainer')
            ->where(fn($q) => $q->where('trainer_id', auth()->id())->orWhere('is_shared', true))
            ->when($request->level, fn($q) => $q->where('level', $request->level))
            ->when($request->category, fn($q) => $q->where('category', $request->category))
            ->when($request->search, fn($q) => $q->where('title', 'like', '%'.$request->search.'%'));

        $counts = [
            'beginner'     => TrainingLibrary::where('level', 'beginner')->count(),
            'intermediate' => TrainingLibrary::where('level', 'intermediate')->count(),
            'advanced'     => TrainingLibrary::where('level', 'advanced')->count(),
            'mine'         => TrainingLibrary::where('trainer_id', auth()->id())->count(),
        ];

        $categories = TrainingLibrary::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $items = $query->orderByDesc('created_at')->paginate(20);
        return view('trainer.academy.index', compact('items', 'counts', 'categories'));
    }

    public function videos()
    {
        return view('trainer.academy.videos');
    }

    public function sessions()
    {
        return view('trainer.academy.sessions');
    }

    public function create()
    {
        $categories = TrainingLibrary::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $teams = Team::where('trainer_id', auth()->id())->get();

        return view('trainer.academy.create', compact('categories', 'teams'));
    }

    public function store(StoreLibraryRequest $request)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të shtojë materiale.');
        $data = $request->validated();
        $data['trainer_id']     = auth()->id();
        $data['shared_team_id'] = $request->filled('shared_team_id') ? $request->shared_team_id : null;
        $data['is_shared']      = $data['shared_team_id'] ? true : false;

        if ($request->hasFile('file')) {
            $ext = $request->file('file')->extension();
            $data['file_path'] = $request->file('file')->store('academy', 'public');
            $data['file_type'] = in_array($ext, ['mp4','gif','pdf']) ? $ext : null;
        }

        $material = TrainingLibrary::create($data);

        if ($data['shared_team_id']) {
            $team = Team::with('players')->find($data['shared_team_id']);
            foreach ($team->players as $player) {
                Notification::create([
                    'user_id'    => $player->user_id,
                    'type'       => 'academy_material',
                    'source'     => 'trainer',
                    'title'      => 'Material i ri në librari: ' . $material->title,
                    'body'       => 'Trajneri shtoi material të ri për ekipin ' . $team->name . '.',
                    'link'       => route('player.academy.show', $material->id),
                    'created_at' => now(),
                ]);
            }
        }

        return redirect()->route('trainer.academy.index')->with('success', 'Materiali u shtua.');
    }

    public function show(TrainingLibrary $academy)
    {
        return view('trainer.academy.show', compact('academy'));
    }

    public function edit(TrainingLibrary $academy)
    {
        abort_if($academy->trainer_id !== auth()->id(), 403);
        $categories = TrainingLibrary::whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        $teams = Team::where('trainer_id', auth()->id())->get();
        return view('trainer.academy.edit', compact('academy', 'categories', 'teams'));
    }

    public function update(Request $request, TrainingLibrary $academy)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të editojë materiale.');
        abort_if($academy->trainer_id !== auth()->id(), 403);
        $request->validate([
            'title'          => ['required', 'string', 'max:200'],
            'level'          => ['required', 'in:beginner,intermediate,advanced'],
            'category'       => ['nullable', 'string', 'max:100'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'shared_team_id' => ['nullable', 'exists:teams,id'],
        ]);
        $sharedTeamId    = $request->filled('shared_team_id') ? $request->shared_team_id : null;
        $oldSharedTeamId = $academy->shared_team_id;

        $academy->update([
            'title'          => $request->title,
            'level'          => $request->level,
            'category'       => $request->category,
            'description'    => $request->description,
            'shared_team_id' => $sharedTeamId,
            'is_shared'      => (bool) $sharedTeamId,
        ]);

        // Send notifications when sharing to a new team (or switching teams)
        if ($sharedTeamId && $sharedTeamId != $oldSharedTeamId) {
            $team = Team::with('players')->find($sharedTeamId);
            foreach ($team->players as $player) {
                Notification::create([
                    'user_id'    => $player->user_id,
                    'type'       => 'academy_material',
                    'source'     => 'trainer',
                    'title'      => 'Material i ri në librari: ' . $academy->title,
                    'body'       => 'Trajneri ndau material trajnimi për ekipin ' . $team->name . '.',
                    'link'       => route('player.academy.show', $academy->id),
                    'created_at' => now(),
                ]);
            }
        }

        return redirect()->route('trainer.academy.show', $academy)->with('success', 'Materiali u përditësua.');
    }

    public function destroy(TrainingLibrary $academy)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të fshijë materiale.');
        abort_if($academy->trainer_id !== auth()->id(), 403);
        $academy->delete();
        return redirect()->route('trainer.academy.index')->with('success', 'Materiali u fshi.');
    }
}
