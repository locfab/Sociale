@extends('layouts.app')
@section('content')
    <div class="container vertical-center">
        <div class="row">
            <h1 style="text-align: center">Mon Kotidien</h1>
            @forelse($posts as $post)
                @include('admin.posts._card', ['cardClass' => 'publi2', 'perso' => false])
            @empty
                <p>Kotidien vide</p>
            @endforelse
        </div>
    </div>
@endsection
