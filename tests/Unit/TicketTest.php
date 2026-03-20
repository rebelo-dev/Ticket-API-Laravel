<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_ticket()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/tickets', [
            'title' => 'My Ticket',
            'description' => 'Ticket description',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'title' => 'My Ticket',
                'description' => 'Ticket description',
                'user_id' => $user->id,
            ]);
    }

    public function test_user_can_only_see_own_tickets()
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        Ticket::factory()->create(['user_id' => $user->id]);
        Ticket::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/tickets');

        $response->assertStatus(200)
            ->assertJsonCount(1);
    }

    public function test_admin_can_see_all_tickets()
    {
        $admin = User::factory()->admin()->create();
        Ticket::factory()->count(3)->create();

        $response = $this->actingAs($admin, 'sanctum')->getJson('/api/tickets');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_admin_can_update_ticket_status()
    {
        $admin = User::factory()->admin()->create();
        $ticket = Ticket::factory()->create(['status' => 'open']);

        $response = $this->actingAs($admin, 'sanctum')->patchJson("/api/tickets/{$ticket->id}", [
            'status' => 'wip',
        ]);

        $response->assertStatus(200)
            ->assertJson(['status' => 'wip']);
    }
}
