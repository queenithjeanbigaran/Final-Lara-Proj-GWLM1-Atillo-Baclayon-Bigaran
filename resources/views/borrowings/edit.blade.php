<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Borrowing Record
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('borrowings.update', $borrowing) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="library_member_id" class="block font-medium mb-1">
                            Library Member
                        </label>
                        <select name="library_member_id" id="library_member_id"
                                class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}"
                                    @selected(old('library_member_id', $borrowing->library_member_id) == $member->id)>
                                    {{ $member->full_name }} ({{ $member->member_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="book_id" class="block font-medium mb-1">
                            Book
                        </label>
                        <select name="book_id" id="book_id"
                                class="w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}"
                                    @selected(old('book_id', $borrowing->book_id) == $book->id)>
                                    {{ $book->title }} (Total copies: {{ $book->total_copies }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="borrowed_at" class="block font-medium mb-1">
                            Borrow Date
                        </label>
                        <input type="date" name="borrowed_at" id="borrowed_at"
                               value="{{ old('borrowed_at', $borrowing->borrowed_at->format('Y-m-d')) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label for="due_at" class="block font-medium mb-1">
                            Due Date
                        </label>
                        <input type="date" name="due_at" id="due_at"
                               value="{{ old('due_at', $borrowing->due_at->format('Y-m-d')) }}"
                               class="w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Update Borrowing
                        </button>

                        <a href="{{ route('borrowings.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
