<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Borrowings</span><h1>Add borrowing</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="page-heading">
        <p class="eyebrow">MEMBER 3 · SHEINA MAE ATILLO</p>
        <h2>Add borrowing</h2>
        <p class="module-muted">Choose a library member and a book, then set the loan dates.</p>
    </div>
    @include('member2.partials.flash')
    <div class="module-card">
        <form method="POST" action="{{ route('borrowings.store') }}">
            @csrf
            <div class="module-form">
                <div class="module-field">
                    <label for="library_member_id">Library member *</label>
                    <select class="form-input" name="library_member_id" id="library_member_id" required>
                        <option value="">Select a member</option>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" @selected(old('library_member_id') == $member->id)>{{ $member->full_name }} ({{ $member->member_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="module-field">
                    <label for="book_id">Book *</label>
                    <select class="form-input" name="book_id" id="book_id" required>
                        <option value="">Select a book</option>
                        @foreach ($books as $book)
                            <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>{{ $book->title }} ({{ max(0, $book->total_copies - $book->active_borrowings_count) }} available)</option>
                        @endforeach
                    </select>
                </div>
                <div class="module-field">
                    <label for="borrowed_at">Borrow date *</label>
                    <input class="form-input" type="date" name="borrowed_at" id="borrowed_at" value="{{ old('borrowed_at', now()->toDateString()) }}" required>
                </div>
                <div class="module-field">
                    <label for="due_at">Due date *</label>
                    <input class="form-input" type="date" name="due_at" id="due_at" value="{{ old('due_at') }}" required>
                </div>
            </div>
            <div class="module-footer">
                <a class="btn-secondary" href="{{ route('borrowings.index') }}">Cancel</a>
                <button class="btn-primary" type="submit">Create borrowing</button>
            </div>
        </form>
    </div>
</x-app-layout>
