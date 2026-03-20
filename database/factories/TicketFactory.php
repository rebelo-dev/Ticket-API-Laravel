<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Ticket;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition()
    {
        return [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'status' => 'open',
            'user_id' => User::factory(), // creates a user automatically
        ];
    }

    public function withStatus($status)
    {
        return $this->state(fn() => ['status' => $status]);
    }
}
