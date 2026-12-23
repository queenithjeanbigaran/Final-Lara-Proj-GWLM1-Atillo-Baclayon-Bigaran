<x-app-layout>
<x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Edit member type</span><h1>Edit member type</h1></div></x-slot>
@include('member2.partials.form-styles')
<div class="page-heading"><p class="eyebrow">MEMBER 2 · RUBIE JANE BACLAYON</p><h2>Edit member type</h2><p class="module-muted">Update the borrowing policy for this member type.</p></div>
@include('member2.partials.flash')
<div class="module-card">
<form method="POST" action="{{ route('member-types.update', $type) }}">@csrf @method('PUT')
<div class="module-form">
<div class="module-field"><label for="code">Type code *</label><input class="form-input" id="code" name="code" maxlength="30" value="{{ old('code',$type->code ?? '') }}" required>@error('code')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="name">Type name *</label><input class="form-input" id="name" name="name" maxlength="80" value="{{ old('name',$type->name ?? '') }}" required>@error('name')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="borrow_limit">Borrow limit *</label><input class="form-input" id="borrow_limit" name="borrow_limit" type="number" min="1" max="100" value="{{ old('borrow_limit',$type->borrow_limit ?? 3) }}" required>@error('borrow_limit')<p class="form-error">{{ $message }}</p>@enderror</div>
</div>
<div class="module-footer"><a class="btn-secondary" href="{{ route('member-types.index') }}">Cancel</a><button class="btn-primary" type="submit">Save changes</button></div>
</form></div>
</x-app-layout>
