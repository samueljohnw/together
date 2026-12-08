<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\ItemRead;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ItemRead>
 */
class ItemReadFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => Item::factory(),
            'user_id' => User::factory(),
            'last_read_message_id' => null,
        ];
    }

    /**
     * The member has read the message's item up to and including that message.
     */
    public function upTo(Message $message): static
    {
        return $this->state(fn (array $attributes) => [
            'item_id' => $message->item_id,
            'last_read_message_id' => $message->getKey(),
        ]);
    }
}
