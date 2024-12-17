<?php

namespace Database\Factories;

use App\Models\Message;
use App\Models\User;
use App\Models\DiscussionThread;
use Illuminate\Database\Eloquent\Factories\Factory;

class MessageFactory extends Factory
{
    /**
     * The name of the model associated with this factory.
     *
     * @var string
     */
    protected $model = Message::class;

    /**
     * Define the default values for the model's attributes.
     *
     * @return array
     */
    public function definition(): array
    {
        return [
            'id_user' => User::factory(),
            'id_thread' => DiscussionThread::factory(),
            'content' => implode(" ", $this->faker->randomElements(['skibidi', 'ohio', 'rizz', 'gyatt', 'bop', 'aura', 'rizzler', 'sigma', 'goon', 'lock in', 'edge', 'cooked', 'is this real', 'goat', 'diddy', 'alpha', 'beta', 'demure', 'gooner'], 10, true)),
            'date' => $this->faker->date(),
        ];
    }
}
