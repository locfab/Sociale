@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <h1 style="text-align: center">Kronologie</h1>
            @forelse($posts as $post)
                @include('admin.posts._card', ['cardClass' => 'publi', 'perso' => true])
            @empty
                No Event
            @endforelse
        </div>
    </div>
@endsection
