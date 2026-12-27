@extends('layouts.main')

@section('content')
    <section class="panel">
        <h1>Log in</h1>

        @if($notice)
            <p role="status">{{ $notice }}</p>
        @endif

        <form method="post" action="?page=login">
            @include('partials.credentials')
            <button type="submit">Log in</button>
        </form>

        <p>New to BookVerse? <a href="?page=register">Register</a></p>
    </section>
@endsection
