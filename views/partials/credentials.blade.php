@include('partials.token')

@if($error)
    <p role="alert">{{ $error }}</p>
@endif

@if($registering)
    <label for="nickname">Nickname</label>
    <input id="nickname" name="nickname" autocomplete="nickname" maxlength="40" value="{{ $nickname }}" required>
@endif

<label for="email">Email address</label>
<input
    id="email"
    name="email"
    type="email"
    autocomplete="username"
    maxlength="254"
    value="{{ $email }}"
    required
>

<label for="password">Password</label>
@if($registering)
    <small id="password-help">Use at least 12 characters, up to 72 bytes.</small>
@endif
<input
    id="password"
    name="password"
    type="password"
    autocomplete="{{ $registering ? 'new-password' : 'current-password' }}"
    @if($registering)
        aria-describedby="password-help"
        minlength="12"
    @endif
    required
>
