<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Borrowing;
use App\Models\FinePayment;
use App\Models\LibraryMember;
use App\Models\MemberType;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class Member3Seeder extends Seeder
{
    public function run(): void
    {
        // Get existing categories and member types.
        $fiction = BookCategory::where('name', 'Fiction')->firstOrFail();
        $science = BookCategory::where('name', 'Science and Technology')->firstOrFail();
        $history = BookCategory::where('name', 'History')->firstOrFail();
        $reference = BookCategory::where('name', 'Reference')->firstOrFail();
        $nonFiction = BookCategory::where('name', 'Non-Fiction')->firstOrFail();

        $student = MemberType::where('code', 'STUDENT')->firstOrFail();
        $instructor = MemberType::where('code', 'INSTRUCTOR')->firstOrFail();

        //sample books.
        $books = [
            Book::firstOrCreate(
                ['isbn' => '9780000000001'],
                [
                    'title' => 'The Garden of Secrets',
                    'author' => 'L. Rivera',
                    'book_category_id' => $fiction->id,
                    'total_copies' => 3,
                ]
            ),
            Book::firstOrCreate(
                ['isbn' => '9780000000002'],
                [
                    'title' => 'Computer Fundamentals',
                    'author' => 'J. Santos',
                    'book_category_id' => $science->id,
                    'total_copies' => 3,
                ]
            ),
            Book::firstOrCreate(
                ['isbn' => '9780000000003'],
                [
                    'title' => 'Philippine Heritage',
                    'author' => 'M. Reyes',
                    'book_category_id' => $history->id,
                    'total_copies' => 3,
                ]
            ),
            Book::firstOrCreate(
                ['isbn' => '9780000000004'],
                [
                    'title' => 'The World Encyclopedia',
                    'author' => 'R. Cruz',
                    'book_category_id' => $reference->id,
                    'total_copies' => 3,
                ]
            ),
            Book::firstOrCreate(
                ['isbn' => '9780000000005'],
                [
                    'title' => 'Understanding Society',
                    'author' => 'A. Garcia',
                    'book_category_id' => $nonFiction->id,
                    'total_copies' => 3,
                ]
            ),
        ];

        //sample library members.
        $members = [
            LibraryMember::firstOrCreate(
                ['member_code' => 'DEMO-STU-001'],
                [
                    'full_name' => 'Alex Rivera',
                    'email' => 'alex.rivera@demo.test',
                    'contact_number' => '09170000001',
                    'member_type_id' => $student->id,
                ]
            ),
            LibraryMember::firstOrCreate(
                ['member_code' => 'DEMO-INS-001'],
                [
                    'full_name' => 'Angela Cruz',
                    'email' => 'angela.cruz@demo.test',
                    'contact_number' => '09170000002',
                    'member_type_id' => $instructor->id,
                ]
            ),
            LibraryMember::firstOrCreate(
                ['member_code' => 'DEMO-STU-002'],
                [
                    'full_name' => 'Mark Santos',
                    'email' => 'mark.santos@demo.test',
                    'contact_number' => '09170000003',
                    'member_type_id' => $student->id,
                ]
            ),
            LibraryMember::firstOrCreate(
                ['member_code' => 'DEMO-STU-003'],
                [
                    'full_name' => 'Bea Garcia',
                    'email' => 'bea.garcia@demo.test',
                    'contact_number' => '09170000004',
                    'member_type_id' => $student->id,
                ]
            ),
            LibraryMember::firstOrCreate(
                ['member_code' => 'DEMO-INS-002'],
                [
                    'full_name' => 'Daniel Reyes',
                    'email' => 'daniel.reyes@demo.test',
                    'contact_number' => '09170000005',
                    'member_type_id' => $instructor->id,
                ]
            ),
        ];

        //sample reservations.
        $reservations = [
            [$members[0], $books[0], '2026-12-20', '2026-12-30', 'pending'],
            [$members[1], $books[1], '2026-12-21', '2026-12-31', 'approved'],
            [$members[2], $books[2], '2026-12-22', '2027-01-01', 'fulfilled'],
            [$members[3], $books[3], '2026-12-23', '2027-01-02', 'cancelled'],
        ];

        foreach ($reservations as [$member, $book, $date, $expires, $status]) {
            Reservation::firstOrCreate(
                [
                    'library_member_id' => $member->id,
                    'book_id' => $book->id,
                    'reservation_date' => $date,
                ],
                [
                    'expires_at' => $expires,
                    'status' => $status,
                    'notes' => 'Sample reservation record.',
                ]
            );
        }

        //sample borrowing records.
        $borrowings = [
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[0]->id,
                    'book_id' => $books[0]->id,
                    'borrowed_at' => '2026-11-20',
                ],
                [
                    'due_at' => '2026-11-30',
                    'returned_at' => '2026-12-04',
                    'status' => 'returned',
                ]
            ),
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[1]->id,
                    'book_id' => $books[1]->id,
                    'borrowed_at' => '2026-11-25',
                ],
                [
                    'due_at' => '2026-12-05',
                    'returned_at' => '2026-12-07',
                    'status' => 'returned',
                ]
            ),
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[2]->id,
                    'book_id' => $books[2]->id,
                    'borrowed_at' => '2026-12-20',
                ],
                [
                    'due_at' => '2027-01-03',
                    'returned_at' => null,
                    'status' => 'borrowed',
                ]
            ),
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[3]->id,
                    'book_id' => $books[3]->id,
                    'borrowed_at' => '2026-12-22',
                ],
                [
                    'due_at' => '2027-01-05',
                    'returned_at' => null,
                    'status' => 'borrowed',
                ]
            ),
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[4]->id,
                    'book_id' => $books[4]->id,
                    'borrowed_at' => '2026-12-23',
                ],
                [
                    'due_at' => '2027-01-06',
                    'returned_at' => null,
                    'status' => 'borrowed',
                ]
            ),
        ];

        //sample fine payments.
        FinePayment::firstOrCreate(
            ['borrowing_id' => $borrowings[0]->id],
            [
                'fine_amount' => 20.00,
                'amount_paid' => 20.00,
                'payment_date' => '2026-12-04',
                'payment_method' => 'cash',
                'status' => 'paid',
                'notes' => 'Sample fully paid fine.',
            ]
        );

        FinePayment::firstOrCreate(
            ['borrowing_id' => $borrowings[1]->id],
            [
                'fine_amount' => 10.00,
                'amount_paid' => 5.00,
                'payment_date' => '2026-12-07',
                'payment_method' => 'gcash',
                'status' => 'partial',
                'notes' => 'Sample partial fine payment.',
            ]
        );
    }
}
