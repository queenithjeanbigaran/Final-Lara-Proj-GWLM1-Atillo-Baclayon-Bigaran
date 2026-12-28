<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\Borrowing;
use App\Models\FinePayment;
use App\Models\LibraryMember;
use App\Models\MemberType;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\Member2Seeder;
use Database\Seeders\Member3Seeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Member3RoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_cannot_delete_member_three_records(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = $this->createMember();
        $book = $this->createBook();
        $reservation = Reservation::create([
            'library_member_id' => $member->id,
            'book_id' => $book->id,
            'reservation_date' => now()->toDateString(),
            'status' => 'pending',
        ]);
        $borrowing = $this->createBorrowing($member, $book, 'returned');
        $finePayment = $this->createFinePayment($borrowing);

        $this->actingAs($staff);

        $this->delete(route('reservations.destroy', $reservation))->assertForbidden();
        $this->delete(route('borrowings.destroy', $borrowing))->assertForbidden();
        $this->delete(route('fine-payments.destroy', $finePayment))->assertForbidden();

        $this->assertModelExists($reservation);
        $this->assertModelExists($borrowing);
        $this->assertModelExists($finePayment);
    }

    public function test_admin_gets_a_message_when_deleting_a_borrowing_with_a_fine_payment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $borrowing = $this->createBorrowing($this->createMember(), $this->createBook(), 'returned');
        $this->createFinePayment($borrowing);

        $this->actingAs($admin)
            ->from(route('borrowings.index'))
            ->delete(route('borrowings.destroy', $borrowing))
            ->assertRedirect(route('borrowings.index'))
            ->assertSessionHas('error', 'Borrowings with fine payments cannot be deleted.');

        $this->assertModelExists($borrowing);
    }

    public function test_admin_can_delete_reservations_and_fine_payments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $member = $this->createMember();
        $book = $this->createBook();
        $reservation = Reservation::create([
            'library_member_id' => $member->id,
            'book_id' => $book->id,
            'reservation_date' => now()->toDateString(),
            'status' => 'pending',
        ]);
        $finePayment = $this->createFinePayment($this->createBorrowing($member, $book, 'returned'));

        $this->actingAs($admin);

        $this->delete(route('reservations.destroy', $reservation))
            ->assertRedirect(route('reservations.index'));
        $this->delete(route('fine-payments.destroy', $finePayment))
            ->assertRedirect(route('fine-payments.index'));

        $this->assertModelMissing($reservation);
        $this->assertModelMissing($finePayment);
    }

    public function test_borrowing_limit_is_enforced_and_validation_errors_are_visible(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = $this->createMember(1);
        $book = $this->createBook();
        $existingBorrowing = $this->createBorrowing($member, $book);
        $anotherBook = $this->createBook();

        $this->actingAs($staff)
            ->followingRedirects()
            ->from(route('borrowings.create'))
            ->post(route('borrowings.store'), [
                'library_member_id' => $member->id,
                'book_id' => $anotherBook->id,
                'borrowed_at' => now()->toDateString(),
                'due_at' => now()->addWeek()->toDateString(),
            ])
            ->assertOk()
            ->assertSee('This member has reached their borrowing limit of 1 books.');
        $this->assertDatabaseCount('borrowings', 1);

        $this->put(route('borrowings.update', $existingBorrowing), [
            'library_member_id' => $member->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->subDay()->toDateString(),
            'due_at' => now()->addWeek()->toDateString(),
        ])->assertRedirect(route('borrowings.index'));
    }

    public function test_staff_can_create_a_borrowing_when_a_copy_is_available(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = $this->createMember();
        $book = $this->createBook();

        $this->actingAs($staff)
            ->post(route('borrowings.store'), [
                'library_member_id' => $member->id,
                'book_id' => $book->id,
                'borrowed_at' => today()->toDateString(),
                'due_at' => today()->addWeek()->toDateString(),
            ])
            ->assertRedirect(route('borrowings.index'));

        $this->assertDatabaseHas('borrowings', [
            'library_member_id' => $member->id,
            'book_id' => $book->id,
            'status' => 'borrowed',
        ]);
    }

    public function test_staff_cannot_borrow_a_book_when_all_copies_are_out(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $member = $this->createMember();
        $book = $this->createBook();
        $book->update(['total_copies' => 1]);
        $this->createBorrowing($member, $book);

        $this->actingAs($staff)
            ->get(route('borrowings.create'))
            ->assertOk()
            ->assertSee('Sample Book 1 (0 available)');

        $this->from(route('borrowings.create'))
            ->post(route('borrowings.store'), [
                'library_member_id' => $member->id,
                'book_id' => $book->id,
                'borrowed_at' => today()->toDateString(),
                'due_at' => today()->addWeek()->toDateString(),
            ])
            ->assertSessionHasErrors('book_id');

        $this->assertDatabaseCount('borrowings', 1);
    }

    public function test_due_today_is_not_marked_overdue(): void
    {
        $this->travelTo(now()->startOfDay()->addHours(12));
        $staff = User::factory()->create(['role' => 'staff']);
        $this->createBorrowing(
            $this->createMember(),
            $this->createBook(),
            dueAt: today()->toDateString(),
        );

        $this->actingAs($staff)
            ->get(route('borrowings.index'))
            ->assertOk()
            ->assertSee('Borrowed')
            ->assertDontSee('Overdue');
    }

    public function test_dashboard_counts_open_and_overdue_borrowings(): void
    {
        $this->travelTo(now()->startOfMonth()->addDays(10));
        $admin = User::factory()->create(['role' => 'admin']);
        $member = $this->createMember();

        $this->createBorrowing($member, $this->createBook());
        $this->createBorrowing(
            $member,
            $this->createBook(),
            dueAt: today()->subDay()->toDateString(),
        );
        $this->createBorrowing(
            $member,
            $this->createBook(),
            status: 'returned',
            dueAt: today()->subDays(3)->toDateString(),
        );

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('openLoanCount', 2)
            ->assertViewHas('overdueLoanCount', 1)
            ->assertViewHas('chartData', fn (array $chartData): bool => array_sum($chartData['values']) === 3);
    }

    public function test_member_three_seeder_adds_demo_records_without_duplicates(): void
    {
        $this->seed(Member2Seeder::class);
        $this->seed(Member3Seeder::class);
        $this->assertDatabaseCount('reservations', 20);
        $this->seed(Member3Seeder::class);

        $this->assertDatabaseCount('books', 20);
        $this->assertDatabaseCount('library_members', 20);
        $this->assertDatabaseCount('reservations', 20);
        $this->assertDatabaseCount('borrowings', 28);
        $this->assertDatabaseCount('fine_payments', 11);
    }

    public function test_fine_payment_amounts_cannot_have_more_than_two_decimal_places(): void
    {
        $this->travelTo(now()->startOfDay());
        $staff = User::factory()->create(['role' => 'staff']);
        $borrowing = $this->createBorrowing(
            $this->createMember(),
            $this->createBook(),
            dueAt: now()->subDay()->toDateString(),
        );

        $this->actingAs($staff)
            ->post(route('fine-payments.store'), [
                'borrowing_id' => $borrowing->id,
                'amount_paid' => '4.999',
            ])
            ->assertSessionHasErrors('amount_paid');

        $finePayment = $this->createFinePayment($borrowing);

        $this->put(route('fine-payments.update', $finePayment), [
            'amount_paid' => '0.001',
        ])->assertSessionHasErrors('amount_paid');

        $this->assertDatabaseHas('fine_payments', [
            'id' => $finePayment->id,
            'amount_paid' => '0.00',
        ]);
    }

    private function createMember(int $borrowLimit = 3): LibraryMember
    {
        $memberNumber = LibraryMember::count() + 1;
        $memberType = MemberType::create([
            'code' => 'STUDENT',
            'name' => 'Student',
            'borrow_limit' => $borrowLimit,
        ]);

        return LibraryMember::create([
            'member_code' => "STU-00{$memberNumber}",
            'full_name' => 'Sample Student',
            'email' => "student{$memberNumber}@example.test",
            'member_type_id' => $memberType->id,
        ]);
    }

    private function createBook(): Book
    {
        $category = BookCategory::firstOrCreate(['name' => 'Fiction']);
        $bookNumber = Book::count() + 1;

        return Book::create([
            'isbn' => sprintf('978000000%04d', $bookNumber),
            'title' => "Sample Book {$bookNumber}",
            'author' => 'Sample Author',
            'book_category_id' => $category->id,
            'total_copies' => 2,
        ]);
    }

    private function createBorrowing(
        LibraryMember $member,
        Book $book,
        string $status = 'borrowed',
        ?string $dueAt = null,
    ): Borrowing {
        return Borrowing::create([
            'library_member_id' => $member->id,
            'book_id' => $book->id,
            'borrowed_at' => now()->subDays(2)->toDateString(),
            'due_at' => $dueAt ?? now()->addDays(3)->toDateString(),
            'returned_at' => $status === 'returned' ? now()->toDateString() : null,
            'status' => $status,
        ]);
    }

    private function createFinePayment(Borrowing $borrowing): FinePayment
    {
        return FinePayment::create([
            'borrowing_id' => $borrowing->id,
            'fine_amount' => 5,
            'amount_paid' => 0,
            'status' => 'unpaid',
        ]);
    }
}
