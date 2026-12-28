<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Borrowings</span><h1>Borrowing details</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="module-card">
        <dl class="module-details">
            <div class="module-detail"><dt>Library member</dt><dd>{{ $borrowing->libraryMember->full_name }}</dd></div>
            <div class="module-detail"><dt>Member code</dt><dd>{{ $borrowing->libraryMember->member_code }}</dd></div>
            <div class="module-detail"><dt>Book</dt><dd>{{ $borrowing->book->title }}</dd></div>
            <div class="module-detail"><dt>Borrow date</dt><dd>{{ $borrowing->borrowed_at->format('M j, Y') }}</dd></div>
            <div class="module-detail"><dt>Due date</dt><dd>{{ $borrowing->due_at->format('M j, Y') }}</dd></div>
            <div class="module-detail"><dt>Return date</dt><dd>{{ $borrowing->returned_at?->format('M j, Y') ?? 'Not yet returned' }}</dd></div>
            <div class="module-detail"><dt>Status</dt><dd>
                @if ($borrowing->status === 'returned')
                    Returned
                @elseif ($borrowing->due_at->isPast())
                    Overdue
                @else
                    Borrowed
                @endif
            </dd></div>
        </dl>
        <div class="module-footer">
            <a class="btn-secondary" href="{{ route('borrowings.index') }}">Back to borrowings</a>
            @if ($borrowing->status !== 'returned')
                <a class="btn-primary" href="{{ route('borrowings.edit', $borrowing) }}">Edit borrowing</a>
            @endif
        </div>
    </div>
</x-app-layout>
