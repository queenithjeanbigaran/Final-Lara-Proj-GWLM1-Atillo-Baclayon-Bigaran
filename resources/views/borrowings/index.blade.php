<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #F5F1E6;">
            Borrowings and Returns
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="shadow-sm sm:rounded-lg p-6" style="background-color: #153F3B; color: #F5F1E6;">

                @if (session('success'))
                    <div class="mb-4 p-3 rounded" style="background-color: #D1FAE5; color: #065F46;">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 p-3 rounded" style="background-color: #FEE2E2; color: #991B1B;">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Borrowing Records</h3>

                    <a href="{{ route('borrowings.create') }}"
                       class="px-4 py-2 rounded font-semibold transition"
                       style="background-color: #F4B13B; color: #153F3B;"
                       onmouseover="this.style.backgroundColor='#E5A12D'"
                       onmouseout="this.style.backgroundColor='#F4B13B'">
                        Add Borrowing
                    </a>
                </div>

                <div class="overflow-x-auto rounded-lg">
                    <table class="min-w-full border" style="border-color: #3C6B64;">
                        <thead style="background-color: #1B4B46; color: #F4B13B;">
                            <tr>
                                <th class="p-3 border text-left" style="border-color: #3C6B64;">Member</th>
                                <th class="p-3 border text-left" style="border-color: #3C6B64;">Book</th>
                                <th class="p-3 border text-left" style="border-color: #3C6B64;">Borrowed</th>
                                <th class="p-3 border text-left" style="border-color: #3C6B64;">Due Date</th>
                                <th class="p-3 border text-left" style="border-color: #3C6B64;">Returned</th>
                                <th class="p-3 border text-left" style="border-color: #3C6B64;">Status</th>
                                <th class="p-3 border text-left" style="border-color: #3C6B64;">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($borrowings as $borrowing)
                                <tr style="background-color: #1B4B46;">
                                    <td class="p-3 border" style="border-color: #3C6B64;">
                                        {{ $borrowing->libraryMember->full_name }}
                                    </td>

                                    <td class="p-3 border" style="border-color: #3C6B64;">
                                        {{ $borrowing->book->title }}
                                    </td>

                                    <td class="p-3 border" style="border-color: #3C6B64;">
                                        {{ $borrowing->borrowed_at->format('M d, Y') }}
                                    </td>

                                    <td class="p-3 border" style="border-color: #3C6B64;">
                                        {{ $borrowing->due_at->format('M d, Y') }}
                                    </td>

                                    <td class="p-3 border" style="border-color: #3C6B64;">
                                        {{ $borrowing->returned_at?->format('M d, Y') ?? '—' }}
                                    </td>

                                    <td class="p-3 border" style="border-color: #3C6B64;">
                                        @if ($borrowing->status === 'returned')
                                            <span class="font-semibold" style="color: #86EFAC;">Returned</span>
                                        @elseif ($borrowing->due_at->isPast())
                                            <span class="font-semibold" style="color: #FCA5A5;">Overdue</span>
                                        @else
                                            <span class="font-semibold" style="color: #93C5FD;">Borrowed</span>
                                        @endif
                                    </td>

                                    <td class="p-3 border" style="border-color: #3C6B64;">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('borrowings.show', $borrowing) }}"
                                               class="font-semibold hover:underline"
                                               style="color: #F4B13B;">
                                                View
                                            </a>

                                            @if ($borrowing->status !== 'returned')
                                                <a href="{{ route('borrowings.edit', $borrowing) }}"
                                                   class="font-semibold hover:underline"
                                                   style="color: #FCD34D;">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('borrowings.return', $borrowing) }}"
                                                      onsubmit="return confirm('Confirm that this book has been returned?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="font-semibold hover:underline"
                                                            style="color: #86EFAC;">
                                                        Return
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST"
                                                      action="{{ route('borrowings.destroy', $borrowing) }}"
                                                      onsubmit="return confirm('Delete this returned borrowing record?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="font-semibold hover:underline"
                                                            style="color: #FCA5A5;">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-4 text-center" style="color: #B8C8C0;">
                                        No borrowing records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $borrowings->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
