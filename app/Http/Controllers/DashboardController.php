<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $bookModel = 'App\\Models\\Book';
        $memberModel = 'App\\Models\\LibraryMember';
        $borrowingModel = 'App\\Models\\Borrowing';

        $hasBooks = class_exists($bookModel) && Schema::hasTable('books');
        $hasMembers = class_exists($memberModel) && Schema::hasTable('library_members');
        $hasBorrowings = class_exists($borrowingModel) && Schema::hasTable('borrowings');

        $months = collect(range(5, 0))
            ->map(fn (int $monthsAgo): Carbon => now()->startOfMonth()->subMonths($monthsAgo));

        $borrowingsByMonth = collect();

        if ($hasBorrowings) {
            // shortcut: group six months of loan dates in PHP; move aggregation into the database if this grows materially.
            $borrowingsByMonth = $borrowingModel::query()
                ->whereBetween('borrowed_at', [$months->first()->toDateString(), now()->toDateString()])
                ->get(['borrowed_at'])
                ->countBy(fn ($borrowing): string => Carbon::parse($borrowing->borrowed_at)->format('Y-m'));
        }

        return view('dashboard', [
            'bookCount' => $hasBooks ? $bookModel::query()->count() : 0,
            'memberCount' => $hasMembers ? $memberModel::query()->count() : 0,
            'openLoanCount' => $hasBorrowings
                ? $borrowingModel::query()->where('status', 'borrowed')->count()
                : 0,
            'overdueLoanCount' => $hasBorrowings
                ? $borrowingModel::query()->where('status', 'borrowed')->whereDate('due_at', '<', today())->count()
                : 0,
            'modulesReady' => $hasBooks && $hasMembers && $hasBorrowings,
            'chartData' => [
                'labels' => $months->map(fn (Carbon $month): string => $month->format('M'))->all(),
                'values' => $months->map(fn (Carbon $month): int => $borrowingsByMonth->get($month->format('Y-m'), 0))->all(),
            ],
        ]);
    }
}
