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

        // sample books.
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

        $additionalBooks = [
            ['9780000000006', 'The Lighthouse Map', 'M. Dizon', $fiction, 4],
            ['9780000000007', 'Data Structures in Practice', 'A. Lim', $science, 3],
            ['9780000000008', 'A Brief History of Luzon', 'C. Mendoza', $history, 2],
            ['9780000000009', 'Research Methods for Students', 'T. Navarro', $reference, 5],
            ['9780000000010', 'Everyday Economics', 'P. Aquino', $nonFiction, 3],
            ['9780000000011', 'The Last Paper Crane', 'R. Villanueva', $fiction, 2],
            ['9780000000012', 'Environmental Science Today', 'J. Flores', $science, 4],
            ['9780000000013', 'Philippine Cities and Towns', 'E. Santiago', $history, 3],
            ['9780000000014', 'World Atlas and Gazetteer', 'S. Castillo', $reference, 4],
            ['9780000000015', 'Community and Culture', 'L. Bautista', $nonFiction, 2],
            ['9780000000016', 'Beneath the Mango Tree', 'K. Salazar', $fiction, 3],
            ['9780000000017', 'Programming Logic Essentials', 'D. Ramos', $science, 4],
            ['9780000000018', 'Stories from the Archipelago', 'F. Navarro', $history, 3],
            ['9780000000019', 'Academic Writing Handbook', 'R. Torres', $reference, 5],
            ['9780000000020', 'The Sociology of Everyday Life', 'V. Mercado', $nonFiction, 2],
        ];

        foreach ($additionalBooks as [$isbn, $title, $author, $category, $copies]) {
            $books[] = Book::firstOrCreate(
                ['isbn' => $isbn],
                [
                    'title' => $title,
                    'author' => $author,
                    'book_category_id' => $category->id,
                    'total_copies' => $copies,
                ]
            );
        }

        // sample library members.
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

        $additionalMembers = [
            ['DEMO-STU-004', 'Lian Torres', 'lian.torres@demo.test', '09170000006', $student],
            ['DEMO-STU-005', 'Carlo Bautista', 'carlo.bautista@demo.test', '09170000007', $student],
            ['DEMO-INS-003', 'Teresa Castillo', 'teresa.castillo@demo.test', '09170000008', $instructor],
            ['DEMO-STU-006', 'Nina Mercado', 'nina.mercado@demo.test', '09170000009', $student],
            ['DEMO-STU-007', 'Paolo Mendoza', 'paolo.mendoza@demo.test', '09170000010', $student],
            ['DEMO-STU-008', 'Jessa Ramos', 'jessa.ramos@demo.test', '09170000011', $student],
            ['DEMO-INS-004', 'Rafael Lim', 'rafael.lim@demo.test', '09170000012', $instructor],
            ['DEMO-STU-009', 'Miguel Aquino', 'miguel.aquino@demo.test', '09170000013', $student],
            ['DEMO-STU-010', 'Alyssa Flores', 'alyssa.flores@demo.test', '09170000014', $student],
            ['DEMO-STU-011', 'Ethan Santiago', 'ethan.santiago@demo.test', '09170000015', $student],
            ['DEMO-INS-005', 'Luis Navarro', 'luis.navarro@demo.test', '09170000016', $instructor],
            ['DEMO-STU-012', 'Carla Salazar', 'carla.salazar@demo.test', '09170000017', $student],
            ['DEMO-STU-013', 'Hannah Reyes', 'hannah.reyes@demo.test', '09170000018', $student],
            ['DEMO-STU-014', 'Gabriel Dizon', 'gabriel.dizon@demo.test', '09170000019', $student],
            ['DEMO-INS-006', 'Mara Villanueva', 'mara.villanueva@demo.test', '09170000020', $instructor],
        ];

        foreach ($additionalMembers as [$code, $name, $email, $phone, $type]) {
            $members[] = LibraryMember::firstOrCreate(
                ['member_code' => $code],
                [
                    'full_name' => $name,
                    'email' => $email,
                    'contact_number' => $phone,
                    'member_type_id' => $type->id,
                ]
            );
        }

        // sample reservations.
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
                ],
                [
                    'reservation_date' => $date,
                    'expires_at' => $expires,
                    'status' => $status,
                    'notes' => 'Sample reservation record.',
                ]
            );
        }

        $additionalReservations = [
            [$members[5], $books[6], '2026-12-24', '2027-01-03', 'pending', 'Requested for a research paper.'],
            [$members[6], $books[7], '2026-12-18', '2026-12-30', 'approved', 'Hold at the circulation desk.'],
            [$members[7], $books[8], '2026-11-15', '2026-11-25', 'fulfilled', 'Collected by the member.'],
            [$members[8], $books[9], '2026-12-10', '2026-12-20', 'cancelled', 'Member no longer needs the book.'],
            [$members[9], $books[10], '2026-12-26', '2027-01-05', 'pending', 'Requested for class reading.'],
            [$members[10], $books[11], '2026-12-12', '2026-12-22', 'fulfilled', 'Collected by the member.'],
            [$members[11], $books[12], '2026-12-20', '2026-12-30', 'approved', 'Waiting for pickup.'],
            [$members[12], $books[13], '2026-12-05', '2026-12-15', 'cancelled', 'Duplicate request cancelled.'],
            [$members[13], $books[14], '2026-12-27', '2027-01-06', 'pending', 'Requested for a class project.'],
            [$members[14], $books[15], '2026-12-02', '2026-12-12', 'fulfilled', 'Collected by the member.'],
            // Older reservation history.
            [$members[2], $books[4], '2026-01-12', '2026-01-22', 'fulfilled', 'Collected for winter reading.'],
            [$members[4], $books[1], '2026-02-03', '2026-02-13', 'cancelled', 'Member withdrew the request.'],
            [$members[6], $books[9], '2026-03-10', '2026-03-20', 'fulfilled', 'Picked up on time.'],
            [$members[9], $books[2], '2026-04-01', '2026-04-10', 'pending', 'Awaiting staff approval.'],
            [$members[12], $books[11], '2026-05-15', '2026-05-25', 'approved', 'Ready for pickup.'],
            [$members[17], $books[5], '2026-06-20', '2026-06-30', 'cancelled', 'Book no longer available.'],
        ];

        foreach ($additionalReservations as [$member, $book, $date, $expires, $status, $notes]) {
            Reservation::firstOrCreate(
                [
                    'library_member_id' => $member->id,
                    'book_id' => $book->id,
                ],
                [
                    'reservation_date' => $date,
                    'expires_at' => $expires,
                    'status' => $status,
                    'notes' => $notes,
                ]
            );
        }

        // sample borrowing records.
        $borrowings = [
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[0]->id,
                    'book_id' => $books[0]->id,
                ],
                [
                    'borrowed_at' => '2026-11-20',
                    'due_at' => '2026-11-30',
                    'returned_at' => '2026-12-04',
                    'status' => 'returned',
                ]
            ),
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[1]->id,
                    'book_id' => $books[1]->id,
                ],
                [
                    'borrowed_at' => '2026-11-25',
                    'due_at' => '2026-12-05',
                    'returned_at' => '2026-12-07',
                    'status' => 'returned',
                ]
            ),
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[2]->id,
                    'book_id' => $books[2]->id,
                ],
                [
                    'borrowed_at' => '2026-12-20',
                    'due_at' => '2027-01-03',
                    'returned_at' => null,
                    'status' => 'borrowed',
                ]
            ),
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[3]->id,
                    'book_id' => $books[3]->id,
                ],
                [
                    'borrowed_at' => '2026-12-22',
                    'due_at' => '2027-01-05',
                    'returned_at' => null,
                    'status' => 'borrowed',
                ]
            ),
            Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[4]->id,
                    'book_id' => $books[4]->id,
                ],
                [
                    'borrowed_at' => '2026-12-23',
                    'due_at' => '2027-01-06',
                    'returned_at' => null,
                    'status' => 'borrowed',
                ]
            ),
        ];

        $additionalBorrowings = [
            [5, 5, '2026-07-12', '2026-07-26', '2026-07-24', 'returned'],
            [6, 6, '2026-08-08', '2026-08-22', '2026-08-21', 'returned'],
            [7, 7, '2026-09-03', '2026-09-17', '2026-09-20', 'returned'],
            [8, 8, '2026-09-15', '2026-09-29', '2026-10-02', 'returned'],
            [9, 9, '2026-10-01', '2026-10-15', '2026-10-14', 'returned'],
            [10, 10, '2026-10-28', '2026-11-11', '2026-11-16', 'returned'],
            [11, 11, '2026-11-10', '2026-11-24', '2026-11-26', 'returned'],
            [12, 12, '2026-11-22', '2026-12-06', null, 'borrowed'],
            [13, 13, '2026-12-01', '2026-12-15', null, 'borrowed'],
            [14, 14, '2026-12-17', '2026-12-31', null, 'borrowed'],
            [15, 15, '2026-12-18', '2027-01-01', null, 'borrowed'],
            [16, 16, '2026-12-20', '2027-01-03', null, 'borrowed'],
            [17, 17, '2026-12-22', '2027-01-05', null, 'borrowed'],
            [18, 18, '2026-12-23', '2027-01-06', null, 'borrowed'],
            [19, 19, '2026-12-24', '2027-01-07', null, 'borrowed'],
            // Older borrowing history.
            [19, 1, '2026-01-10', '2026-01-24', '2026-01-22', 'returned'],
            [1, 6, '2026-02-05', '2026-02-19', '2026-02-20', 'returned'],
            [3, 12, '2026-03-01', '2026-03-15', '2026-03-18', 'returned'],
            [6, 2, '2026-03-20', '2026-04-03', null, 'borrowed'],
            [9, 15, '2026-04-10', '2026-04-24', '2026-04-25', 'returned'],
            [12, 8, '2026-05-05', '2026-05-19', null, 'borrowed'],
            [15, 3, '2026-06-01', '2026-06-15', '2026-06-14', 'returned'],
            [18, 14, '2026-06-18', '2026-07-02', null, 'borrowed'],
        ];

        foreach ($additionalBorrowings as [$memberIndex, $bookIndex, $borrowedAt, $dueAt, $returnedAt, $status]) {
            $borrowings[] = Borrowing::firstOrCreate(
                [
                    'library_member_id' => $members[$memberIndex]->id,
                    'book_id' => $books[$bookIndex]->id,
                ],
                [
                    'borrowed_at' => $borrowedAt,
                    'due_at' => $dueAt,
                    'returned_at' => $returnedAt,
                    'status' => $status,
                ]
            );
        }

        // sample fine payments.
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

        $additionalFinePayments = [
            [$borrowings[7], 15.00, 15.00, '2026-09-20', 'cash', 'paid', 'Paid in full at return.'],
            [$borrowings[8], 15.00, 5.00, '2026-10-02', 'gcash', 'partial', 'Partial payment received.'],
            [$borrowings[10], 25.00, 0.00, null, null, 'unpaid', 'Outstanding balance after return.'],
            [$borrowings[11], 10.00, 10.00, '2026-11-26', 'cash', 'paid', 'Paid in full at return.'],
            // Fines for the older borrowing history.
            [$borrowings[21], 12.00, 12.00, '2026-01-22', 'cash', 'paid', 'Overdue fine settled at return.'],
            [$borrowings[22], 8.00, 8.00, '2026-02-20', 'gcash', 'paid', 'Paid in full at return.'],
            [$borrowings[23], 20.00, 10.00, '2026-03-18', 'cash', 'partial', 'Partial payment, balance remains.'],
            [$borrowings[25], 18.00, 18.00, '2026-04-25', 'gcash', 'paid', 'Cleared upon return.'],
            [$borrowings[27], 6.00, 6.00, '2026-06-14', 'cash', 'paid', 'Small overdue fine paid.'],
        ];

        foreach ($additionalFinePayments as [$borrowing, $fineAmount, $amountPaid, $paymentDate, $paymentMethod, $status, $notes]) {
            FinePayment::firstOrCreate(
                ['borrowing_id' => $borrowing->id],
                [
                    'fine_amount' => $fineAmount,
                    'amount_paid' => $amountPaid,
                    'payment_date' => $paymentDate,
                    'payment_method' => $paymentMethod,
                    'status' => $status,
                    'notes' => $notes,
                ]
            );
        }
    }
}
