@extends('layouts.main')

@section('content')
    <section class="settings">
        <h1>Settings</h1>
        @if($notice)
            <p role="status">{{ $notice }}</p>
        @endif

        <form method="post" action="?page=settings">
            @include('partials.token')
            <input type="hidden" name="action" value="profile">
            <h2>Profile</h2>
            @if($action === 'profile' && $error)
                <p role="alert">{{ $error }}</p>
            @endif

            <label for="nickname">Nickname</label>
            <input id="nickname" name="nickname" autocomplete="nickname" maxlength="40" value="{{ $nickname }}" required>

            <label for="email">Email address</label>
            <input type="email" id="email" name="email" autocomplete="email" maxlength="254" value="{{ $email }}" required>

            <button type="submit">Save profile</button>
        </form>

        <form method="post" action="?page=settings">
            @include('partials.token')
            <input type="hidden" name="action" value="password">
            <h2>Change password</h2>
            @if($action === 'password' && $error)
                <p role="alert">{{ $error }}</p>
            @endif

            <label for="current-password">Current password</label>
            <input type="password" id="current-password" name="current_password" autocomplete="current-password" required>

            <label for="new-password">New password</label>
            <small id="password-help">Use at least 12 characters, up to 72 bytes.</small>
            <input type="password" id="new-password" name="new_password" autocomplete="new-password"
                   aria-describedby="password-help" minlength="12" required>

            <button type="submit">Update password</button>
        </form>
    </section>
@endsection
