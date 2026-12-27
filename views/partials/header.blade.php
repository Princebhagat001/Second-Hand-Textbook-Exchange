<header>
    <nav class="wrap row" aria-label="Main">
        <a class="brand" href="index.php">BookVerse</a>

        @if($signedIn)
            <a href="?page=account">My account</a>
            <form method="post" action="?page=logout">
                @include('partials.token')
                <button>Log out</button>
            </form>
        @else
            <a class="button" href="?page=login">Login</a>
        @endif
    </nav>
</header>
