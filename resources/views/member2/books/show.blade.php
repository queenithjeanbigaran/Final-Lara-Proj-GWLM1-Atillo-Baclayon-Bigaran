<x-app-layout>
    <x-slot name="header">
        <div class="header-title"><span class="eyebrow">ShelfWise / Catalog</span><h1>Book details</h1></div>
    </x-slot>
    @include('member2.partials.form-styles')
    <div class="module-card">
        <dl class="module-details">
            <div class="module-detail"><dt>Title</dt><dd>{{ $book->title }}</dd></div>
            <div class="module-detail"><dt>Author</dt><dd>{{ $book->author }}</dd></div>
            <div class="module-detail"><dt>ISBN</dt><dd>{{ $book->isbn ?: 'Not provided' }}</dd></div>
            <div class="module-detail"><dt>Category</dt><dd>{{ $book->category->name }}</dd></div>
            <div class="module-detail"><dt>Total copies</dt><dd>{{ $book->total_copies }}</dd></div>
            <div class="module-detail"><dt>Added</dt><dd>{{ $book->created_at->format('M j, Y') }}</dd></div>
        </dl>
        <div class="module-footer">
            <a class="btn-secondary" href="{{ route('books.index') }}">Back to books</a>
            <a class="btn-primary" href="{{ route('books.edit', $book) }}">Edit book</a>
        </div>
    </div>
</x-app-layout>
