<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Fine payments</span><h1>Edit fine payment</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="page-heading">
        <p class="eyebrow">MEMBER 3 · SHEINA MAE ATILLO</p>
        <h2>Edit fine payment</h2>
        <p class="module-muted">Update payment details for this borrowing.</p>
    </div>
    @include('member2.partials.flash')
    <div class="module-card">
        <dl class="module-details">
            <div class="module-detail"><dt>Member</dt><dd>{{ $finePayment->borrowing->libraryMember->full_name }}</dd></div>
            <div class="module-detail"><dt>Book</dt><dd>{{ $finePayment->borrowing->book->title }}</dd></div>
            <div class="module-detail"><dt>Fine amount</dt><dd>₱{{ number_format($finePayment->fine_amount, 2) }}</dd></div>
        </dl>
    </div>
    <div class="module-card" style="margin-top: 16px;">
        <form method="POST" action="{{ route('fine-payments.update', $finePayment) }}">
            @csrf
            @method('PUT')
            <div class="module-form">
                <div class="module-field">
                    <label for="amount_paid">Amount paid (₱) *</label>
                    <input class="form-input" type="number" name="amount_paid" id="amount_paid" value="{{ old('amount_paid', $finePayment->amount_paid) }}" min="0" step="0.01" required>
                </div>
                <div class="module-field">
                    <label for="payment_date">Payment date</label>
                    <input class="form-input" type="date" name="payment_date" id="payment_date" value="{{ old('payment_date', $finePayment->payment_date?->format('Y-m-d')) }}">
                </div>
                <div class="module-field">
                    <label for="payment_method">Payment method</label>
                    <select class="form-input" name="payment_method" id="payment_method">
                        <option value="">Select a method</option>
                        <option value="cash" @selected(old('payment_method', $finePayment->payment_method) === 'cash')>Cash</option>
                        <option value="gcash" @selected(old('payment_method', $finePayment->payment_method) === 'gcash')>GCash</option>
                        <option value="bank_transfer" @selected(old('payment_method', $finePayment->payment_method) === 'bank_transfer')>Bank transfer</option>
                        <option value="card" @selected(old('payment_method', $finePayment->payment_method) === 'card')>Card</option>
                    </select>
                </div>
                <div class="module-field full">
                    <label for="notes">Notes</label>
                    <textarea class="form-input" name="notes" id="notes" rows="3">{{ old('notes', $finePayment->notes) }}</textarea>
                </div>
            </div>
            <div class="module-footer">
                <a class="btn-secondary" href="{{ route('fine-payments.index') }}">Cancel</a>
                <button class="btn-primary" type="submit">Save changes</button>
            </div>
        </form>
    </div>
</x-app-layout>
