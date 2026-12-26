
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#F5F1E6] leading-tight">
            Edit Reservation
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#1B4B46] text-[#F5F1E6] shadow-sm sm:rounded-lg p-6 border border-[#2C5D57]">

                <h3 class="text-lg font-semibold mb-6 text-[#F5F1E6]">Update Reservation Information</h3>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-900/40 text-red-200 border border-red-700 rounded">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('reservations.update', $reservation) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="library_member_id" class="block font-medium mb-1 text-[#F5F1E6]">
                            Library Member
                        </label>
                        <select name="library_member_id" id="library_member_id"
                                class="w-full bg-[#153F3B] text-[#F5F1E6] border border-[#3C6B64] rounded-md shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]" required>
                            <option value="">Select a member</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}"
                                    {{ old('library_member_id', $reservation->library_member_id) == $member->id ? 'selected' : '' }}>
                                    {{ $member->full_name }} ({{ $member->member_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="book_id" class="block font-medium mb-1 text-[#F5F1E6]">Book</label>
                        <select name="book_id" id="book_id"
                                class="w-full bg-[#153F3B] text-[#F5F1E6] border border-[#3C6B64] rounded-md shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]" required>
                            <option value="">Select a book</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}"
                                    {{ old('book_id', $reservation->book_id) == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} — {{ $book->author }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="reservation_date" class="block font-medium mb-1 text-[#F5F1E6]">
                            Reservation Date
                        </label>
                        <input type="date" name="reservation_date" id="reservation_date"
                               value="{{ old('reservation_date', $reservation->reservation_date->format('Y-m-d')) }}"
                               class="w-full bg-[#153F3B] text-[#F5F1E6] border border-[#3C6B64] rounded-md shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]" required>
                    </div>

                    <div class="mb-4">
                        <label for="expires_at" class="block font-medium mb-1 text-[#F5F1E6]">
                            Expiration Date (Optional)
                        </label>
                        <input type="date" name="expires_at" id="expires_at"
                               value="{{ old('expires_at', $reservation->expires_at?->format('Y-m-d')) }}"
                               class="w-full bg-[#153F3B] text-[#F5F1E6] border border-[#3C6B64] rounded-md shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]">
                    </div>

                    <div class="mb-4">
                        <label for="status" class="block font-medium mb-1 text-[#F5F1E6]">Status</label>
                        <select name="status" id="status"
                                class="w-full bg-[#153F3B] text-[#F5F1E6] border border-[#3C6B64] rounded-md shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]" required>
                            @foreach (['pending', 'approved', 'cancelled', 'fulfilled'] as $status)
                                <option value="{{ $status }}"
                                    {{ old('status', $reservation->status) == $status ? 'selected' : '' }}>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-6">
                        <label for="notes" class="block font-medium mb-1 text-[#F5F1E6]">Notes</label>
                        <textarea name="notes" id="notes" rows="3"
                                  class="w-full bg-[#153F3B] text-[#F5F1E6] border border-[#3C6B64] rounded-md shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]">{{ old('notes', $reservation->notes) }}</textarea>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-[#F4B13B] text-[#153F3B] font-semibold rounded hover:bg-[#E5A12D] transition">
                            Update Reservation
                        </button>

                        <a href="{{ route('reservations.index') }}"
                           class="px-4 py-2 bg-[#2C5D57] text-[#F5F1E6] rounded hover:bg-[#3C6B64] transition">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
