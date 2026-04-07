<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->addIndex('players',            ['team_id', 'health_status']);
        $this->addIndex('trainings',          ['team_id', 'scheduled_at']);
        $this->addIndex('training_attendance',['player_id', 'status']);
        $this->addIndex('notifications',      ['user_id', 'is_read']);
        $this->addIndex('messages',           ['receiver_id', 'is_read']);
    }

    public function down(): void
    {
        $this->dropIdx('players',            ['team_id', 'health_status']);
        $this->dropIdx('trainings',          ['team_id', 'scheduled_at']);
        $this->dropIdx('training_attendance',['player_id', 'status']);
        $this->dropIdx('notifications',      ['user_id', 'is_read']);
        $this->dropIdx('messages',           ['receiver_id', 'is_read']);
    }

    private function addIndex(string $table, array $cols): void
    {
        $name = $table . '_' . implode('_', $cols) . '_index';
        try {
            Schema::table($table, fn($t) => $t->index($cols, $name));
        } catch (\Exception) {
            // index already exists — skip
        }
    }

    private function dropIdx(string $table, array $cols): void
    {
        $name = $table . '_' . implode('_', $cols) . '_index';
        try {
            Schema::table($table, fn($t) => $t->dropIndex($name));
        } catch (\Exception) {
            // index does not exist — skip
        }
    }
};
