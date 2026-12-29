<div class="moderation">
    <small>{{ $book['nickname'] }} · Member #{{ $book['owner_id'] }}</small>
    <strong>{{ ['published'=>'Published','changes'=>'Changes requested','pending'=>'Awaiting approval','restricted'=>'Restricted'][$book['status']] }}</strong>
    @if($book['review_note'])
        <div>{{ $book['review_note'] }}</div>
    @endif
    @if($book['status'] !== 'changes')
        <form method="post" action="?page=admin">
            @include('partials.token')
            <input type="hidden" name="id" value="{{ $book['id'] }}">
            <input type="hidden" name="revision" value="{{ $book['revision'] }}">
            @if($book['status'] === 'pending')
                <button formnovalidate name="action" value="approve">Approve & publish</button>
            @elseif($book['status'] === 'restricted')
                <button formnovalidate name="action" value="restore">Restore listing</button>
            @else
                <button formnovalidate name="action" value="restrict">Restrict listing</button>
            @endif
            <details>
                <summary>Request changes</summary>
                <label>What should the seller change?
                    <textarea name="reason" maxlength="500" required></textarea>
                </label>
                <button name="action" value="review">Send for review</button>
            </details>
        </form>
    @endif
</div>
