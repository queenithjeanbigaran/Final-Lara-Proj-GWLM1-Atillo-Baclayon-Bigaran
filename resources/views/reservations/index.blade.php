<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#F5F1E6] leading-tight">
            Reservations
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1B4B46] text-[#F5F1E6] shadow-sm sm:rounded-lg p-6 border border-[#2C5D57]">

                @if (session('success'))
                    <div class="mb-4 p-3 bg-[#2C5D57] text-[#F5F1E6] border border-[#F4B13B] rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-[#F5F1E6]">Reservation Records</h3>

                    <a href="{{ route('reservations.create') }}"
                       class="px-4 py-2 bg-[#F4B13B] text-[#153F3B] font-semibold rounded hover:bg-[#E5A12D] transition">
                        + Add Reservation
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-[#3C6B64]">
                        <thead class="bg-[#153F3B] text-[#F4B13B]">
                            <tr>
                                <th class="p-3 text-left">Member</th>
                                <th class="p-3 text-left">Book</th>
                                <th class="p-3 text-left">Reservation Date</th>
                                <th class="p-3 text-left">Expiration</th>
                                <th class="p-3 text-left">Status</th>
                                <th class="p-3 text-left">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reservations as $reservation)
                                <tr class="border-t border-[#3C6B64] hover:bg-[#24564F] transition">
                                    <td class="p-3 text-[#F5F1E6]">{{ $reservation->libraryMember->full_name }}</td>
                                    <td class="p-3 text-[#F5F1E6]">{{ $reservation->book->title }}</td>
                                    <td class="p-3 text-[#F5F1E6]">{{ $reservation->reservation_date->format('M d, Y') }}</td>
                                    <td class="p-3 text-[#F5F1E6]">
                                        {{ $reservation->expires_at?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="p-3">
                                        <span class="px-2 py-1 rounded bg-[#2C5D57] text-[#F4B13B]">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('reservations.show', $reservation) }}"
                                               class="text-[#F4B13B] hover:text-[#FFD477] hover:underline">View</a>

                                            <a href="{{ route('reservations.edit', $reservation) }}"
                                               class="text-[#F4B13B] hover:text-[#FFD477] hover:underline">Edit</a>

                                            <form action="{{ route('reservations.destroy', $reservation) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this reservation?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-red-400 hover:text-red-300 hover:underline">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-[#B8C8C0]">
                                        No reservations found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
