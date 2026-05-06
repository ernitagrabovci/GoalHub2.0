<?php

namespace App\Services;

use App\Models\Training;
use App\Models\TrainingAttendance;

class AttendanceService
{
    public function initializeForTraining(Training $training): void
    {
        $training->team->players()->whereHas('user', fn($u) => $u->where('is_active', true))->get()->each(function ($player) use ($training) {
            TrainingAttendance::firstOrCreate([
                'training_id' => $training->id,
                'player_id'   => $player->id,
            ], ['status' => 'unconfirmed']);
        });
    }

    public function confirmAttendance(int $trainingId, int $playerId, string $status, ?string $reason = null): TrainingAttendance
    {
        $attendance = TrainingAttendance::where('training_id', $trainingId)
            ->where('player_id', $playerId)
            ->firstOrFail();

        $attendance->update([
            'status'       => $status,
            'reason'       => $reason,
            'confirmed_at' => now(),
        ]);

        return $attendance;
    }
}
