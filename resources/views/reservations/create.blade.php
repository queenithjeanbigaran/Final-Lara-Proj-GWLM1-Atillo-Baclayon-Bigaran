<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Reservations</span><h1>Add reservation</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="page-heading">
        <p class="eyebrow">MEMBER 3 · SHEINA MAE ATILLO</p>
        <h2>Add reservation</h2>
        <p class="module-muted">Choose a member and book, then set the reservation details.</p>
    </div>
    @include('member2.partials.flash')
    <div class="module-card">
        <form method="POST" action="{{ route('reservations.store') }}">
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
                            <option value="{{ $book->id }}" @selected(old('book_id') == $book->id)>{{ $book->title }} — {{ $book->author }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="module-field">
                    <label for="reservation_date">Reservation date *</label>
                    <input class="form-input" type="date" name="reservation_date" id="reservation_date" value="{{ old('reservation_date', now()->format('Y-m-d')) }}" required>
                </div>
                <div class="module-field">
                    <label for="expires_at">Expiration date</label>
                    <input class="form-input" type="date" name="expires_at" id="expires_at" value="{{ old('expires_at') }}">
                </div>
                <div class="module-field">
                    <label for="status">Status *</label>
                    <select class="form-input" name="status" id="status" required>
                        @foreach (['pending', 'approved', 'cancelled', 'fulfilled'] as $status)
                            <option value="{{ $status }}" @selected(old('status', 'pending') == $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="module-field full">
                    <label for="notes">Notes</label>
                    <textarea class="form-input" name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>
                </div>
            </div>
            <div class="module-footer">
                <a class="btn-secondary" href="{{ route('reservations.index') }}">Cancel</a>
                <button class="btn-primary" type="submit">Create reservation</button>
            </div>
        </form>
    </div>
</x-app-layout>
