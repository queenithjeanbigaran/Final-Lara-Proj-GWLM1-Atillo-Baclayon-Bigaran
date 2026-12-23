<x-app-layout>
    <x-slot name="header">
        <div class="header-title"><span class="eyebrow">ShelfWise / Members</span><h1>Member details</h1></div>
    </x-slot>
    @include('member2.partials.form-styles')
    <div class="module-card">
        <dl class="module-details">
            <div class="module-detail"><dt>Full name</dt><dd>{{ $member->full_name }}</dd></div>
            <div class="module-detail"><dt>Member code</dt><dd>{{ $member->member_code }}</dd></div>
            <div class="module-detail"><dt>Email</dt><dd>{{ $member->email }}</dd></div>
            <div class="module-detail"><dt>Contact number</dt><dd>{{ $member->contact_number ?: 'Not provided' }}</dd></div>
            <div class="module-detail"><dt>Member type</dt><dd>{{ $member->memberType->name }}</dd></div>
            <div class="module-detail"><dt>Registered</dt><dd>{{ $member->created_at->format('M j, Y') }}</dd></div>
        </dl>
        <div class="module-footer">
            <a class="btn-secondary" href="{{ route('library-members.index') }}">Back to members</a>
            <a class="btn-primary" href="{{ route('library-members.edit', $member) }}">Edit member</a>
        </div>
    </div>
</x-app-layout>
