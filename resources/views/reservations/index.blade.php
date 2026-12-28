<x-app-layout>
    <x-slot name="header"><div class="header-title"><span class="eyebrow">ShelfWise / Reservations</span><h1>Reservations</h1></div></x-slot>
    @include('member2.partials.form-styles')
    <div class="page-heading">
        <p class="eyebrow">MEMBER 3 · SHEINA MAE ATILLO</p>
        <h2>Reservations</h2>
        <p class="module-muted">Manage book reservation requests, dates, and status.</p>
    </div>
    @include('member2.partials.flash')
    <div class="module-toolbar">
        <p class="module-muted">Review current and completed reservations.</p>
        <a class="btn-primary" href="{{ route('reservations.create') }}">+ Add reservation</a>
    </div>
    <div class="module-card">
        <div class="module-table-wrap">
            <table class="module-table">
                <thead><tr><th>Member</th><th>Book</th><th>Reserved</th><th>Expires</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($reservations as $reservation)
                        <tr>
                            <td><strong>{{ $reservation->libraryMember->full_name }}</strong><div class="module-muted">{{ $reservation->libraryMember->member_code }}</div></td>
                            <td>{{ $reservation->book->title }}</td>
                            <td>{{ $reservation->reservation_date->format('M j, Y') }}</td>
                            <td>{{ $reservation->expires_at?->format('M j, Y') ?? '—' }}</td>
                            <td>{{ ucfirst($reservation->status) }}</td>
                            <td>
                                <div class="module-actions">
                                    <a class="text-link" href="{{ route('reservations.show', $reservation) }}">View</a>
                                    <a class="text-link" href="{{ route('reservations.edit', $reservation) }}">Edit</a>
                                    @can('delete-records')
                                        <form method="POST" action="{{ route('reservations.destroy', $reservation) }}" onsubmit="return confirm('Delete this reservation?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-link" type="submit">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="module-empty">No reservation records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="module-pagination">{{ $reservations->links() }}</div>
    </div>
</x-app-layout>
