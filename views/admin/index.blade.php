@extends('layouts.main')

@section('content')
    <section class="panel">
        <p class="label">Administrator</p>
        <h1>{{ $title }}</h1>
        <p>Signed in as {{ $account['email'] }}</p>
        <a href="?page=account">My account @include('partials.icon', ['icon' => 'arrow-right'])</a>
    </section>
@endsection
