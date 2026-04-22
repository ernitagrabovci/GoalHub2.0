<?php
namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trainer\StoreLibraryRequest;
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

        $items = $query->orderByDesc('created_at')->paginate(20);
        return view('trainer.academy.index', compact('items', 'counts'));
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
        return view('trainer.academy.create');
    }

    public function store(StoreLibraryRequest $request)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të shtojë materiale.');
        $data = $request->validated();
        $data['trainer_id'] = auth()->id();
        $data['is_shared']  = $request->boolean('is_shared');

        if ($request->hasFile('file')) {
            $ext = $request->file('file')->extension();
            $data['file_path'] = $request->file('file')->store('academy', 'public');
            $data['file_type'] = in_array($ext, ['mp4','gif','pdf']) ? $ext : null;
        }

        TrainingLibrary::create($data);
        return redirect()->route('trainer.academy.index')->with('success', 'Materiali u shtua.');
    }

    public function show(TrainingLibrary $academy)
    {
        return view('trainer.academy.show', compact('academy'));
    }

    public function edit(TrainingLibrary $academy)
    {
        abort_if($academy->trainer_id !== auth()->id(), 403);
        return view('trainer.academy.edit', compact('academy'));
    }

    public function update(Request $request, TrainingLibrary $academy)
    {
        abort_if(in_array(auth()->user()->role, ['assistant_trainer','technical_staff']), 403, 'Asistenti nuk mund të editojë materiale.');
        abort_if($academy->trainer_id !== auth()->id(), 403);
        $request->validate([
            'title'       => ['required', 'string', 'max:200'],
            'level'       => ['required', 'in:beginner,intermediate,advanced'],
            'category'    => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_shared'   => ['nullable', 'boolean'],
        ]);
        $academy->update([
            'title'       => $request->title,
            'level'       => $request->level,
            'category'    => $request->category,
            'description' => $request->description,
            'is_shared'   => $request->boolean('is_shared'),
        ]);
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
