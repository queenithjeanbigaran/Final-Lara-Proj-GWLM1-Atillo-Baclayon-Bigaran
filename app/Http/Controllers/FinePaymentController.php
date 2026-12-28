<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\FinePayment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class FinePaymentController extends Controller
{
    private const FINE_PER_DAY = 5.00;

    public function index()
    {
        $finePayments = FinePayment::with([
            'borrowing.book',
            'borrowing.libraryMember',
        ])->latest()->paginate(10);

        return view('fine-payments.index', compact('finePayments'));
    }

    public function create()
    {
        $borrowings = Borrowing::with(['book', 'libraryMember'])
            ->whereDoesntHave('finePayment')
            ->get()
            ->filter(fn ($borrowing) => $this->calculateFine($borrowing) > 0);

        return view('fine-payments.create', compact('borrowings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'borrowing_id' => [
                'required',
                'exists:borrowings,id',
                'unique:fine_payments,borrowing_id',
            ],
            'amount_paid' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => [
                'nullable',
                'in:cash,gcash,bank_transfer,card',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $borrowing = Borrowing::findOrFail($validated['borrowing_id']);
        $fineAmount = $this->calculateFine($borrowing);

        if ($fineAmount <= 0) {
            throw ValidationException::withMessages([
                'borrowing_id' => 'This borrowing has no overdue fine.',
            ]);
        }

        if ($validated['amount_paid'] > $fineAmount) {
            throw ValidationException::withMessages([
                'amount_paid' => 'Payment cannot exceed the fine amount.',
            ]);
        }

        $validated['fine_amount'] = $fineAmount;
        $validated['status'] = $this->paymentStatus(
            (float) $validated['amount_paid'],
            $fineAmount
        );

        FinePayment::create($validated);

        return redirect()->route('fine-payments.index')
            ->with('success', 'Fine payment record created successfully.');
    }

    public function show(FinePayment $finePayment)
    {
        $finePayment->load([
            'borrowing.book',
            'borrowing.libraryMember',
        ]);

        return view('fine-payments.show', compact('finePayment'));
    }

    public function edit(FinePayment $finePayment)
    {
        $finePayment->load('borrowing');

        return view('fine-payments.edit', compact('finePayment'));
    }

    public function update(Request $request, FinePayment $finePayment)
    {
        $validated = $request->validate([
            'amount_paid' => ['required', 'numeric', 'decimal:0,2', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => [
                'nullable',
                'in:cash,gcash,bank_transfer,card',
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $fineAmount = $this->calculateFine($finePayment->borrowing);

        if ($validated['amount_paid'] > $fineAmount) {
            throw ValidationException::withMessages([
                'amount_paid' => 'Payment cannot exceed the fine amount.',
            ]);
        }

        $validated['fine_amount'] = $fineAmount;
        $validated['status'] = $this->paymentStatus(
            (float) $validated['amount_paid'],
            $fineAmount
        );

        $finePayment->update($validated);

        return redirect()->route('fine-payments.index')
            ->with('success', 'Fine payment record updated successfully.');
    }

    public function destroy(FinePayment $finePayment)
    {
        $finePayment->delete();

        return redirect()->route('fine-payments.index')
            ->with('success', 'Fine payment record deleted successfully.');
    }

    private function calculateFine(Borrowing $borrowing): float
    {
        $endDate = $borrowing->returned_at ?? now()->toDateString();

        $overdueDays = max(
            0,
            (int) $borrowing->due_at->diffInDays(
                Carbon::parse($endDate),
                false
            )
        );

        return round($overdueDays * self::FINE_PER_DAY, 2);
    }

    private function paymentStatus(float $amountPaid, float $fineAmount): string
    {
        if ($amountPaid <= 0) {
            return 'unpaid';
        }

        if ($amountPaid >= $fineAmount) {
            return 'paid';
        }

        return 'partial';
    }
}
