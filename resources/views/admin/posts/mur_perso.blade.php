@forelse($posts as $post)
    @include('admin.posts._card', ['cardClass' => 'publi', 'perso' => true])
@empty
    <p>No post</p>
@endforelse
