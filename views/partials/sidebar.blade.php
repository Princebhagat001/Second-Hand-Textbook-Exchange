<nav class="sidebar" aria-label="Textbook exchange">
    <a href="?page=home" aria-current="{{ $page === 'home' ? 'page' : 'false' }}">
        @include('partials.icon', ['icon' => 'house'])
        Home
    </a>

    <details open>
        <summary>
            @include('partials.icon', ['icon' => 'regular-circle-user'])
            You
            @include('partials.icon', ['icon' => 'chevron-down'])
        </summary>
        <div class="subnav">
            @foreach(['add' => ['Add', 'square-plus'], 'activity' => ['Your activity', 'book'], 'saved' => ['Saved', 'regular-bookmark'], 'liked' => ['Liked', 'regular-heart']] as $item => $link)
                <a href="?page={{ $item }}" aria-current="{{ ($page === 'edit' ? 'activity' : $page) === $item ? 'page' : 'false' }}">
                    @include('partials.icon', ['icon' => $link[1]])
                    {{ $link[0] }}
                </a>
            @endforeach
        </div>
    </details>
</nav>
