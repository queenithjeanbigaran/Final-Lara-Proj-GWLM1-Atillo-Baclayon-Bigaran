<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookCategoryRequest;
use App\Http\Requests\UpdateBookCategoryRequest;
use App\Models\BookCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $categories = BookCategory::query()->withCount('books')->when($q, fn ($b) => $b->where('name', 'like', "%{$q}%"))->orderBy('name')->paginate(10)->withQueryString();

        return view('member2.categories.index', compact('categories', 'q'));
    }

    public function create(): View
    {
        return view('member2.categories.create');
    }

    public function store(StoreBookCategoryRequest $request): RedirectResponse
    {
        BookCategory::create($request->validated());

        return redirect()->route('book-categories.index')->with('success', 'Book category created.');
    }

    public function show(BookCategory $book_category): View
    {
        $book_category->loadCount('books');

        return view('member2.categories.show', ['category' => $book_category]);
    }

    public function edit(BookCategory $book_category): View
    {
        return view('member2.categories.edit', ['category' => $book_category]);
    }

    public function update(UpdateBookCategoryRequest $request, BookCategory $book_category): RedirectResponse
    {
        $book_category->update($request->validated());

        return redirect()->route('book-categories.index')->with('success', 'Book category updated.');
    }

    public function destroy(BookCategory $book_category): RedirectResponse
    {
        if ($book_category->books()->exists()) {
            return back()->with('error', 'This category is assigned to books. Reassign those books before deleting it.');
        }
        $book_category->delete();

        return back()->with('success', 'Book category deleted.');
    }
}
