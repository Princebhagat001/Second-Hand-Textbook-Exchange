@extends('layouts.main')

@section('content')
    <section class="panel">
        <p class="label">{{ $account['role'] === 'admin' ? 'Administrator' : 'Member' }}</p>
        <h1>{{ $title }}</h1>
        <p>{{ $account['nickname'] }}</p>
        <p>Signed in as {{ $account['email'] }}</p>
        <p><a href="?page=settings">Edit settings @include('partials.icon', ['icon' => 'arrow-right'])</a></p>
        @if($account['role'] === 'admin')
            <p><a href="?page=admin">Admin access @include('partials.icon', ['icon' => 'arrow-right'])</a></p>
        @endif
        <a href="?page=home">Return home @include('partials.icon', ['icon' => 'arrow-right'])</a>
    </section>
@endsection
