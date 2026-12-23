<x-app-layout>
    <x-slot name="header">
        <div class="header-title"><span class="eyebrow">ShelfWise / Catalog</span><h1>Category details</h1></div>
    </x-slot>
    @include('member2.partials.form-styles')
    <div class="module-card">
        <dl class="module-details">
            <div class="module-detail"><dt>Category</dt><dd>{{ $category->name }}</dd></div>
            <div class="module-detail"><dt>Books assigned</dt><dd>{{ $category->books_count }}</dd></div>
            <div class="module-detail"><dt>Created</dt><dd>{{ $category->created_at->format('M j, Y') }}</dd></div>
        </dl>
        <div class="module-footer">
            <a class="btn-secondary" href="{{ route('book-categories.index') }}">Back to categories</a>
            <a class="btn-primary" href="{{ route('book-categories.edit', $category) }}">Edit category</a>
        </div>
    </div>
</x-app-layout>
