<?php

namespace Tests\Unit;

use App\Models\MembershipFee;
use App\Models\Player;
use App\Models\Team;
use App\Models\User;
use App\Services\FeeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeeServiceTest extends TestCase
{
    use RefreshDatabase;

    private FeeService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new FeeService();
    }

    private function makePlayer(): Player
    {
        $user = User::factory()->create(['role' => 'player']);
        $team = Team::factory()->create();
        return Player::factory()->create(['user_id' => $user->id, 'team_id' => $team->id]);
    }

    public function test_register_payment_cash(): void
    {
        $player = $this->makePlayer();
        $fee    = MembershipFee::factory()->create([
            'player_id' => $player->id,
            'status'    => 'unpaid',
        ]);

        $this->service->registerPayment($fee, [
            'method'         => 'cash',
            'invoice_number' => 'INV-001',
        ]);

        $fee->refresh();

        $this->assertEquals('paid', $fee->status);
        $this->assertNotNull($fee->paid_at);
        $this->assertEquals('cash', $fee->payment_method);
        $this->assertEquals('INV-001', $fee->invoice_number);
        $this->assertNull($fee->transaction_number);
        $this->assertNull($fee->authorization_number);
    }

    public function test_register_payment_bank_transfer(): void
    {
        $player = $this->makePlayer();
        $fee    = MembershipFee::factory()->create([
            'player_id' => $player->id,
            'status'    => 'delayed',
        ]);

        $this->service->registerPayment($fee, [
            'method'             => 'bank_transfer',
            'transaction_number' => 'TXN-2024-001',
        ]);

        $fee->refresh();

        $this->assertEquals('paid', $fee->status);
        $this->assertEquals('bank_transfer', $fee->payment_method);
        $this->assertEquals('TXN-2024-001', $fee->transaction_number);
    }

    public function test_update_statuses_marks_delayed(): void
    {
        $player = $this->makePlayer();

        $fee = MembershipFee::factory()->create([
            'player_id' => $player->id,
            'status'    => 'unpaid',
            'due_date'  => now()->subDays(10)->toDateString(),
        ]);

        $this->service->updateStatuses();

        $fee->refresh();
        $this->assertEquals('delayed', $fee->status);
    }

    public function test_update_statuses_marks_critical(): void
    {
        $player = $this->makePlayer();

        $fee = MembershipFee::factory()->create([
            'player_id' => $player->id,
            'status'    => 'unpaid',
            'due_date'  => now()->subDays(45)->toDateString(),
        ]);

        $this->service->updateStatuses();

        $fee->refresh();
        $this->assertEquals('critical', $fee->status);
    }

    public function test_update_statuses_does_not_change_paid(): void
    {
        $player = $this->makePlayer();

        $fee = MembershipFee::factory()->create([
            'player_id' => $player->id,
            'status'    => 'paid',
            'due_date'  => now()->subDays(45)->toDateString(),
        ]);

        $this->service->updateStatuses();

        $fee->refresh();
        $this->assertEquals('paid', $fee->status);
    }
}
