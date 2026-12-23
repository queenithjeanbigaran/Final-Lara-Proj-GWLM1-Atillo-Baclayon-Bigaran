<x-app-layout>
<x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Add book category</span><h1>Add book category</h1></div></x-slot>
@include('member2.partials.form-styles')
<div class="page-heading"><p class="eyebrow">MEMBER 2 · RUBIE JANE BACLAYON</p><h2>Add book category</h2><p class="module-muted">Create a category for grouping catalog titles.</p></div>
@include('member2.partials.flash')
<div class="module-card">
<form method="POST" action="{{ route('book-categories.store') }}">@csrf
<div class="module-form">
<div class="module-field full"><label for="name">Category name *</label><input class="form-input" id="name" name="name" maxlength="100" value="{{ old('name', $category->name ?? '') }}" required>@error('name')<p class="form-error">{{ $message }}</p>@enderror</div>
</div>
<div class="module-footer"><a class="btn-secondary" href="{{ route('book-categories.index') }}">Cancel</a><button class="btn-primary" type="submit">Create record</button></div>
</form></div>
</x-app-layout>
