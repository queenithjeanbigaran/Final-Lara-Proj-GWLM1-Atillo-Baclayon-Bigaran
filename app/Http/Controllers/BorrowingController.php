<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\LibraryMember;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['book', 'libraryMember', 'finePayment'])
            ->latest()
            ->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $books = $this->booksWithAvailability();
        $members = LibraryMember::orderBy('full_name')->get();

        return view('borrowings.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'library_member_id' => ['required', 'exists:library_members,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrowed_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:borrowed_at'],
        ]);

        DB::transaction(function () use ($validated): void {
            $member = LibraryMember::with('memberType')
                ->lockForUpdate()
                ->findOrFail($validated['library_member_id']);

            $activeBorrowings = Borrowing::where('library_member_id', $member->id)
                ->where('status', 'borrowed')
                ->count();

            if ($activeBorrowings >= $member->memberType->borrow_limit) {
                throw ValidationException::withMessages([
                    'library_member_id' => 'This member has reached their borrowing limit of '
                        .$member->memberType->borrow_limit.' books.',
                ]);
            }

            if ($this->availableCopies((int) $validated['book_id']) < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'This book has no available copies.',
                ]);
            }

            $validated['status'] = 'borrowed';

            Borrowing::create($validated);
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing record created successfully.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['book', 'libraryMember']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        $books = $this->booksWithAvailability();
        $members = LibraryMember::orderBy('full_name')->get();

        return view('borrowings.edit', compact('borrowing', 'books', 'members'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Returned borrowing records cannot be edited.');
        }

        $validated = $request->validate([
            'library_member_id' => ['required', 'exists:library_members,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrowed_at' => ['required', 'date'],
            'due_at' => ['required', 'date', 'after_or_equal:borrowed_at'],
        ]);

        DB::transaction(function () use ($validated, $borrowing): void {
            $member = LibraryMember::with('memberType')
                ->lockForUpdate()
                ->findOrFail($validated['library_member_id']);

            $activeBorrowings = Borrowing::where('library_member_id', $member->id)
                ->where('status', 'borrowed')
                ->where('id', '!=', $borrowing->id)
                ->count();

            if ($activeBorrowings >= $member->memberType->borrow_limit) {
                throw ValidationException::withMessages([
                    'library_member_id' => 'This member has reached their borrowing limit of '
                        .$member->memberType->borrow_limit.' books.',
                ]);
            }

            if ($this->availableCopies(
                (int) $validated['book_id'],
                $borrowing->id
            ) < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'This book has no available copies.',
                ]);
            }

            $borrowing->update($validated);
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing record updated successfully.');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')
                ->with('error', 'This book has already been returned.');
        }

        $borrowing->update([
            'returned_at' => now()->toDateString(),
            'status' => 'returned',
        ]);

        return redirect()->route('borrowings.index')
            ->with('success', 'Book returned successfully.');
    }

    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'returned') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Return the book before deleting its borrowing record.');
        }

        if ($borrowing->finePayment()->exists()) {
            return redirect()->route('borrowings.index')
                ->with('error', 'Borrowings with fine payments cannot be deleted.');
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing record deleted successfully.');
    }

    private function availableCopies(int $bookId, ?int $ignoreBorrowingId = null): int
    {
        $book = Book::query()->lockForUpdate()->findOrFail($bookId);

        $activeBorrowings = Borrowing::where('book_id', $bookId)
            ->where('status', 'borrowed')
            ->when(
                $ignoreBorrowingId,
                fn ($query) => $query->where('id', '!=', $ignoreBorrowingId)
            )
            ->count();

        return max(0, (int) $book->total_copies - $activeBorrowings);
    }

    private function booksWithAvailability(): Collection
    {
        return Book::withCount([
            'borrowings as active_borrowings_count' => fn ($query) => $query->where('status', 'borrowed'),
        ])->orderBy('title')->get();
    }
}
