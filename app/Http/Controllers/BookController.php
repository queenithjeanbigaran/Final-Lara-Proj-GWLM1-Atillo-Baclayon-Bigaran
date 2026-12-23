<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Borrowing;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $books = Book::with('category')->when($q, fn ($b) => $b->where(fn ($s) => $s->where('title', 'like', "%{$q}%")->orWhere('author', 'like', "%{$q}%")->orWhere('isbn', 'like', "%{$q}%")->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"))))->latest()->paginate(10)->withQueryString();

        return view('member2.books.index', compact('books', 'q'));
    }

    public function create(): View
    {
        return view('member2.books.create', ['categories' => BookCategory::orderBy('name')->get()]);
    }

    public function store(StoreBookRequest $request): RedirectResponse
    {
        Book::create($request->validated());

        return redirect()->route('books.index')->with('success', 'Book added to the catalog.');
    }

    public function show(Book $book): View
    {
        $book->load('category');

        return view('member2.books.show', compact('book'));
    }

    public function edit(Book $book): View
    {
        return view('member2.books.edit', ['book' => $book, 'categories' => BookCategory::orderBy('name')->get()]);
    }

    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $book->update($request->validated());

        return redirect()->route('books.index')->with('success', 'Book details updated.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        // Member 3's borrowing module may reference this book; never delete a book with circulation history.
        if (class_exists(Borrowing::class) && Borrowing::where('book_id', $book->id)->exists()) {
            return back()->with('error', 'This book has borrowing records and cannot be deleted.');
        }
        if (class_exists(Reservation::class) && Reservation::where('book_id', $book->id)->exists()) {
            return back()->with('error', 'This book has reservation records and cannot be deleted.');
        }
        $book->delete();

        return back()->with('success','Book deleted.');
    }
}
