<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SocialeTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_reachable(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin/mur')->assertRedirect('/login');
        $this->get('/messages')->assertRedirect('/login');
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create(['email' => 'demo@example.com']);

        $this->post('/login', ['email' => 'demo@example.com', 'password' => 'password'])
            ->assertRedirect('/home');
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_user_can_register(): void
    {
        $this->post('/register', [
            'name' => 'Nouveau',
            'email' => 'nouveau@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/home');

        $this->assertDatabaseHas('users', ['email' => 'nouveau@example.com', 'type' => 0]);
    }

    public function test_wall_shows_public_posts_but_hides_private_ones(): void
    {
        $viewer = User::factory()->create();
        $author = User::factory()->create(['name' => 'Auteur Visible']);
        Post::factory()->event()->visibility(2)->for($author)->create();
        Post::factory()->event()->visibility(0)->for($author)->create();

        $response = $this->actingAs($viewer)->get('/admin/mur');

        $response->assertOk()->assertSee('Auteur Visible');
        $this->assertSame(1, substr_count($response->getContent(), 'Auteur Visible</b>'));
    }

    public function test_friend_only_posts_are_visible_to_friends(): void
    {
        $viewer = User::factory()->create();
        $friend = User::factory()->create(['name' => 'Ami Proche']);
        $stranger = User::factory()->create(['name' => 'Inconnu Total']);
        Post::factory()->event()->visibility(1)->for($friend)->create();
        Post::factory()->event()->visibility(1)->for($stranger)->create();
        $viewer->befriend($friend);
        $friend->acceptFriendRequest($viewer);

        $this->actingAs($viewer)->get('/admin/mur')
            ->assertSee('Ami Proche')
            ->assertDontSee('Inconnu Total');
    }

    public function test_user_can_create_event_post_like_and_comment(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/events', [
            'title' => 'Soiree test',
            'description' => 'Une description',
            'date' => '2030-01-01 20:00:00',
            'voir' => 2,
        ])->assertRedirect('/about');

        $post = Post::where('user_id', $user->id)->firstOrFail();
        $this->assertSame(Post::TYPE_EVENT, $post->type);

        $this->actingAs($user)->post("/admin/mur/{$post->id}", ['avis' => 3])->assertRedirect();
        $this->assertDatabaseHas('likes', ['post_id' => $post->id, 'user_id' => $user->id, 'like' => 3]);

        $this->actingAs($user)->post("/admin/mur/{$post->id}", ['comment' => 'Bravo'])->assertRedirect();
        $this->assertDatabaseHas('comments', ['post_id' => $post->id, 'comment' => 'Bravo']);

        $this->actingAs($user)->get('/admin/posts')->assertOk()->assertSee('Soiree test')->assertSee('Bravo');

        $this->actingAs($user)->delete("/admin/likes/{$post->id}")->assertRedirect();
        $this->assertSame(0, Like::count());
    }

    public function test_user_cannot_delete_someone_elses_comment(): void
    {
        $comment = Comment::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($other)->delete("/admin/comments/{$comment->id}")->assertForbidden();
        $this->assertDatabaseCount('comments', 1);
    }

    public function test_user_can_upload_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/photos', [
            'picture' => UploadedFile::fake()->image('p.jpg'),
            'voir' => 2,
        ])->assertRedirect('/about');

        $post = Post::where('type', Post::TYPE_PHOTO)->firstOrFail();
        Storage::disk('public')->assertExists("photos/{$post->photo_id}.png");
    }

    public function test_user_can_send_message_and_reply(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $this->actingAs($alice)->post('/messages', [
            'subject' => 'Coucou',
            'message' => 'Premier message',
            'recipients' => [$bob->id],
        ])->assertRedirect('messages');

        $thread = Thread::firstOrFail();
        $this->actingAs($bob)->get('/messages')->assertOk()->assertSee('Coucou');
        $this->actingAs($bob)->get("/messages/{$thread->id}")->assertOk()->assertSee('Premier message');

        $this->actingAs($bob)->put("/messages/{$thread->id}", ['message' => 'Reponse de Bob'])
            ->assertRedirect("messages/{$thread->id}");
        $this->actingAs($alice)->get("/messages/{$thread->id}")->assertSee('Reponse de Bob');
    }

    public function test_non_participant_cannot_read_thread(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $intruder = User::factory()->create();
        $this->actingAs($alice)->post('/messages', ['subject' => 'Secret', 'message' => 'Prive', 'recipients' => [$bob->id]]);
        $thread = Thread::firstOrFail();

        $this->actingAs($intruder)->get("/messages/{$thread->id}")->assertRedirect('messages');
    }

    public function test_super_middleware_protects_user_deletion(): void
    {
        $victim = User::factory()->create();
        $normal = User::factory()->create();
        $super = User::factory()->super()->create();

        $this->actingAs($normal)->delete("/admin/users/{$victim->id}")->assertRedirect('/');
        $this->assertModelExists($victim);

        $this->actingAs($super)->delete("/admin/users/{$victim->id}")->assertRedirect('/admin/users');
        $this->assertModelMissing($victim);
    }

    public function test_friend_request_flow(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();

        $this->actingAs($alice)->post("/admin/friends/{$bob->id}")->assertRedirect('/admin/friends');
        $this->assertTrue($bob->hasFriendRequestFrom($alice));

        $friendship = $bob->getFriendship($alice);
        $this->actingAs($bob)->put("/admin/friends/{$friendship->id}/1")->assertRedirect('/admin/friends');
        $this->assertTrue($alice->isFriendWith($bob));

        $this->actingAs($alice)->get('/admin/friends')->assertOk();
        $this->actingAs($alice)->get('/admin/users')->assertOk();
    }
}
