<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Reservations</span><h1>Reservation details</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="module-card">
        <dl class="module-details">
            <div class="module-detail"><dt>Reservation ID</dt><dd>{{ $reservation->id }}</dd></div>
            <div class="module-detail"><dt>Library member</dt><dd>{{ $reservation->libraryMember->full_name }}</dd></div>
            <div class="module-detail"><dt>Member code</dt><dd>{{ $reservation->libraryMember->member_code }}</dd></div>
            <div class="module-detail"><dt>Book</dt><dd>{{ $reservation->book->title }}</dd></div>
            <div class="module-detail"><dt>Author</dt><dd>{{ $reservation->book->author }}</dd></div>
            <div class="module-detail"><dt>Reservation date</dt><dd>{{ $reservation->reservation_date->format('M j, Y') }}</dd></div>
            <div class="module-detail"><dt>Expiration date</dt><dd>{{ $reservation->expires_at?->format('M j, Y') ?? 'Not specified' }}</dd></div>
            <div class="module-detail"><dt>Status</dt><dd>{{ ucfirst($reservation->status) }}</dd></div>
            <div class="module-detail full"><dt>Notes</dt><dd>{{ $reservation->notes ?: 'No notes' }}</dd></div>
            <div class="module-detail"><dt>Created</dt><dd>{{ $reservation->created_at->format('M j, Y g:i A') }}</dd></div>
        </dl>
        <div class="module-footer">
            <a class="btn-secondary" href="{{ route('reservations.index') }}">Back to reservations</a>
            <a class="btn-primary" href="{{ route('reservations.edit', $reservation) }}">Edit reservation</a>
        </div>
    </div>
</x-app-layout>
