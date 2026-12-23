<x-app-layout>
<x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Edit library member</span><h1>Edit library member</h1></div></x-slot>
@include('member2.partials.form-styles')
<div class="page-heading"><p class="eyebrow">MEMBER 2 · RUBIE JANE BACLAYON</p><h2>Edit library member</h2><p class="module-muted">Update this patron's contact and classification details.</p></div>
@include('member2.partials.flash')
<div class="module-card">
<form method="POST" action="{{ route('library-members.update', $member) }}">@csrf @method('PUT')
<div class="module-form">
<div class="module-field"><label for="member_code">Member code *</label><input class="form-input" id="member_code" name="member_code" maxlength="40" value="{{ old('member_code',$member->member_code ?? '') }}" required>@error('member_code')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="full_name">Full name *</label><input class="form-input" id="full_name" name="full_name" maxlength="150" value="{{ old('full_name',$member->full_name ?? '') }}" required>@error('full_name')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="email">Email address *</label><input class="form-input" id="email" name="email" type="email" value="{{ old('email',$member->email ?? '') }}" required>@error('email')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="contact_number">Contact number</label><input class="form-input" id="contact_number" name="contact_number" value="{{ old('contact_number',$member->contact_number ?? '') }}" maxlength="30">@error('contact_number')<p class="form-error">{{ $message }}</p>@enderror</div>
<div class="module-field"><label for="member_type_id">Member type *</label><select class="form-input" id="member_type_id" name="member_type_id" required><option value="">Choose member type</option>@foreach($types as $type)<option value="{{ $type->id }}" @selected(old('member_type_id',$member->member_type_id ?? '')==$type->id)>{{ $type->name }}</option>@endforeach</select>@error('member_type_id')<p class="form-error">{{ $message }}</p>@enderror</div>
</div>
<div class="module-footer"><a class="btn-secondary" href="{{ route('library-members.index') }}">Cancel</a><button class="btn-primary" type="submit">Save changes</button></div>
</form></div>
</x-app-layout>
