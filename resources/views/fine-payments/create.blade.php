<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Record Fine Payment
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($borrowings->isEmpty())
               <div class="p-4 bg-yellow-100 text-yellow-900 border border-yellow-400 rounded-lg font-semibold">
    No overdue borrowing records are available for fine payment.
</div>
                @else
                    <form action="{{ route('fine-payments.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="borrowing_id" class="block font-medium text-sm text-white-700 mb-2">
                                Overdue Borrowing Record
                            </label>

                            <select name="borrowing_id" id="borrowing_id"
                                    class="w-full border-gray-300 rounded-lg shadow-sm" required>
                                <option value="">Select a borrowing record</option>

                                @foreach ($borrowings as $borrowing)
                                    <option value="{{ $borrowing->id }}"
                                        {{ old('borrowing_id') == $borrowing->id ? 'selected' : '' }}>
                                        {{ $borrowing->libraryMember->full_name }}
                                        - {{ $borrowing->book->title }}
                                        - Due: {{ $borrowing->due_at->format('M d, Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="amount_paid" class="block font-medium text-sm text-white-700 mb-2">
                                Amount Paid (₱)
                            </label>

                            <input type="number" name="amount_paid" id="amount_paid"
                                   value="{{ old('amount_paid', 0) }}"
                                   min="0" step="0.01" required
                                   class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label for="payment_date" class="block font-medium text-sm text-white-700 mb-2">
                                Payment Date
                            </label>

                            <input type="date" name="payment_date" id="payment_date"
                                   value="{{ old('payment_date', date('Y-m-d')) }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm">
                        </div>

                        <div class="mb-4">
                            <label for="payment_method" class="block font-medium text-sm text-white-700 mb-2">
                                Payment Method
                            </label>

                            <select name="payment_method" id="payment_method"
                                    class="w-full border-gray-300 rounded-lg shadow-sm">
                                <option value="">Select payment method</option>
                                <option value="cash">Cash</option>
                                <option value="gcash">GCash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="card">Card</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label for="notes" class="block font-medium text-sm text-white-700 mb-2">
                                Notes
                            </label>

                            <textarea name="notes" id="notes" rows="3"
                                      class="w-full border-gray-300 rounded-lg shadow-sm">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex items-center gap-3">
                            <button type="submit"
                                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                                Save Payment
                            </button>

                            <a href="{{ route('fine-payments.index') }}"
                               class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                                Cancel
                            </a>
                        </div>
                    </form>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>