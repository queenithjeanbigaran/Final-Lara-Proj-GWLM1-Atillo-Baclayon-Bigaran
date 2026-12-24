
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Borrowing Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <dl class="space-y-4">
                    <div>
                        <dt class="font-semibold text-gray-600">Member</dt>
                        <dd>{{ $borrowing->libraryMember->full_name }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold text-gray-600">Book</dt>
                        <dd>{{ $borrowing->book->title }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold text-gray-600">Borrow Date</dt>
                        <dd>{{ $borrowing->borrowed_at->format('F d, Y') }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold text-gray-600">Due Date</dt>
                        <dd>{{ $borrowing->due_at->format('F d, Y') }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold text-gray-600">Return Date</dt>
                        <dd>{{ $borrowing->returned_at?->format('F d, Y') ?? 'Not yet returned' }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold text-gray-600">Status</dt>
                        <dd>
                            @if ($borrowing->status === 'returned')
                                Returned
                            @elseif ($borrowing->due_at->isPast())
                                Overdue
                            @else
                                Borrowed
                            @endif
                        </dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <a href="{{ route('borrowings.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                        Back to Borrowings
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
