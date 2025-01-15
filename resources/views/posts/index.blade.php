<h1>Posts</h1>
<ul>
    @foreach($posts as $post)
        <li>
            <a href="{{ route('posts.edit', $post) }}">
                Edit {{ $post->title }} <b>[WITH ERROR]</b>
            </a>
            <br />
            <a href="{{ route('posts.edit-alternative', $post) }}">
                Edit {{ $post->title }} <b>[WITHOUT ERROR]</b>
            </a>
        </li>
    @endforeach
</ul>
