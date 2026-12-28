<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Borrowings</span><h1>Borrowings and returns</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="page-heading">
        <p class="eyebrow">MEMBER 3 · SHEINA MAE ATILLO</p>
        <h2>Borrowings and returns</h2>
        <p class="module-muted">Track active loans, due dates, and book returns.</p>
    </div>
    @include('member2.partials.flash')
    <div class="module-toolbar">
        <p class="module-muted">Review current and completed book loans.</p>
        <a class="btn-primary" href="{{ route('borrowings.create') }}">+ Add borrowing</a>
    </div>
    <div class="module-card">
        <div class="module-table-wrap">
            <table class="module-table">
                <thead><tr><th>Member</th><th>Book</th><th>Borrowed</th><th>Due date</th><th>Returned</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($borrowings as $borrowing)
                        <tr>
                            <td><strong>{{ $borrowing->libraryMember->full_name }}</strong><div class="module-muted">{{ $borrowing->libraryMember->member_code }}</div></td>
                            <td>{{ $borrowing->book->title }}</td>
                            <td>{{ $borrowing->borrowed_at->format('M j, Y') }}</td>
                            <td>{{ $borrowing->due_at->format('M j, Y') }}</td>
                            <td>{{ $borrowing->returned_at?->format('M j, Y') ?? '—' }}</td>
                            <td>
                                @if ($borrowing->status === 'returned')
                                    Returned
                                @elseif ($borrowing->due_at->lt(today()))
                                    Overdue
                                @else
                                    Borrowed
                                @endif
                            </td>
                            <td>
                                <div class="module-actions">
                                    <a class="text-link" href="{{ route('borrowings.show', $borrowing) }}">View</a>
                                    @if ($borrowing->status !== 'returned')
                                        <a class="text-link" href="{{ route('borrowings.edit', $borrowing) }}">Edit</a>
                                        <form method="POST" action="{{ route('borrowings.return', $borrowing) }}" onsubmit="return confirm('Confirm that this book has been returned?')">
                                            @csrf
                                            @method('PATCH')
                                            <button class="text-link" type="submit">Return</button>
                                        </form>
                                    @elseif (!$borrowing->finePayment)
                                        @can('delete-records')
                                            <form method="POST" action="{{ route('borrowings.destroy', $borrowing) }}" onsubmit="return confirm('Delete this returned borrowing record?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="text-link" type="submit">Delete</button>
                                            </form>
                                        @endcan
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="module-empty">No borrowing records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="module-pagination">{{ $borrowings->links() }}</div>
    </div>
</x-app-layout>
