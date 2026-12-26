
<div class="py-10">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-[#153F3B] shadow-sm rounded-xl p-8 sm:p-10">

            <div class="space-y-7">

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Member</p>
                    <p class="font-semibold text-[#F5F1E6] text-lg">
                        {{ $finePayment->borrowing->libraryMember->full_name }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Book</p>
                    <p class="font-semibold text-[#F5F1E6] text-lg">
                        {{ $finePayment->borrowing->book->title }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Due Date</p>
                    <p class="font-semibold text-[#F5F1E6]">
                        {{ $finePayment->borrowing->due_at->format('M d, Y') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Returned Date</p>
                    <p class="font-semibold text-[#F5F1E6]">
                        {{ $finePayment->borrowing->returned_at?->format('M d, Y') ?? 'Not yet returned' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Fine Amount</p>
                    <p class="font-semibold text-xl text-[#F4B13B]">
                        ₱{{ number_format($finePayment->fine_amount, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Amount Paid</p>
                    <p class="font-semibold text-xl text-[#F5F1E6]">
                        ₱{{ number_format($finePayment->amount_paid, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Remaining Balance</p>
                    <p class="font-semibold text-xl text-[#F4B13B]">
                        ₱{{ number_format($finePayment->fine_amount - $finePayment->amount_paid, 2) }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-3">Payment Status</p>
                    <span class="inline-block px-4 py-2 rounded-lg text-sm font-semibold
                        {{ $finePayment->status === 'paid' ? 'bg-green-100 text-green-800' :
                        ($finePayment->status === 'partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                        {{ ucfirst($finePayment->status) }}
                    </span>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Payment Date</p>
                    <p class="font-semibold text-[#F5F1E6]">
                        {{ $finePayment->payment_date?->format('M d, Y') ?? 'Not recorded' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Payment Method</p>
                    <p class="font-semibold text-[#F5F1E6]">
                        {{ $finePayment->payment_method ? ucwords(str_replace('_', ' ', $finePayment->payment_method)) : 'Not recorded' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-[#B8C8C0] mb-2">Notes</p>
                    <p class="font-semibold text-[#F5F1E6]">
                        {{ $finePayment->notes ?: 'No notes' }}
                    </p>
                </div>

            </div>

            <div class="flex flex-wrap items-center gap-4 mt-10 pt-6 border-t border-[#3C6B64]">
                <a href="{{ route('fine-payments.edit', $finePayment) }}"
                   class="px-6 py-3 bg-[#F4B13B] text-[#153F3B] font-semibold rounded-lg hover:bg-[#E5A12D] transition">
                    Edit
                </a>

                <a href="{{ route('fine-payments.index') }}"
                   class="px-6 py-3 bg-[#2C5D57] text-[#F5F1E6] font-semibold rounded-lg hover:bg-[#3C6B64] transition">
                    Back to Fine Payments
                </a>
            </div>

        </div>
    </div>
</div>
