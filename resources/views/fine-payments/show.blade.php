<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Fine payments</span><h1>Fine payment details</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="module-card">
        <dl class="module-details">
            <div class="module-detail"><dt>Member</dt><dd>{{ $finePayment->borrowing->libraryMember->full_name }}</dd></div>
            <div class="module-detail"><dt>Book</dt><dd>{{ $finePayment->borrowing->book->title }}</dd></div>
            <div class="module-detail"><dt>Due date</dt><dd>{{ $finePayment->borrowing->due_at->format('M j, Y') }}</dd></div>
            <div class="module-detail"><dt>Returned date</dt><dd>{{ $finePayment->borrowing->returned_at?->format('M j, Y') ?? 'Not yet returned' }}</dd></div>
            <div class="module-detail"><dt>Fine amount</dt><dd>₱{{ number_format($finePayment->fine_amount, 2) }}</dd></div>
            <div class="module-detail"><dt>Amount paid</dt><dd>₱{{ number_format($finePayment->amount_paid, 2) }}</dd></div>
            <div class="module-detail"><dt>Remaining balance</dt><dd>₱{{ number_format($finePayment->fine_amount - $finePayment->amount_paid, 2) }}</dd></div>
            <div class="module-detail"><dt>Status</dt><dd>{{ ucfirst($finePayment->status) }}</dd></div>
            <div class="module-detail"><dt>Payment date</dt><dd>{{ $finePayment->payment_date?->format('M j, Y') ?? 'Not recorded' }}</dd></div>
            <div class="module-detail"><dt>Payment method</dt><dd>{{ $finePayment->payment_method ? ucwords(str_replace('_', ' ', $finePayment->payment_method)) : 'Not recorded' }}</dd></div>
            <div class="module-detail full"><dt>Notes</dt><dd>{{ $finePayment->notes ?: 'No notes' }}</dd></div>
        </dl>
        <div class="module-footer">
            <a class="btn-secondary" href="{{ route('fine-payments.index') }}">Back to fine payments</a>
            <a class="btn-primary" href="{{ route('fine-payments.edit', $finePayment) }}">Edit payment</a>
        </div>
    </div>
</x-app-layout>
