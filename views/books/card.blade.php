<article class="book-card">
    @if($book['image_files'] !== '[]')
        <div class="book-photos">
            @foreach(json_decode($book['image_files'], true) as $image)
                <a href="uploads/books/{{ rawurlencode($image) }}" target="_blank" rel="noopener">
                    <img src="uploads/books/{{ rawurlencode($image) }}" alt="Photo of {{ $book['title'] }}" loading="lazy">
                </a>
            @endforeach
        </div>
    @else
        <div class="cover" aria-hidden="true">
            <div class="book-spine">
                <span>{{ $book['title'] }}</span>
                <small>{{ $book['author'] }}</small>
            </div>
        </div>
    @endif
    <div class="book-info">
        <h2>{{ $book['title'] }}</h2>
        <p>{{ $book['author'] }}</p>
        <p class="book-meta">
            {{ $book['book_condition'] }} condition
            @if($book['cover'])
                · {{ $book['cover'] }}
            @endif
            @if($book['edition'] !== '')
                · {{ $book['edition'] }}
            @endif
        </p>
        @if($book['description'] !== null && $book['description'] !== '')
            <details class="book-description">
                <summary>Description</summary>
                <p>{{ $book['description'] }}</p>
            </details>
        @endif
    </div>
    @if($page === 'admin')
        @include('admin.controls')
    @endif
    @if($page === 'activity')
        @include('books.owner', ['book' => $book])
    @else
        <div class="book-actions">
            @foreach(['saved' => 'Save', 'liked' => 'Like'] as $kind => $action)
                <form method="post" action="?page={{ $page === 'admin' ? 'home' : $page }}">
                    @include('partials.token')
                    <input type="hidden" name="book_id" value="{{ $book['id'] }}">
                    <input type="hidden" name="kind" value="{{ $kind }}">
                    <input type="hidden" name="enabled" value="{{ $book[$kind] ? '0' : '1' }}">
                    <button type="submit" aria-pressed="{{ $book[$kind] ? 'true' : 'false' }}">
                        @include('partials.icon', ['icon' => ($book[$kind] ? '' : 'regular-') . ($kind === 'saved' ? 'bookmark' : 'heart')])
                        {{ $book[$kind] ? ucfirst($kind) : $action }}
                    </button>
                </form>
            @endforeach
        </div>
    @endif
</article>
