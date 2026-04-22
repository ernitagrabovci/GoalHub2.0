<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Season;
use App\Models\TrainingField;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClubController extends Controller
{
    public function profili()
    {
        $club = Club::with('trainingFields')->first();
        return view('admin.club.profili', compact('club'));
    }

    public function sezoni()
    {
        $club                 = Club::with(['seasons' => fn($q) => $q->orderByDesc('start_date')])->first();
        $season               = $club?->seasons()->where('is_active', true)->first();
        $availableCompetitions = \App\Models\Competition::where('is_active', true)->orderBy('name')->get();
        return view('admin.club.sezoni', compact('club', 'season', 'availableCompetitions'));
    }

    public function fushat()
    {
        $club = Club::with('trainingFields')->first();
        return view('admin.club.fushat', compact('club'));
    }

    // kept for backward-compat redirect
    public function edit()
    {
        return redirect()->route('admin.club.profili');
    }

    public function update(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'abbreviation'  => ['nullable', 'string', 'max:10'],
            'address'       => ['nullable', 'string', 'max:255'],
            'city'          => ['nullable', 'string', 'max:100'],
            'country'       => ['nullable', 'string', 'max:100'],
            'phone'         => ['nullable', 'string', 'max:50'],
            'email'         => ['nullable', 'email'],
            'website'       => ['nullable', 'url'],
            'founded_year'  => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'federation'    => ['nullable', 'string', 'max:100'],
            'category'      => ['nullable', 'string', 'max:100'],
            'license_number'=> ['nullable', 'string', 'max:50'],
            'color_primary' => ['nullable', 'string', 'max:7'],
            'color_secondary'=>['nullable', 'string', 'max:7'],
            'color_accent'  => ['nullable', 'string', 'max:7'],
            'facebook'      => ['nullable', 'url'],
            'instagram'     => ['nullable', 'url'],
            'youtube'       => ['nullable', 'url'],
            'twitter'       => ['nullable', 'url'],
            'description'   => ['nullable', 'string'],
            'logo'          => ['nullable', 'image', 'max:2048'],
        ]);

        $club = Club::first();
        $data = $request->except('logo', '_token', '_method');

        if ($request->hasFile('logo')) {
            if ($club->logo) Storage::disk('public')->delete($club->logo);
            $data['logo'] = $request->file('logo')->store('club', 'public');
        }

        $club->update($data);

        return back()->with('success', 'Profili i klubit u përditësua.')->with('tab', 'profili');
    }

    // ── Seasons ───────────────────────────────────────────────────────────

    public function storeSeason(Request $request)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'start_date'   => ['required', 'date'],
            'end_date'     => ['required', 'date', 'after:start_date'],
            'competitions' => ['nullable', 'array'],
        ]);

        $club = Club::first();

        Season::create([
            'club_id'      => $club->id,
            'name'         => $request->name,
            'start_date'   => $request->start_date,
            'end_date'     => $request->end_date,
            'is_active'    => false,
            'competitions' => $request->competitions ?? [],
        ]);

        return back()->with('success', 'Sezoni u krijua.')->with('tab', 'sezoni');
    }

    public function activateSeason(Season $season)
    {
        $club = Club::first();
        $club->seasons()->update(['is_active' => false]);
        $season->update(['is_active' => true]);

        return back()->with('success', "Sezoni \"{$season->name}\" u aktivizua.")->with('tab', 'sezoni');
    }

    public function destroySeason(Season $season)
    {
        if ($season->is_active) {
            return back()->with('error', 'Nuk mund të fshihet sezoni aktiv.')->with('tab', 'sezoni');
        }
        $season->delete();

        return back()->with('success', 'Sezoni u fshi.')->with('tab', 'sezoni');
    }

    // ── Training Fields ───────────────────────────────────────────────────

    public function storeField(Request $request)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'type'         => ['required', 'in:artificial,natural,indoor'],
            'status'       => ['required', 'in:active,inactive,maintenance'],
            'address'      => ['nullable', 'string', 'max:255'],
            'capacity'     => ['nullable', 'integer', 'min:0'],
            'dimensions'   => ['nullable', 'string', 'max:50'],
            'has_lighting' => ['boolean'],
            'locker_rooms' => ['nullable', 'integer', 'min:0'],
            'notes'        => ['nullable', 'string'],
        ]);

        $club = Club::first();
        $field = TrainingField::create([
            'club_id'      => $club->id,
            'name'         => $request->name,
            'type'         => $request->type,
            'status'       => $request->status,
            'address'      => $request->address,
            'capacity'     => $request->capacity,
            'dimensions'   => $request->dimensions,
            'has_lighting' => $request->boolean('has_lighting'),
            'locker_rooms' => $request->locker_rooms,
            'availability' => $this->parseAvailability($request),
            'notes'        => $request->notes,
        ]);

        return redirect()->route('admin.club.fushat', ['field' => $field->id])->with('success', 'Fusha u shtua.');
    }

    public function updateField(Request $request, TrainingField $field)
    {
        $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'type'         => ['required', 'in:artificial,natural,indoor'],
            'status'       => ['required', 'in:active,inactive,maintenance'],
            'address'      => ['nullable', 'string', 'max:255'],
            'capacity'     => ['nullable', 'integer', 'min:0'],
            'dimensions'   => ['nullable', 'string', 'max:50'],
            'has_lighting' => ['boolean'],
            'locker_rooms' => ['nullable', 'integer', 'min:0'],
            'notes'        => ['nullable', 'string'],
        ]);

        $field->update([
            'name'         => $request->name,
            'type'         => $request->type,
            'status'       => $request->status,
            'address'      => $request->address,
            'capacity'     => $request->capacity,
            'dimensions'   => $request->dimensions,
            'has_lighting' => $request->boolean('has_lighting'),
            'locker_rooms' => $request->locker_rooms,
            'availability' => $this->parseAvailability($request),
            'notes'        => $request->notes,
        ]);

        return back()->with('success', 'Fusha u përditësua.');
    }

    private function parseAvailability(Request $request): array
    {
        $days = ['e_hene','e_marte','e_merkure','e_enjte','e_premte','e_shtune','e_diele'];
        $schedule = [];
        foreach ($days as $day) {
            $schedule[$day] = [
                'open'  => (bool) $request->input("avail_{$day}_open"),
                'from'  => $request->input("avail_{$day}_from", '07:00'),
                'to'    => $request->input("avail_{$day}_to",   '22:00'),
            ];
        }
        return $schedule;
    }

    public function destroyField(TrainingField $field)
    {
        $field->delete();

        return back()->with('success', 'Fusha u fshi.')->with('tab', 'fushat');
    }
}
