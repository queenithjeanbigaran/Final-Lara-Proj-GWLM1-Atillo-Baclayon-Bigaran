
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#F5F1E6] leading-tight">
            Reservation Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1B4B46] text-[#F5F1E6] shadow-sm sm:rounded-lg p-6 border border-[#2C5D57]">

                <h3 class="text-lg font-semibold mb-6 text-[#F5F1E6]">Reservation Information</h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-[#B8C8C0]">Reservation ID</p>
                        <p class="font-medium text-[#F5F1E6]">{{ $reservation->id }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Library Member</p>
                        <p class="font-medium text-[#F5F1E6]">{{ $reservation->libraryMember->full_name }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Member Code</p>
                        <p class="font-medium text-[#F5F1E6]">{{ $reservation->libraryMember->member_code }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Book</p>
                        <p class="font-medium text-[#F5F1E6]">{{ $reservation->book->title }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Author</p>
                        <p class="font-medium text-[#F5F1E6]">{{ $reservation->book->author }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Reservation Date</p>
                        <p class="font-medium text-[#F5F1E6]">{{ $reservation->reservation_date->format('F d, Y') }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Expiration Date</p>
                        <p class="font-medium text-[#F5F1E6]">
                            {{ $reservation->expires_at?->format('F d, Y') ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Status</p>
                        <p class="font-medium text-[#F4B13B]">{{ ucfirst($reservation->status) }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Notes</p>
                        <p class="font-medium text-[#F5F1E6]">{{ $reservation->notes ?: 'No notes' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0]">Created At</p>
                        <p class="font-medium text-[#F5F1E6]">{{ $reservation->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <a href="{{ route('reservations.edit', $reservation) }}"
                       class="px-4 py-2 bg-[#F4B13B] text-[#153F3B] font-semibold rounded hover:bg-[#E5A12D] transition">
                        Edit Reservation
                    </a>

                    <a href="{{ route('reservations.index') }}"
                       class="px-4 py-2 bg-[#2C5D57] text-[#F5F1E6] rounded hover:bg-[#3C6B64] transition">
                        Back to Reservations
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
