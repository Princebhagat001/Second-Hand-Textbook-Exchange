@extends('layouts.main')

@section('content')
    <section class="panel">
        <p class="label">{{ $account['role'] === 'admin' ? 'Administrator' : 'Member' }}</p>
        <h1>{{ $title }}</h1>
        <p>Signed in as {{ $account['email'] }}</p>
        @if($account['role'] === 'admin')
            <p><a href="?page=admin">Admin access →</a></p>
        @endif
        <a href="index.php">Return home →</a>
    </section>
@endsection
