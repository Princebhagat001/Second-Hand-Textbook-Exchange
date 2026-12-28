<div class="book-stats">
    <span>{{ number_format($book['likes']) }} {{ $book['likes'] == 1 ? 'like' : 'likes' }}</span>
    <span>{{ number_format($book['saves']) }} {{ $book['saves'] == 1 ? 'save' : 'saves' }}</span>
</div>
<div class="owner-actions">
    <a class="button" href="?page=edit&amp;id={{ $book['id'] }}">Update</a>
    <button type="button" class="remove-book" onclick="this.nextElementSibling.showModal()">Delete</button>
    <dialog aria-labelledby="delete-title-{{ $book['id'] }}">
        <h2 id="delete-title-{{ $book['id'] }}">Delete this listing?</h2>
        <p>“{{ $book['title'] }}” and its photos will be permanently deleted.</p>
        <form method="post" action="?page=delete&amp;id={{ $book['id'] }}">
            @include('partials.token')
            <button type="button" autofocus onclick="this.closest('dialog').close()">Cancel</button>
            <button type="submit" class="remove-book" name="confirm" value="delete">Delete listing</button>
        </form>
    </dialog>
</div>
