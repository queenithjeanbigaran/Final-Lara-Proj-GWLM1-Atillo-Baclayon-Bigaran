<div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm rounded-lg p-6">

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Member</p>
                        <p class="font-semibold">
                            {{ $finePayment->borrowing->libraryMember->full_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Book</p>
                        <p class="font-semibold">
                            {{ $finePayment->borrowing->book->title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Due Date</p>
                        <p class="font-semibold">
                            {{ $finePayment->borrowing->due_at->format('M d, Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Returned Date</p>
                        <p class="font-semibold">
                            {{ $finePayment->borrowing->returned_at?->format('M d, Y') ?? 'Not yet returned' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Fine Amount</p>
                        <p class="font-semibold text-lg">
                            ₱{{ number_format($finePayment->fine_amount, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Amount Paid</p>
                        <p class="font-semibold text-lg">
                            ₱{{ number_format($finePayment->amount_paid, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Remaining Balance</p>
                        <p class="font-semibold text-lg">
                            ₱{{ number_format($finePayment->fine_amount - $finePayment->amount_paid, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Payment Status</p>
                        <span class="inline-block px-3 py-1 rounded text-sm font-semibold
                            {{ $finePayment->status === 'paid' ? 'bg-green-100 text-green-800' :
                            ($finePayment->status === 'partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($finePayment->status) }}
                        </span>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Payment Date</p>
                        <p class="font-semibold">
                            {{ $finePayment->payment_date?->format('M d, Y') ?? 'Not recorded' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Payment Method</p>
                        <p class="font-semibold">
                            {{ $finePayment->payment_method ? ucwords(str_replace('_', ' ', $finePayment->payment_method)) : 'Not recorded' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Notes</p>
                        <p class="font-semibold">
                            {{ $finePayment->notes ?: 'No notes' }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <a href="{{ route('fine-payments.edit', $finePayment) }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                        Edit
                    </a>

                    <a href="{{ route('fine-payments.index') }}"
                       class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Back to Fine Payments
                    </a>
                </div>

            </div>
        </div>
    </div>
