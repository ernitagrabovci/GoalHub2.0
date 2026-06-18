<?php

namespace App\Services;

use App\Models\Notification;

class NotificationService
{
    public function send(string $type, string $source, string $title, int $userId, ?string $body = null, ?string $link = null): void
    {
        Notification::create([
            'user_id'    => $userId,
            'type'       => $type,
            'source'     => $source,
            'title'      => $title,
            'body'       => $body,
            'link'       => $link,
            'created_at' => now(),
        ]);
    }

    public function sendToAdmins(string $type, string $source, string $title, ?string $body = null, ?string $link = null): void
    {
        \App\Models\User::where('role', 'administrator')->each(function ($admin) use ($type, $source, $title, $body, $link) {
            $this->send($type, $source, $title, $admin->id, $body, $link);
        });
    }
}
