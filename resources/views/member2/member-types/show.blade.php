<x-app-layout>
    <x-slot name="header">
        <div class="header-title"><span class="eyebrow">ShelfWise / Members</span><h1>Member type details</h1></div>
    </x-slot>
    @include('member2.partials.form-styles')
    <div class="module-card">
        <dl class="module-details">
            <div class="module-detail"><dt>Type name</dt><dd>{{ $type->name }}</dd></div>
            <div class="module-detail"><dt>Type code</dt><dd>{{ $type->code }}</dd></div>
            <div class="module-detail"><dt>Borrow limit</dt><dd>{{ $type->borrow_limit }}</dd></div>
            <div class="module-detail"><dt>Members assigned</dt><dd>{{ $type->members_count }}</dd></div>
        </dl>
        <div class="module-footer">
            <a class="btn-secondary" href="{{ route('member-types.index') }}">Back to member types</a>
            <a class="btn-primary" href="{{ route('member-types.edit', $type) }}">Edit member type</a>
        </div>
    </div>
</x-app-layout>
