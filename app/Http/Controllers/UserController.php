<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function edit(Request $request): View
    {
        return view('user.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->name = $request->validated('name');

        if ($request->hasFile('profil')) {
            $request->file('profil')->storeAs('profils', "{$user->id}.png", 'public');
            $user->profil = true;
        }
        if ($request->hasFile('couverture')) {
            $request->file('couverture')->storeAs('couverture', "{$user->id}.png", 'public');
            $user->couverture = true;
        }
        $user->save();

        return redirect('/about')->with('message', 'profil modifié');
    }

    public function show(Request $request): View
    {
        $user = $request->user();
        $posts = $user->posts()
            ->with(['user', 'event', 'photo', 'video', 'likes', 'comments' => fn ($q) => $q->with('user')->latest()])
            ->latest()
            ->get();

        return view('user.show', compact('user', 'posts'));
    }
}
