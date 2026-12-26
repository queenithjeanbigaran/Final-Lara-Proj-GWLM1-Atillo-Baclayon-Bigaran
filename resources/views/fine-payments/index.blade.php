<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl leading-tight" style="color: #F5F1E6;">
                Fine Payments
            </h2>

            <a href="{{ route('fine-payments.create') }}"
               class="px-4 py-2 rounded-lg font-semibold transition"
               style="background-color: #F4B13B; color: #153F3B;"
               onmouseover="this.style.backgroundColor='#E5A12D'"
               onmouseout="this.style.backgroundColor='#F4B13B'">
                Record Fine Payment
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 rounded-lg" style="background-color: #D1FAE5; color: #065F46;">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 rounded-lg" style="background-color: #FEE2E2; color: #991B1B;">
                    {{ session('error') }}
                </div>
            @endif

            <div class="shadow-sm rounded-lg overflow-hidden" style="background-color: #153F3B; color: #F5F1E6;">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y" style="border-color: #3C6B64;">
                        <thead style="background-color: #1B4B46;">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase" style="color: #F4B13B;">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase" style="color: #F4B13B;">Book</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase" style="color: #F4B13B;">Fine Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase" style="color: #F4B13B;">Amount Paid</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase" style="color: #F4B13B;">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold uppercase" style="color: #F4B13B;">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y" style="background-color: #1B4B46; border-color: #3C6B64;">
                            @forelse ($finePayments as $finePayment)
                                <tr>
                                    <td class="px-6 py-4">
                                        {{ $finePayment->borrowing->libraryMember->full_name }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ $finePayment->borrowing->book->title }}
                                    </td>

                                    <td class="px-6 py-4">
                                        ₱{{ number_format($finePayment->fine_amount, 2) }}
                                    </td>

                                    <td class="px-6 py-4">
                                        ₱{{ number_format($finePayment->amount_paid, 2) }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 rounded text-xs font-semibold
                                            {{ $finePayment->status === 'paid' ? 'bg-green-100 text-green-800' :
                                            ($finePayment->status === 'partial' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($finePayment->status) }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('fine-payments.show', $finePayment) }}"
                                           class="font-semibold hover:underline mr-2"
                                           style="color: #F4B13B;">View</a>

                                        <a href="{{ route('fine-payments.edit', $finePayment) }}"
                                           class="font-semibold hover:underline mr-2"
                                           style="color: #FCD34D;">Edit</a>

                                        <form action="{{ route('fine-payments.destroy', $finePayment) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Delete this fine payment record?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="font-semibold hover:underline"
                                                    style="color: #FCA5A5;">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center" style="color: #B8C8C0;">
                                        No fine payment records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $finePayments->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
