<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlayerCommunicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_cannot_message_another_player(): void
    {
        $player1 = User::factory()->create(['role' => 'player']);
        $player2 = User::factory()->create(['role' => 'player']);

        $this->actingAs($player1)
             ->post("/player/messages/{$player2->id}", ['body' => 'Alo'])
             ->assertForbidden();
    }

    public function test_player_can_view_message_list(): void
    {
        $player = User::factory()->create(['role' => 'player']);

        $this->actingAs($player)
             ->get('/player/messages')
             ->assertOk();
    }

    public function test_parent_cannot_message_another_parent(): void
    {
        $parent1 = User::factory()->create(['role' => 'parent']);
        $parent2 = User::factory()->create(['role' => 'parent']);

        $this->actingAs($parent1)
             ->post("/parent/messages/{$parent2->id}", ['body' => 'Test'])
             ->assertForbidden();
    }
}
