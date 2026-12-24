```blade
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Reservations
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

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">Reservation Records</h3>

                    <a href="{{ route('reservations.create') }}"
                       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        + Add Reservation
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200">
                        <thead class="bg-gray-100">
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
                                <tr class="border-t">
                                    <td class="p-3">{{ $reservation->libraryMember->full_name }}</td>
                                    <td class="p-3">{{ $reservation->book->title }}</td>
                                    <td class="p-3">{{ $reservation->reservation_date->format('M d, Y') }}</td>
                                    <td class="p-3">
                                        {{ $reservation->expires_at?->format('M d, Y') ?? '—' }}
                                    </td>
                                    <td class="p-3">
                                        <span class="px-2 py-1 rounded bg-gray-100">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </td>
                                    <td class="p-3">
                                        <div class="flex gap-2">
                                            <a href="{{ route('reservations.show', $reservation) }}"
                                               class="text-blue-600 hover:underline">View</a>

                                            <a href="{{ route('reservations.edit', $reservation) }}"
                                               class="text-indigo-600 hover:underline">Edit</a>

                                            <form action="{{ route('reservations.destroy', $reservation) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Delete this reservation?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-red-600 hover:underline">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-6 text-center text-gray-500">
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
```