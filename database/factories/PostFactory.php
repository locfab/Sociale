<?php

namespace Database\Factories;

use App\Models\Event;
use App\Models\Photo;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Post> */
class PostFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'photo_id' => 0,
            'video_id' => 0,
            'event_id' => 0,
            'type' => Post::TYPE_EVENT,
            'voir' => 2,
        ];
    }

    /** Post de type evenement (cree l'evenement associe). */
    public function event(): static
    {
        return $this->state(fn () => [
            'event_id' => Event::factory(),
            'type' => Post::TYPE_EVENT,
        ]);
    }

    /** Post de type photo (cree la ligne photo ; le fichier est gere par l'appelant). */
    public function photo(): static
    {
        return $this->state(fn () => [
            'photo_id' => Photo::factory(),
            'type' => Post::TYPE_PHOTO,
        ]);
    }

    public function visibility(int $voir): static
    {
        return $this->state(fn () => ['voir' => $voir]);
    }
}
