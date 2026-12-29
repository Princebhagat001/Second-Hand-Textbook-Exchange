@extends('layouts.main')

@section('content')
<div class="workspace">
    @include('partials.sidebar')
    <section class="feed">
        <h1>{{ $title }}</h1>
        @if($notice)
            <p role="status">{{ $notice }}</p>
        @endif
        @if($page === 'admin')
            <p>Home · {{ count($books) }} listings · {{ count(array_filter($books, fn($row) => $row['status'] === 'pending')) }} awaiting approval</p>
            <div class="book-grid">
                @forelse($books as $book)
                    @include('books.card', ['book' => $book])
                @empty
                    <p>No textbooks yet.</p>
                @endforelse
            </div>
        @elseif($page === 'users')
            <p>Total users · {{ count($users) }}</p>
            @forelse($users as $member)
                <article class="admin-row">
                    <div>
                        <strong>{{ $member['nickname'] }}</strong> · #{{ $member['id'] }}
                        <div>{{ $member['email'] }}</div>
                        @if($member['until_time'])
                            <strong>Restricted until {{ $member['until_time'] }} UTC</strong>
                        @else
                            <small>Active</small>
                        @endif
                    </div>
                    <div class="owner-actions">
                        @if(!$member['until_time'])
                            <form method="post">
                                @include('partials.token')
                                <input type="hidden" name="id" value="{{ $member['id'] }}">
                                <button name="action" value="block">Restrict 24h</button>
                            </form>
                        @endif
                        <button type="button" class="remove-book" onclick="this.nextElementSibling.showModal()">Delete</button>
                        <dialog aria-label="Confirm account deletion">
                            <h2>Delete {{ $member['nickname'] }}?</h2>
                            <p>{{ $member['email'] }} and all their listings and photos will be permanently removed.</p>
                            <form method="post">
                                @include('partials.token')
                                <input type="hidden" name="id" value="{{ $member['id'] }}">
                                <input type="hidden" name="action" value="delete">
                                <button type="button" autofocus onclick="this.closest('dialog').close()">Cancel</button>
                                <button class="remove-book" name="confirm" value="delete">Delete permanently</button>
                            </form>
                        </dialog>
                    </div>
                </article>
            @empty
                <p>No registered members yet.</p>
            @endforelse
        @else
            @forelse($events as $event)
                <article class="admin-row">
                    <div>
                        <strong>{{ Moderation::ACTIONS[$event['action_name']] }}</strong>
                        <div>{{ $event['target'] }}</div>
                        <small>{{ $event['reason'] }}</small>
                    </div>
                    <small>{{ $event['acted_at'] }} UTC</small>
                </article>
            @empty
                <p>No moderation actions yet.</p>
            @endforelse
        @endif
    </section>
</div>
@endsection
