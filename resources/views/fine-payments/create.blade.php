<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight" style="color: #F5F1E6;">
            Record Fine Payment
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="shadow-sm rounded-lg p-8 sm:p-10" style="background-color: #153F3B; color: #F5F1E6;">

                @if ($errors->any())
                    <div class="mb-8 p-4 rounded-lg" style="background-color: #FEE2E2; color: #991B1B;">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($borrowings->isEmpty())
                    <div class="p-5 rounded-lg font-semibold" style="background-color: #FEF3C7; color: #92400E; border: 1px solid #F4B13B;">
                        No overdue borrowing records are available for fine payment.
                    </div>
                @else
                    <form action="{{ route('fine-payments.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <label for="borrowing_id" class="block font-medium text-sm mb-3">
                                Overdue Borrowing Record
                            </label>

                            <select name="borrowing_id" id="borrowing_id"
                                    class="w-full rounded-lg shadow-sm px-4 py-3"
                                    style="background-color: #1B4B46; color: #F5F1E6; border: 1px solid #3C6B64;"
                                    required>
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

                        <div>
                            <label for="amount_paid" class="block font-medium text-sm mb-3">
                                Amount Paid (₱)
                            </label>

                            <input type="number" name="amount_paid" id="amount_paid"
                                   value="{{ old('amount_paid', 0) }}"
                                   min="0" step="0.01" required
                                   class="w-full rounded-lg shadow-sm px-4 py-3"
                                   style="background-color: #1B4B46; color: #F5F1E6; border: 1px solid #3C6B64;">
                        </div>

                        <div>
                            <label for="payment_date" class="block font-medium text-sm mb-3">
                                Payment Date
                            </label>

                            <input type="date" name="payment_date" id="payment_date"
                                   value="{{ old('payment_date', date('Y-m-d')) }}"
                                   class="w-full rounded-lg shadow-sm px-4 py-3"
                                   style="background-color: #1B4B46; color: #F5F1E6; border: 1px solid #3C6B64; color-scheme: dark;">
                        </div>

                        <div>
                            <label for="payment_method" class="block font-medium text-sm mb-3">
                                Payment Method
                            </label>

                            <select name="payment_method" id="payment_method"
                                    class="w-full rounded-lg shadow-sm px-4 py-3"
                                    style="background-color: #1B4B46; color: #F5F1E6; border: 1px solid #3C6B64;">
                                <option value="">Select payment method</option>
                                <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                                <option value="gcash" @selected(old('payment_method') === 'gcash')>GCash</option>
                                <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank Transfer</option>
                                <option value="card" @selected(old('payment_method') === 'card')>Card</option>
                            </select>
                        </div>

                        <div>
                            <label for="notes" class="block font-medium text-sm mb-3">
                                Notes
                            </label>

                            <textarea name="notes" id="notes" rows="4"
                                      class="w-full rounded-lg shadow-sm px-4 py-3"
                                      style="background-color: #1B4B46; color: #F5F1E6; border: 1px solid #3C6B64;">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 pt-3">
                            <button type="submit"
                                    class="px-6 py-3 rounded-lg font-semibold transition"
                                    style="background-color: #F4B13B; color: #153F3B;"
                                    onmouseover="this.style.backgroundColor='#E5A12D'"
                                    onmouseout="this.style.backgroundColor='#F4B13B'">
                                Save Payment
                            </button>

                            <a href="{{ route('fine-payments.index') }}"
                               class="px-6 py-3 rounded-lg font-semibold transition"
                               style="background-color: #2C5D57; color: #F5F1E6;"
                               onmouseover="this.style.backgroundColor='#3C6B64'"
                               onmouseout="this.style.backgroundColor='#2C5D57'">
                                Cancel
                            </a>
                        </div>
                    </form>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
