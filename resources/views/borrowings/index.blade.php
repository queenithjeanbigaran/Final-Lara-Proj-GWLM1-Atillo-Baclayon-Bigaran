<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Borrowings and Returns
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if (session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold">Borrowing Records</h3>

                    <a href="{{ route('borrowings.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Add Borrowing
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="p-3 border text-left">Member</th>
                                <th class="p-3 border text-left">Book</th>
                                <th class="p-3 border text-left">Borrowed</th>
                                <th class="p-3 border text-left">Due Date</th>
                                <th class="p-3 border text-left">Returned</th>
                                <th class="p-3 border text-left">Status</th>
                                <th class="p-3 border text-left">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($borrowings as $borrowing)
                                <tr>
                                    <td class="p-3 border">
                                        {{ $borrowing->libraryMember->full_name }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $borrowing->book->title }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $borrowing->borrowed_at->format('M d, Y') }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $borrowing->due_at->format('M d, Y') }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $borrowing->returned_at?->format('M d, Y') ?? '—' }}
                                    </td>

                                    <td class="p-3 border">
                                        @if ($borrowing->status === 'returned')
                                            <span class="text-green-700 font-semibold">Returned</span>
                                        @elseif ($borrowing->due_at->isPast())
                                            <span class="text-red-700 font-semibold">Overdue</span>
                                        @else
                                            <span class="text-blue-700 font-semibold">Borrowed</span>
                                        @endif
                                    </td>

                                    <td class="p-3 border">
                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('borrowings.show', $borrowing) }}"
                                               class="text-blue-600 hover:underline">
                                                View
                                            </a>

                                            @if ($borrowing->status !== 'returned')
                                                <a href="{{ route('borrowings.edit', $borrowing) }}"
                                                   class="text-yellow-600 hover:underline">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('borrowings.return', $borrowing) }}"
                                                      onsubmit="return confirm('Confirm that this book has been returned?')">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                            class="text-green-600 hover:underline">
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
                                                            class="text-red-600 hover:underline">
                                                        Delete
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-4 text-center text-gray-500">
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