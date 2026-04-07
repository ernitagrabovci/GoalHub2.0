<?php

namespace Tests\Unit;

use App\Models\Injury;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use App\Services\InjuryService;
use App\Services\NotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class InjuryServiceTest extends TestCase
{
    use RefreshDatabase;

    private InjuryService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $notifMock     = Mockery::mock(NotificationService::class);
        $notifMock->shouldReceive('sendToAdmins')->andReturn(null);
        $this->service = new InjuryService($notifMock);
    }

    private function makePlayer(): Player
    {
        $user = User::factory()->create(['role' => 'player']);
        $team = Team::factory()->create();
        return Player::factory()->create([
            'user_id'       => $user->id,
            'team_id'       => $team->id,
            'health_status' => 'active',
        ]);
    }

    public function test_register_injury_changes_player_health_status(): void
    {
        $player  = $this->makePlayer();

        $this->service->register([
            'player_id'        => $player->id,
            'injury_type'      => 'Shqyer muskul',
            'occurred_during'  => 'training',
            'injury_date'      => now()->toDateString(),
            'status'           => 'injured',
            'notify_admin'     => false,
        ]);

        $player->refresh();
        $this->assertEquals('injured', $player->health_status);
    }

    public function test_register_creates_injury_record(): void
    {
        $player  = $this->makePlayer();

        $this->service->register([
            'player_id'       => $player->id,
            'injury_type'     => 'Frakturë',
            'occurred_during' => 'match',
            'injury_date'     => now()->toDateString(),
            'status'          => 'injured',
            'notify_admin'    => false,
        ]);

        $this->assertDatabaseHas('injuries', [
            'player_id'   => $player->id,
            'injury_type' => 'Frakturë',
            'status'      => 'injured',
        ]);
    }

    public function test_mark_recovered_sets_player_active(): void
    {
        $player  = $this->makePlayer();

        $injury = Injury::factory()->create([
            'player_id'       => $player->id,
            'injury_type'     => 'Shqyer muskul',
            'occurred_during' => 'training',
            'injury_date'     => now()->toDateString(),
            'status'          => 'injured',
        ]);

        $player->update(['health_status' => 'injured']);

        $this->service->markRecovered($injury);

        $player->refresh();
        $this->assertEquals('active', $player->health_status);
        $this->assertEquals('recovered', $injury->fresh()->status);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
