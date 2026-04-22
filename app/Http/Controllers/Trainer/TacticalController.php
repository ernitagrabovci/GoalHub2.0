<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\TacticalScene;
use Illuminate\Http\Request;

class TacticalController extends Controller
{
    private function ownScene(int $id): TacticalScene
    {
        return TacticalScene::where('id', $id)
            ->where('trainer_id', auth()->id())
            ->firstOrFail();
    }

    public function index()
    {
        $scenes = TacticalScene::where('trainer_id', auth()->id())
            ->latest()
            ->get();
        return view('trainer.tactical.index', compact('scenes'));
    }

    public function create()
    {
        return view('trainer.tactical.editor', ['scene' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string|max:300',
            'data'        => 'required|string',
            'thumbnail'   => 'nullable|string',
        ]);

        $scene = TacticalScene::create([
            'trainer_id'  => auth()->id(),
            'title'       => $request->title,
            'description' => $request->description,
            'data'        => $request->data,
            'thumbnail'   => $request->thumbnail,
            'is_shared'   => false,
        ]);

        return response()->json(['success' => true, 'id' => $scene->id]);
    }

    public function edit(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        return view('trainer.tactical.editor', ['scene' => $tacticalScene]);
    }

    public function update(Request $request, TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);

        $request->validate([
            'title'       => 'required|string|max:100',
            'description' => 'nullable|string|max:300',
            'data'        => 'required|string',
            'thumbnail'   => 'nullable|string',
        ]);

        $tacticalScene->update([
            'title'       => $request->title,
            'description' => $request->description,
            'data'        => $request->data,
            'thumbnail'   => $request->thumbnail,
        ]);

        return response()->json(['success' => true]);
    }

    public function show(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        return view('trainer.tactical.show', ['scene' => $tacticalScene]);
    }

    public function toggleShare(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        $tacticalScene->update(['is_shared' => !$tacticalScene->is_shared]);
        return back()->with('success', $tacticalScene->is_shared ? 'Skena u nda me lojtarët.' : 'Skena u fsheh nga lojtarët.');
    }

    public function destroy(TacticalScene $tacticalScene)
    {
        abort_unless($tacticalScene->trainer_id === auth()->id(), 403);
        $tacticalScene->delete();
        return redirect()->route('trainer.tactical.index')->with('success', 'Skena u fshi.');
    }
}
