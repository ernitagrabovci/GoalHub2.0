<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role, 'is_active' => true]);
    }

    /* ─── Guest redirect ─── */

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/trainer/dashboard')->assertRedirect('/login');
        $this->get('/player/dashboard')->assertRedirect('/login');
        $this->get('/parent/dashboard')->assertRedirect('/login');
        $this->get('/finance/dashboard')->assertRedirect('/login');
    }

    /* ─── Role isolation ─── */

    public function test_admin_cannot_access_trainer_routes(): void
    {
        $this->actingAs($this->user('administrator'))
             ->get('/trainer/dashboard')
             ->assertForbidden();
    }

    public function test_trainer_cannot_access_admin_routes(): void
    {
        $this->actingAs($this->user('trainer'))
             ->get('/admin/dashboard')
             ->assertForbidden();
    }

    public function test_player_cannot_access_admin_routes(): void
    {
        $this->actingAs($this->user('player'))
             ->get('/admin/dashboard')
             ->assertForbidden();
    }

    public function test_player_cannot_access_trainer_routes(): void
    {
        $this->actingAs($this->user('player'))
             ->get('/trainer/dashboard')
             ->assertForbidden();
    }

    public function test_parent_cannot_access_finance_routes(): void
    {
        $this->actingAs($this->user('parent'))
             ->get('/finance/dashboard')
             ->assertForbidden();
    }

    public function test_financier_cannot_access_player_routes(): void
    {
        $this->actingAs($this->user('financier'))
             ->get('/player/dashboard')
             ->assertForbidden();
    }

    /* ─── Correct access ─── */

    public function test_admin_can_access_admin_dashboard(): void
    {
        $this->actingAs($this->user('administrator'))
             ->get('/admin/dashboard')
             ->assertOk();
    }

    public function test_trainer_can_access_trainer_dashboard(): void
    {
        $this->actingAs($this->user('trainer'))
             ->get('/trainer/dashboard')
             ->assertOk();
    }

    public function test_financier_can_access_finance_dashboard(): void
    {
        $this->actingAs($this->user('financier'))
             ->get('/finance/dashboard')
             ->assertOk();
    }

    public function test_parent_can_access_parent_dashboard(): void
    {
        $this->actingAs($this->user('parent'))
             ->get('/parent/dashboard')
             ->assertOk();
    }
}
