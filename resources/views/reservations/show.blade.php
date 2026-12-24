```blade
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reservation Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-6">Reservation Information</h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Reservation ID</p>
                        <p class="font-medium">{{ $reservation->id }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Library Member</p>
                        <p class="font-medium">{{ $reservation->libraryMember->full_name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Member Code</p>
                        <p class="font-medium">{{ $reservation->libraryMember->member_code }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Book</p>
                        <p class="font-medium">{{ $reservation->book->title }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Author</p>
                        <p class="font-medium">{{ $reservation->book->author }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Reservation Date</p>
                        <p class="font-medium">{{ $reservation->reservation_date->format('F d, Y') }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Expiration Date</p>
                        <p class="font-medium">
                            {{ $reservation->expires_at?->format('F d, Y') ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="font-medium">{{ ucfirst($reservation->status) }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Notes</p>
                        <p class="font-medium">{{ $reservation->notes ?: 'No notes' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Created At</p>
                        <p class="font-medium">{{ $reservation->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <a href="{{ route('reservations.edit', $reservation) }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Edit Reservation
                    </a>

                    <a href="{{ route('reservations.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                        Back to Reservations
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
```