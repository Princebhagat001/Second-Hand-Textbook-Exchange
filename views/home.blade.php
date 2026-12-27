@extends('layouts.main')

@section('content')
    <section class="hero">
        <div>
            <p class="label">Second Hand Textbook Exchange</p>
            <h1>Give textbooks a second life.</h1>
            <p>Find second-hand textbooks you need and pass your old ones on to another reader.</p>
            <a class="button" href="?page={{ $signedIn ? 'account' : 'login' }}">
                {{ $signedIn ? 'My account' : 'BookVerse' }}
            </a>
        </div>

        <img
            src="assets/images/bookshop.png"
            width="640"
            height="480"
            alt="Bookshop shelves filled with books beside a display of sunflowers"
        >
    </section>
@endsection
