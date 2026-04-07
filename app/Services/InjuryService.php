<?php

namespace App\Services;

use App\Models\Injury;

class InjuryService
{
    public function __construct(private NotificationService $notificationService) {}

    public function register(array $data): Injury
    {
        $injury = Injury::create($data);

        $injury->player->update(['health_status' => $data['status']]);

        if ($data['notify_admin'] ?? true) {
            $this->notificationService->sendToAdmins(
                type: 'injury_registered',
                source: 'trainer',
                title: $injury->player->user->name . ' — lëndim i regjistruar',
                body: $data['description'] ?? null,
            );
        }

        return $injury;
    }

    public function markRecovered(Injury $injury, string $recoveredAt, ?string $medicalNotes): void
    {
        $injury->update([
            'status'        => 'recovered',
            'recovered_at'  => $recoveredAt,
            'medical_notes' => $medicalNotes,
        ]);
        $injury->player->update(['health_status' => 'active']);
    }
}
