
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-[#F5F1E6] leading-tight">
            Edit Fine Payment
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#153F3B] shadow-sm rounded-xl p-8 sm:p-10">

                @if ($errors->any())
                    <div class="mb-8 p-5 bg-red-100 text-red-800 rounded-lg">
                        <p class="font-semibold mb-3">Please correct the following errors:</p>
                        <ul class="list-disc list-inside space-y-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mb-8 p-6 bg-[#1B4B46] border border-[#3C6B64] rounded-lg space-y-4">
                    <div>
                        <p class="text-sm text-[#B8C8C0] mb-1">Member</p>
                        <p class="font-semibold text-[#F5F1E6]">
                            {{ $finePayment->borrowing->libraryMember->full_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0] mb-1">Book</p>
                        <p class="font-semibold text-[#F5F1E6]">
                            {{ $finePayment->borrowing->book->title }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-[#B8C8C0] mb-1">Fine Amount</p>
                        <p class="font-semibold text-lg text-[#F4B13B]">
                            ₱{{ number_format($finePayment->fine_amount, 2) }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('fine-payments.update', $finePayment) }}"
                      method="POST"
                      class="space-y-7">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="amount_paid"
                               class="block font-medium text-sm text-[#F5F1E6] mb-3">
                            Amount Paid (₱)
                        </label>

                        <input type="number"
                               name="amount_paid"
                               id="amount_paid"
                               value="{{ old('amount_paid', $finePayment->amount_paid) }}"
                               min="0"
                               step="0.01"
                               required
                               class="w-full px-4 py-3 bg-[#1B4B46] text-[#F5F1E6] border border-[#3C6B64] rounded-lg shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]">
                    </div>

                    <div>
                        <label for="payment_date"
                               class="block font-medium text-sm text-[#F5F1E6] mb-3">
                            Payment Date
                        </label>

                        <input type="date"
                               name="payment_date"
                               id="payment_date"
                               value="{{ old('payment_date', $finePayment->payment_date?->format('Y-m-d')) }}"
                               style="color-scheme: dark;"
                               class="w-full px-4 py-3 bg-[#1B4B46] text-[#F5F1E6] border border-[#3C6B64] rounded-lg shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]">
                    </div>

                    <div>
                        <label for="payment_method"
                               class="block font-medium text-sm text-[#F5F1E6] mb-3">
                            Payment Method
                        </label>

                        <select name="payment_method"
                                id="payment_method"
                                class="w-full px-4 py-3 bg-[#1B4B46] text-[#F5F1E6] border border-[#3C6B64] rounded-lg shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]">
                            <option value="">Select payment method</option>
                            <option value="cash" @selected(old('payment_method', $finePayment->payment_method) === 'cash')>Cash</option>
                            <option value="gcash" @selected(old('payment_method', $finePayment->payment_method) === 'gcash')>GCash</option>
                            <option value="bank_transfer" @selected(old('payment_method', $finePayment->payment_method) === 'bank_transfer')>Bank Transfer</option>
                            <option value="card" @selected(old('payment_method', $finePayment->payment_method) === 'card')>Card</option>
                        </select>
                    </div>

                    <div>
                        <label for="notes"
                               class="block font-medium text-sm text-[#F5F1E6] mb-3">
                            Notes
                        </label>

                        <textarea name="notes"
                                  id="notes"
                                  rows="4"
                                  class="w-full px-4 py-3 bg-[#1B4B46] text-[#F5F1E6] border border-[#3C6B64] rounded-lg shadow-sm focus:border-[#F4B13B] focus:ring-[#F4B13B]">{{ old('notes', $finePayment->notes) }}</textarea>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 pt-4">
                        <button type="submit"
                                class="px-6 py-3 bg-[#F4B13B] text-[#153F3B] font-semibold rounded-lg hover:bg-[#E5A12D] transition">
                            Update Payment
                        </button>

                        <a href="{{ route('fine-payments.index') }}"
                           class="px-6 py-3 bg-[#2C5D57] text-[#F5F1E6] font-semibold rounded-lg hover:bg-[#3C6B64] transition">
                            Cancel
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
