<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\View\View;

class UsersController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    public function show(User $user): View
    {
        $posts = $user->posts()
            ->where('voir', 2)
            ->with(['user', 'event', 'photo', 'video', 'likes', 'comments' => fn ($q) => $q->with('user')->latest()])
            ->latest()
            ->get();

        return view('users.show', compact('posts'));
    }
}
