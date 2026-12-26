<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #F5F1E6;">
            Borrowing Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="shadow-sm sm:rounded-lg p-6" style="background-color: #153F3B; color: #F5F1E6;">

                <dl class="space-y-4">
                    <div>
                        <dt class="font-semibold" style="color: #B8C8C0;">Member</dt>
                        <dd>{{ $borrowing->libraryMember->full_name }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold" style="color: #B8C8C0;">Book</dt>
                        <dd>{{ $borrowing->book->title }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold" style="color: #B8C8C0;">Borrow Date</dt>
                        <dd>{{ $borrowing->borrowed_at->format('F d, Y') }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold" style="color: #B8C8C0;">Due Date</dt>
                        <dd>{{ $borrowing->due_at->format('F d, Y') }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold" style="color: #B8C8C0;">Return Date</dt>
                        <dd>{{ $borrowing->returned_at?->format('F d, Y') ?? 'Not yet returned' }}</dd>
                    </div>

                    <div>
                        <dt class="font-semibold" style="color: #B8C8C0;">Status</dt>
                        <dd>
                            @if ($borrowing->status === 'returned')
                                <span class="font-semibold" style="color: #86EFAC;">Returned</span>
                            @elseif ($borrowing->due_at->isPast())
                                <span class="font-semibold" style="color: #FCA5A5;">Overdue</span>
                            @else
                                <span class="font-semibold" style="color: #93C5FD;">Borrowed</span>
                            @endif
                        </dd>
                    </div>
                </dl>

                <div class="mt-6">
                    <a href="{{ route('borrowings.index') }}"
                       class="inline-block px-4 py-2 rounded font-semibold transition"
                       style="background-color: #2C5D57; color: #F5F1E6;"
                       onmouseover="this.style.backgroundColor='#3C6B64'"
                       onmouseout="this.style.backgroundColor='#2C5D57'">
                        Back to Borrowings
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
