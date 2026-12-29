<nav class="sidebar" aria-label="Textbook exchange">
    <a href="?page={{ $account['role'] === 'admin' ? 'admin' : 'home' }}" aria-current="{{ in_array($page, ['home','admin']) ? 'page' : 'false' }}">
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
            @if($account['role'] === 'admin')
                <a href="?page=users" aria-current="{{ $page === 'users' ? 'page' : 'false' }}">
                    @include('partials.icon', ['icon' => 'user']) Users
                </a>
            @else
                <a href="?page=add" aria-current="{{ $page === 'add' ? 'page' : 'false' }}">
                    @include('partials.icon', ['icon' => 'square-plus']) Add
                </a>
            @endif
            @foreach(['activity' => ['Your activity', 'book'], 'saved' => ['Saved', 'regular-bookmark'], 'liked' => ['Liked', 'regular-heart']] as $item => $link)
                <a href="?page={{ $item }}" aria-current="{{ ($page === 'edit' ? 'activity' : $page) === $item ? 'page' : 'false' }}">
                    @include('partials.icon', ['icon' => $link[1]])
                    {{ $link[0] }}
                </a>
            @endforeach
        </div>
    </details>
</nav>
