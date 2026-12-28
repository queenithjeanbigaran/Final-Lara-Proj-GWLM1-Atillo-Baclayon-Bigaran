<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Fine payments</span><h1>Fine payments</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="page-heading">
        <p class="eyebrow">MEMBER 3 · SHEINA MAE ATILLO</p>
        <h2>Fine payments</h2>
        <p class="module-muted">Record overdue charges and track payment status.</p>
    </div>
    @include('member2.partials.flash')
    <div class="module-toolbar">
        <p class="module-muted">Review fines and outstanding balances.</p>
        <a class="btn-primary" href="{{ route('fine-payments.create') }}">+ Record fine payment</a>
    </div>
    <div class="module-card">
        <div class="module-table-wrap">
            <table class="module-table">
                <thead><tr><th>Member</th><th>Book</th><th>Fine amount</th><th>Paid</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($finePayments as $finePayment)
                        <tr>
                            <td><strong>{{ $finePayment->borrowing->libraryMember->full_name }}</strong></td>
                            <td>{{ $finePayment->borrowing->book->title }}</td>
                            <td>₱{{ number_format($finePayment->fine_amount, 2) }}</td>
                            <td>₱{{ number_format($finePayment->amount_paid, 2) }}</td>
                            <td>{{ ucfirst($finePayment->status) }}</td>
                            <td>
                                <div class="module-actions">
                                    <a class="text-link" href="{{ route('fine-payments.show', $finePayment) }}">View</a>
                                    <a class="text-link" href="{{ route('fine-payments.edit', $finePayment) }}">Edit</a>
                                    @can('delete-records')
                                        <form method="POST" action="{{ route('fine-payments.destroy', $finePayment) }}" onsubmit="return confirm('Delete this fine payment record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-link" type="submit">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="module-empty">No fine payment records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="module-pagination">{{ $finePayments->links() }}</div>
    </div>
</x-app-layout>
