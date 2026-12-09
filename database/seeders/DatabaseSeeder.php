<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Event;
use App\Models\Like;
use App\Models\Photo;
use App\Models\Post;
use App\Models\User;
use Cmgmyr\Messenger\Models\Message;
use Cmgmyr\Messenger\Models\Participant;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Jeu de donnees de demonstration (100 % fictif). Idempotent : ne fait rien
 * si le compte admin de demo existe deja.
 * Mot de passe de tous les comptes : "password".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (User::where('email', 'admin@example.com')->exists()) {
            $this->command?->info('Donnees de demo deja presentes, rien a faire.');

            return;
        }

        $admin = User::factory()->super()->create(['name' => 'Admin', 'email' => 'admin@example.com']);
        $alice = User::factory()->create(['name' => 'Alice', 'email' => 'alice@example.com']);
        $bob = User::factory()->create(['name' => 'Bob', 'email' => 'bob@example.com']);
        $carla = User::factory()->create(['name' => 'Carla', 'email' => 'carla@example.com']);

        // Amities : alice <-> bob acceptee, carla -> alice en attente, admin -> bob en attente
        $alice->befriend($bob);
        $bob->acceptFriendRequest($alice);
        $carla->befriend($alice);
        $admin->befriend($bob);

        // Posts photo (images de demo generees) : public, amis, prive
        $this->photoPost($alice, 2, [70, 130, 180]);
        $this->photoPost($alice, 1, [220, 120, 80]);
        $this->photoPost($bob, 2, [90, 170, 100]);
        $this->photoPost($carla, 0, [150, 90, 160]);

        // Posts evenement
        $event = Post::factory()->event()->visibility(2)->for($bob)->create();
        Post::factory()->event()->visibility(1)->for($alice)->create();

        // Reactions et commentaires
        $wallPost = Post::where('user_id', $alice->id)->where('voir', 2)->first();
        Like::create(['like' => 3, 'post_id' => $wallPost->id, 'user_id' => $bob->id]);
        Comment::create(['comment' => 'Super photo !', 'post_id' => $wallPost->id, 'user_id' => $bob->id]);
        Like::create(['like' => 1, 'post_id' => $event->id, 'user_id' => $alice->id]);
        Comment::create(['comment' => 'On y sera.', 'post_id' => $event->id, 'user_id' => $alice->id]);

        // Une conversation alice -> bob
        $thread = Thread::create(['subject' => 'Bienvenue sur K-Sos']);
        Message::create(['thread_id' => $thread->id, 'user_id' => $alice->id, 'body' => 'Salut Bob, bienvenue !']);
        Participant::create(['thread_id' => $thread->id, 'user_id' => $alice->id, 'last_read' => now()]);
        $thread->addParticipant([$bob->id]);
    }

    /** Cree une photo (PNG uni genere avec GD) + le post associe. */
    private function photoPost(User $user, int $voir, array $rgb): Post
    {
        $photo = Photo::create();

        $img = imagecreatetruecolor(640, 400);
        imagefill($img, 0, 0, imagecolorallocate($img, ...$rgb));
        ob_start();
        imagepng($img);
        Storage::disk('public')->put("photos/{$photo->id}.png", ob_get_clean());

        return Post::factory()->state([
            'photo_id' => $photo->id,
            'type' => Post::TYPE_PHOTO,
            'voir' => $voir,
        ])->for($user)->create();
    }
}
