<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Fine payments</span><h1>Record fine payment</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="page-heading">
        <p class="eyebrow">MEMBER 3 · SHEINA MAE ATILLO</p>
        <h2>Record fine payment</h2>
        <p class="module-muted">Choose an overdue borrowing and record the amount paid.</p>
    </div>
    @include('member2.partials.flash')
    @if ($borrowings->isEmpty())
        <div class="module-card module-empty">No overdue borrowing records are available for fine payment.</div>
    @else
        <div class="module-card">
            <form method="POST" action="{{ route('fine-payments.store') }}">
                @csrf
                <div class="module-form">
                    <div class="module-field full">
                        <label for="borrowing_id">Overdue borrowing *</label>
                        <select class="form-input" name="borrowing_id" id="borrowing_id" required>
                            <option value="">Select a borrowing record</option>
                            @foreach ($borrowings as $borrowing)
                                <option value="{{ $borrowing->id }}" @selected(old('borrowing_id') == $borrowing->id)>{{ $borrowing->libraryMember->full_name }} — {{ $borrowing->book->title }} — due {{ $borrowing->due_at->format('M j, Y') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="module-field">
                        <label for="amount_paid">Amount paid (₱) *</label>
                        <input class="form-input" type="number" name="amount_paid" id="amount_paid" value="{{ old('amount_paid', 0) }}" min="0" step="0.01" required>
                    </div>
                    <div class="module-field">
                        <label for="payment_date">Payment date</label>
                        <input class="form-input" type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', date('Y-m-d')) }}">
                    </div>
                    <div class="module-field">
                        <label for="payment_method">Payment method</label>
                        <select class="form-input" name="payment_method" id="payment_method">
                            <option value="">Select a method</option>
                            <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                            <option value="gcash" @selected(old('payment_method') === 'gcash')>GCash</option>
                            <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank transfer</option>
                            <option value="card" @selected(old('payment_method') === 'card')>Card</option>
                        </select>
                    </div>
                    <div class="module-field full">
                        <label for="notes">Notes</label>
                        <textarea class="form-input" name="notes" id="notes" rows="3">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <div class="module-footer">
                    <a class="btn-secondary" href="{{ route('fine-payments.index') }}">Cancel</a>
                    <button class="btn-primary" type="submit">Save payment</button>
                </div>
            </form>
        </div>
    @endif
</x-app-layout>
