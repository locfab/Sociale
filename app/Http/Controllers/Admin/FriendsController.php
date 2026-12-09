<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Friendship;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FriendsController extends Controller
{
    /** Mes relations (toutes les demandes, quel que soit leur statut). */
    public function index(Request $request): View
    {
        $me = $request->user();
        $users = $me->getAllFriendships()->map(
            fn ($friendship) => User::findOrFail(
                $friendship->sender_id === $me->id ? $friendship->recipient_id : $friendship->sender_id
            )
        );

        return view('admin.friends.index', compact('users'));
    }

    /** Envoie une demande d'ami. */
    public function store(Request $request, User $user): RedirectResponse
    {
        $request->user()->befriend($user);

        return redirect()->route('admin.friends.index');
    }

    /** Accepte / refuse / bloque une relation. */
    public function update(Request $request, int $friends, int $status): RedirectResponse
    {
        $me = $request->user();
        $friendship = $this->myFriendship($me, $friends);
        $user = User::findOrFail($friendship->sender_id === $me->id ? $friendship->recipient_id : $friendship->sender_id);

        match ($status) {
            Friendship::BLOCKED => $me->blockFriend($user),
            Friendship::ACCEPTED => $me->acceptFriendRequest($user),
            Friendship::DENIED => $me->denyFriendRequest($user),
            default => abort(422),
        };

        return redirect()->route('admin.friends.index');
    }

    /** Supprime une relation (ami, demande, blocage). */
    public function destroy(Request $request, int $friend): RedirectResponse
    {
        $this->myFriendship($request->user(), $friend)->delete();

        return redirect()->route('admin.friends.index');
    }

    private function myFriendship(User $me, int $id): Friendship
    {
        $friendship = Friendship::findOrFail($id);
        abort_unless(
            $friendship->sender_id === $me->id || $friendship->recipient_id === $me->id,
            403
        );

        return $friendship;
    }
}
