{{-- Carte d'un post. Variables : $post, $cardClass (publi|publi2), $perso (bool : page "mes publications") --}}
@php
    $cardClass = $cardClass ?? 'publi2';
    $perso = $perso ?? false;
    $myLike = $post->likes->firstWhere('user_id', Auth::id());
    $counts = $post->likes->countBy('like');
@endphp
<div class="container" style="padding: 0;">
    <div class="row">
        @if($perso)
            {{ \App\Models\Post::VOIR[$post->voir] ?? '' }}
        @endif
        <div class="{{ $cardClass }}">
            @unless($perso)
                <a href="{{ route('admin.users.show', $post->user_id) }}"><h3><b>{{ $post->user?->name }}</b></h3></a>
            @endunless

            @if($post->type == \App\Models\Post::TYPE_PHOTO)
                <img src="{{ asset('storage/photos/'.$post->photo_id.'.png') }}" @if($perso) width="100%" @endif alt="photo">
            @elseif($post->type == \App\Models\Post::TYPE_VIDEO)
                <video controls src="{{ asset('storage/videos/'.$post->video_id.'.mp4') }}" @if($perso) width="100%" @endif>Ici la description alternative</video>
            @elseif($post->type == \App\Models\Post::TYPE_EVENT && $post->event)
                <p><b><u>{{ $post->event->title }}</u></b></p>
                <p>{{ $post->event->description }}</p>
                <p><i>{{ $post->event->date }}</i></p>
            @endif
            <br><br>
            <div class="row">
                <div class="col-md-7">
                    <form class="form-horizontal" role="form" method="POST" action="{{ route('admin.mur.store', $post->id) }}">
                        @csrf
                        <input type="text" name="comment" class="champ"/>
                        <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                    </form>
                </div>
                <div class="col-md-5">
                    @if(! $myLike)
                        <form class="form-horizontal" role="form" method="POST" action="{{ route('admin.mur.store', $post->id) }}">
                            @csrf
                            @foreach(\App\Models\Like::REACTIONS as $value => $emoji)
                                <button value="{{ $value }}" type="submit" class="btn btn-primary btn-sm" name="avis">{{ $counts[$value] ?? 0 }}<i class="em {{ $emoji }}"></i>@if($value === 6)<i class="em em-gun"></i>@endif</button>
                            @endforeach
                        </form>
                    @else
                        @foreach(\App\Models\Like::REACTIONS as $value => $emoji)
                            <div class="nonbtn {{ $myLike->like == $value ? 'selnonbtn-primary' : 'nonbtn-primary' }} nonbtn-sm">{{ $counts[$value] ?? 0 }}<i class="em {{ $emoji }}"></i>@if($value === 6)<i class="em em-gun"></i>@endif</div>
                        @endforeach
                    @endif
                    <form method="POST" action="{{ route('admin.likes.destroy', $post->id) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-warning btn-xs">reset</button>
                    </form>
                </div>
                @include('admin.mur.comments')
            </div>
        </div>
    </div>
</div>
