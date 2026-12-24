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

                <div class="mb-5 p-4 bg-gray-50 rounded-lg">
                    <p><strong>Member:</strong>
                        {{ $finePayment->borrowing->libraryMember->full_name }}
                    </p>
                    <p><strong>Book:</strong>
                        {{ $finePayment->borrowing->book->title }}
                    </p>
                    <p><strong>Fine Amount:</strong>
                        ₱{{ number_format($finePayment->fine_amount, 2) }}
                    </p>
                </div>

                <form action="{{ route('fine-payments.update', $finePayment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="amount_paid" class="block font-medium text-sm text-gray-700 mb-2">
                            Amount Paid (₱)
                        </label>

                        <input type="number" name="amount_paid" id="amount_paid"
                               value="{{ old('amount_paid', $finePayment->amount_paid) }}"
                               min="0" step="0.01" required
                               class="w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label for="payment_date" class="block font-medium text-sm text-gray-700 mb-2">
                            Payment Date
                        </label>

                        <input type="date" name="payment_date" id="payment_date"
                               value="{{ old('payment_date', $finePayment->payment_date?->format('Y-m-d')) }}"
                               class="w-full border-gray-300 rounded-lg shadow-sm">
                    </div>

                    <div class="mb-4">
                        <label for="payment_method" class="block font-medium text-sm text-gray-700 mb-2">
                            Payment Method
                        </label>

                        <select name="payment_method" id="payment_method"
                                class="w-full border-gray-300 rounded-lg shadow-sm">
                            <option value="">Select payment method</option>
                            <option value="cash" @selected(old('payment_method', $finePayment->payment_method) === 'cash')>Cash</option>
                            <option value="gcash" @selected(old('payment_method', $finePayment->payment_method) === 'gcash')>GCash</option>
                            <option value="bank_transfer" @selected(old('payment_method', $finePayment->payment_method) === 'bank_transfer')>Bank Transfer</option>
                            <option value="card" @selected(old('payment_method', $finePayment->payment_method) === 'card')>Card</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label for="notes" class="block font-medium text-sm text-gray-700 mb-2">
                            Notes
                        </label>

                        <textarea name="notes" id="notes" rows="3"
                                  class="w-full border-gray-300 rounded-lg shadow-sm">{{ old('notes', $finePayment->notes) }}</textarea>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Update Payment
                        </button>

                        <a href="{{ route('fine-payments.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
