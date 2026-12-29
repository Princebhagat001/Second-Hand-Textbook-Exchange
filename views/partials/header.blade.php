<header>
    <nav class="wrap row" aria-label="Main">
        <a class="brand" href="index.php">BookVerse</a>

        @if($signedIn)
            @if($account['role'] === 'admin')
            <a class="create-link" href="?page=users">
                @include('partials.icon', ['icon' => 'user'])
                Users
            </a>
            @else
            <a class="create-link" href="?page=add">
                @include('partials.icon', ['icon' => 'plus'])
                Create
            </a>
            @endif
            <button type="button" class="avatar" popovertarget="profile-menu" aria-label="Profile menu">
                @include('partials.icon', ['icon' => 'user'])
            </button>
            @include('partials.profile')
        @else
            <a class="button" href="?page=login">Login</a>
        @endif
    </nav>
</header>
