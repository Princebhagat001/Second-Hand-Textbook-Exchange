<form class="add-book" method="post" enctype="multipart/form-data"
      action="{{ $editing ? '?page=edit&id=' . $book['id'] : '?page=add' }}">
    @include('partials.token')
    @if($editing)
        <input type="hidden" name="revision" value="{{ $book['revision'] }}">
        @if($book['status'] === 'changes')
            <p><strong>Changes requested</strong> · {{ $book['review_note'] }}</p>
        @endif
    @endif

    @if($error)
        <p role="alert">{{ $error }}</p>
    @endif

    <div class="book-fields">
        <div>
            <label for="title">Book title</label>
            <input id="title" name="title" maxlength="180" value="{{ $book['title'] }}" required>
        </div>
        <div>
            <label for="author">Author</label>
            <input id="author" name="author" maxlength="120" value="{{ $book['author'] }}" required>
        </div>
    </div>

    <div class="book-fields">
        <div>
            <label for="edition">Edition (optional)</label>
            <input id="edition" name="edition" maxlength="60" value="{{ $book['edition'] }}">
        </div>
        <div>
            <label for="condition">Condition</label>
            <select name="condition" id="condition" required>
                @foreach($conditions as $condition)
                    <option {{ $book['book_condition'] === $condition ? 'selected' : '' }}>{{ $condition }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="cover">Cover</label>
            <select name="cover" id="cover" required>
                <option value="">Select cover</option>
                @foreach($covers as $cover)
                    <option {{ $book['cover'] === $cover ? 'selected' : '' }}>{{ $cover }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <label for="description">Description (optional)</label>
    <textarea id="description" name="description" rows="4" maxlength="2000"
              placeholder="Share useful details, such as notes, wear or missing pages.">{{ $book['description'] }}</textarea>

    <label for="images">Book photos (optional)</label>
    <small id="photo-help">Up to 3 images. PNG, JPG or JPEG, 2 MB each. The first photo is the cover.</small>

    @if($images)
        <div class="existing-photos">
            @foreach($images as $image)
                <label>
                    <img src="uploads/books/{{ rawurlencode($image) }}" alt="Existing book photo">
                    <input type="checkbox" name="remove[{{ $image }}]" value="1"> Remove
                </label>
            @endforeach
        </div>
    @endif

    <input type="file" id="images" name="images[]" accept=".png,.jpg,.jpeg" multiple aria-describedby="photo-help">
    <button type="submit">{{ $editing ? ($book['status'] === 'changes' ? 'Resubmit for approval' : 'Save changes') : 'Publish listing' }}</button>
    <a href="?page={{ $editing ? 'activity' : 'home' }}">Cancel</a>
</form>
