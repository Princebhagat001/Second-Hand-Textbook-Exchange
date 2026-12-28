<div id="profile-menu" popover>
    <div class="profile-info">
        <span class="avatar">
            @include('partials.icon', ['icon' => 'user'])
        </span>
        <div>
            <strong>{{ $account['nickname'] }}</strong>
            <small>{{ $account['email'] }}</small>
        </div>
    </div>

    <a href="?page=account">
        @include('partials.icon', ['icon' => 'regular-circle-user'])
        My account
    </a>
    <a href="?page=settings">
        @include('partials.icon', ['icon' => 'gear'])
        Settings
    </a>
    <form method="post" action="?page=logout">
        @include('partials.token')
        <button type="submit">
            @include('partials.icon', ['icon' => 'right-from-bracket'])
            Log out
        </button>
    </form>
</div>
