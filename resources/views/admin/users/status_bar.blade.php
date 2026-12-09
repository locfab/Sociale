@php($me = Auth::user())
<div>
    @if($me->isFriendWith($user))
        <form method="POST" action="{{ route('admin.friends.destroy', $me->getFriendship($user)->id) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-warning btn-xs">Unfriend</button>
        </form>
    @elseif($me->hasFriendRequestFrom($user))
        <form method="POST" action="{{ route('admin.friends.update', [$me->getFriendship($user)->id, \App\Models\Friendship::ACCEPTED]) }}">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-primary btn-xs">Accept Friend Request</button>
        </form>
    @elseif($user->hasFriendRequestFrom($me))
        <form method="POST" action="{{ route('admin.friends.destroy', $me->getFriendship($user)->id) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-warning btn-xs">Unrequest</button>
        </form>
    @elseif($user->hasBlocked($me))
        {{-- bloque par l'autre : rien a afficher --}}
    @elseif($me->hasBlocked($user))
        <form method="POST" action="{{ route('admin.friends.destroy', $me->getFriendship($user)->id) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-warning btn-xs">Unblock</button>
        </form>
    @else
        <form method="POST" action="{{ route('admin.friends.store', $user->id) }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-xs">Friend Demand</button>
        </form>
    @endif
</div>
