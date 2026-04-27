<?php

namespace App\Services;

use App\Models\Injury;

class InjuryService
{
    public function __construct(private NotificationService $notificationService) {}

    public function register(array $data): Injury
    {
        $injury = Injury::create($data);
        $injury->load('player.user', 'player.parents');

        $injury->player->update(['health_status' => $data['status']]);

        $playerName   = $injury->player->user->name;
        $statusLabels = ['injured' => 'I Lënduar', 'rehabilitation' => 'Rehabilitim'];
        $statusLabel  = $statusLabels[$data['status']] ?? $data['status'];

        $body = "Lloji: {$injury->injury_type}. Statusi: {$statusLabel}.";
        if ($injury->expected_return) {
            $body .= ' Kthim i pritshëm: ' . \Carbon\Carbon::parse($injury->expected_return)->format('d/m/Y') . '.';
        }

        // Njofto administratorin
        if ($data['notify_admin'] ?? true) {
            $this->notificationService->sendToAdmins(
                type: 'injury_registered',
                source: 'trainer',
                title: "{$playerName} — lëndim i regjistruar",
                body: $body,
            );
        }

        // Njofto lojtarin e lënduar
        $this->notificationService->send(
            type:   'injury_registered',
            source: 'trainer',
            title:  'Lëndim i regjistruar për ty',
            userId: $injury->player->user_id,
            body:   $body,
        );

        // Njofto prindërit e lojtarit
        foreach ($injury->player->parents as $parent) {
            $this->notificationService->send(
                type:   'injury_registered',
                source: 'trainer',
                title:  "{$playerName} — lëndim i regjistruar",
                userId: $parent->id,
                body:   $body,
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
