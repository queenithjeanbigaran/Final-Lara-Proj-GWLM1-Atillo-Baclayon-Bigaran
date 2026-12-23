<x-app-layout>
<x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Edit book</span><h1>Edit book</h1></div></x-slot>
@include('member2.partials.form-styles')
<div class="page-heading"><p class="eyebrow">MEMBER 2 · RUBIE JANE BACLAYON</p><h2>Edit book</h2><p class="module-muted">Update the selected catalog record.</p></div>
@include('member2.partials.flash')
<div class="module-card">
<form method="POST" action="{{ route('books.update', $book) }}">@csrf @method('PUT')
<div class="module-form">
<div class="module-field"><label for="title">Book title *</label><input class="form-input" id="title" name="title" value="{{ old('title',$book->title ?? '') }}" maxlength="180" required>@error('title')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="author">Author *</label><input class="form-input" id="author" name="author" value="{{ old('author',$book->author ?? '') }}" maxlength="150" required>@error('author')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="isbn">ISBN</label><input class="form-input" id="isbn" name="isbn" value="{{ old('isbn',$book->isbn ?? '') }}" maxlength="20">@error('isbn')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="book_category_id">Category *</label><select class="form-input" id="book_category_id" name="book_category_id" required><option value="">Choose category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('book_category_id',$book->book_category_id ?? '')==$category->id)>{{ $category->name }}</option>@endforeach</select>@error('book_category_id')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="total_copies">Total copies *</label><input class="form-input" id="total_copies" name="total_copies" type="number" min="0" max="100000" value="{{ old('total_copies',$book->total_copies ?? 1) }}" required>@error('total_copies')<p class="form-error">{{ $message }}</p>@enderror</div>
</div>
<div class="module-footer"><a class="btn-secondary" href="{{ route('books.index') }}">Cancel</a><button class="btn-primary" type="submit">Save changes</button></div>
</form></div>
</x-app-layout>
