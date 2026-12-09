@forelse($post->comments as $comment)
    <div style="border-bottom: solid 1px #ddd;">
        <div class="row" style="margin: 10px 0 10px 0;">
            <div class="col-md-9">
                {{ $comment->user?->name }}: {{ $comment->comment }}
            </div>
            <div class="col-md-3">
                @if(Auth::check() && $comment->user_id === Auth::id())
                    <form method="POST" action="{{ route('admin.comments.destroy', $comment->id) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-xs">supprimer</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@empty
    <div>Pas de kommentaire</div>
@endforelse
