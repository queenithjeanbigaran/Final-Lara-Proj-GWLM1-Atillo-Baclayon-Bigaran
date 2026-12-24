<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Fine Payments
            </h2>

            <a href="{{ route('fine-payments.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Record Fine Payment
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Member</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Book</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fine Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount Paid</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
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
                                           class="text-blue-600 hover:underline mr-2">View</a>

                                        <a href="{{ route('fine-payments.edit', $finePayment) }}"
                                           class="text-indigo-600 hover:underline mr-2">Edit</a>

                                        <form action="{{ route('fine-payments.destroy', $finePayment) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Delete this fine payment record?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="text-red-600 hover:underline">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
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