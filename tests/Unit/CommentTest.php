<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Ticket;
use App\Models\Comment;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_comment_own_ticket()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/tickets/{$ticket->id}/comments", [
            'content' => 'My comment',
        ]);

        $response->assertStatus(201)
            ->assertJson(['content' => 'My comment', 'user_id' => $user->id]);
    }

    public function test_user_cannot_comment_other_ticket()
    {
        $user = User::factory()->create();
        $ticket = Ticket::factory()->create(); // belongs to someone else

        $response = $this->actingAs($user, 'sanctum')->postJson("/api/tickets/{$ticket->id}/comments", [
            'content' => 'Invalid comment',
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_comment_any_ticket()
    {
        $admin = User::factory()->admin()->create();
        $ticket = Ticket::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')->postJson("/api/tickets/{$ticket->id}/comments", [
            'content' => 'Admin comment',
        ]);

        $response->assertStatus(201)
            ->assertJson(['content' => 'Admin comment']);
    }

    public function test_admin_can_delete_comment()
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();

        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/comments/{$comment->id}");

        $response->assertStatus(200)
            ->assertJson(['message' => 'Deleted']);
    }
}
