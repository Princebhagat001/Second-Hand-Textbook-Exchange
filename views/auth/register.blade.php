@extends('layouts.main')

@section('content')
    <section class="panel">
        <h1>Create an account</h1>
        <p>Join BookVerse to exchange second-hand textbooks.</p>

        <form method="post" action="?page=register">
            @include('partials.credentials')
            <button type="submit">Register</button>
        </form>

        <p>Already have an account? <a href="?page=login">Log in</a></p>
    </section>
@endsection
