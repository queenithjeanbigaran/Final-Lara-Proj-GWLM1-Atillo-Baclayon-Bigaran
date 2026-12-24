<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\LibraryMember;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with(['book', 'libraryMember'])
            ->latest()
            ->paginate(10);

        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $books = Book::orderBy('title')->get();
        $members = LibraryMember::orderBy('full_name')->get();

        return view('reservations.create', compact('books', 'members'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'library_member_id' => ['required', 'exists:library_members,id'],
            'book_id' => ['required', 'exists:books,id'],
            'reservation_date' => ['required', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:reservation_date'],
            'status' => ['required', Rule::in(['pending', 'approved', 'cancelled', 'fulfilled'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Reservation::create($validated);

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation created successfully.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['book', 'libraryMember']);

        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $books = Book::orderBy('title')->get();
        $members = LibraryMember::orderBy('full_name')->get();

        return view('reservations.edit', compact('reservation', 'books', 'members'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'library_member_id' => ['required', 'exists:library_members,id'],
            'book_id' => ['required', 'exists:books,id'],
            'reservation_date' => ['required', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:reservation_date'],
            'status' => ['required', Rule::in(['pending', 'approved', 'cancelled', 'fulfilled'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $reservation->update($validated);

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation updated successfully.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')
            ->with('success', 'Reservation deleted successfully.');
    }
}