<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    /** Mes publications. */
    public function index(Request $request): View
    {
        $posts = $request->user()->posts()
            ->with(['user', 'event', 'photo', 'video', 'likes', 'comments' => fn ($q) => $q->with('user')->latest()])
            ->latest()
            ->get();

        return view('admin.posts.index', compact('posts'));
    }
}
