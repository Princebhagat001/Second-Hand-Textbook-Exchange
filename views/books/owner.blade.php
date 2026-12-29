<div class="book-stats">
    <span>{{ number_format($book['likes']) }} {{ $book['likes'] == 1 ? 'like' : 'likes' }}</span>
    <span>{{ number_format($book['saves']) }} {{ $book['saves'] == 1 ? 'save' : 'saves' }}</span>
</div>
@if($book['status'] !== 'published')
    <div class="moderation">
        <strong>{{ ['changes' => 'Changes requested', 'pending' => 'Awaiting approval', 'restricted' => 'Listing restricted'][$book['status']] }}</strong>
        <div>{{ $book['review_note'] }}</div>
    </div>
@endif
<div class="owner-actions">
    @if(in_array($book['status'], ['published','changes']))
        <a class="button" href="?page=edit&amp;id={{ $book['id'] }}">{{ $book['status'] === 'changes' ? 'Edit & resubmit' : 'Update' }}</a>
    @endif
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
