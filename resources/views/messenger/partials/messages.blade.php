<div class="media">
    <a class="pull-left" href="#">
        @if($message->user->profil)
            <img src="{{ asset("storage/profils/{$message->user->id}.png") }}" height="40" width="40"
                 alt="{{ $message->user->name }}" class="img-circle">
        @endif

    </a>
    <div class="media-body">
        <h5 class="media-heading">{{ $message->user->name }}</h5>
        <p>{{ $message->body }}</p>
        <div class="text-muted">
            <small>Posted {{ $message->created_at->diffForHumans() }}</small>
        </div>
    </div>
</div>