<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('name')->get();

        return view('admin.users.index', compact('users'));
    }

    /** Publications visibles d'un utilisateur : publiques, et "amis" si je suis son ami. */
    public function show(Request $request, User $user): View
    {
        $visibilities = $user->isFriendWith($request->user()) ? [1, 2] : [2];

        $posts = $user->posts()
            ->whereIn('voir', $visibilities)
            ->with(['user', 'event', 'photo', 'video', 'likes', 'comments' => fn ($q) => $q->with('user')->latest()])
            ->latest()
            ->get();

        return view('admin.users.show', compact('posts'));
    }

    /** Suppression reservee aux super utilisateurs (middleware "super"). */
    public function destroy(User $user): RedirectResponse
    {
        if (! $user->isSuper()) {
            $user->delete();
        }

        return redirect()->route('admin.users.index');
    }
}
