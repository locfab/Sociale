<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MurController extends Controller
{
    /** Fil d'actualite : posts publics de tous + posts "amis" de mes amis. */
    public function index(Request $request): View
    {
        $friendIds = $request->user()->getFriends()->pluck('id');

        $posts = Post::query()
            ->where(function ($q) use ($friendIds) {
                $q->where('voir', 2)
                    ->orWhere(fn ($q) => $q->where('voir', 1)->whereIn('user_id', $friendIds));
            })
            ->with(['user', 'event', 'photo', 'video', 'likes', 'comments' => fn ($q) => $q->with('user')->latest()])
            ->latest()
            ->get();

        return view('admin.mur.index', compact('posts'));
    }

    /** Ajoute une reaction (avis) ou un commentaire sur un post. */
    public function store(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'avis' => ['nullable', Rule::in(array_keys(Like::REACTIONS))],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        if (! empty($data['avis'])) {
            Like::updateOrCreate(
                ['post_id' => $post->id, 'user_id' => $request->user()->id],
                ['like' => $data['avis']],
            );
        } elseif (! empty($data['comment'])) {
            Comment::create([
                'comment' => $data['comment'],
                'post_id' => $post->id,
                'user_id' => $request->user()->id,
            ]);
        }

        return back();
    }
}
