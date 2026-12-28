@extends('layouts.main')

@section('content')
    <div class="workspace">
        @include('partials.sidebar')

        <section class="feed">
            <h1>{{ $title }}</h1>

            @if($page === 'add' || $page === 'edit')
                @include('books.add')
            @else
                @if($notice)
                    <p role="status">{{ $notice }}</p>
                @endif

                <div class="book-grid">
                    @forelse($books as $book)
                        @include('books.card', ['book' => $book])
                    @empty
                        <div class="empty-feed">
                            @if($page === 'home')
                                <p>No textbooks from other members yet.</p>
                            @elseif($page === 'activity')
                                <p>You haven’t listed any textbooks yet.</p>
                            @else
                                <p>You haven’t {{ $page }} any textbooks yet.</p>
                            @endif
                            @if($page === 'home' || $page === 'activity')
                                <a class="button" href="?page=add">
                                    @include('partials.icon', ['icon' => 'plus'])
                                    Add a textbook
                                </a>
                            @else
                                <a href="?page=home">Browse Home @include('partials.icon', ['icon' => 'arrow-right'])</a>
                            @endif
                        </div>
                    @endforelse
                </div>
            @endif
        </section>
    </div>
@endsection
