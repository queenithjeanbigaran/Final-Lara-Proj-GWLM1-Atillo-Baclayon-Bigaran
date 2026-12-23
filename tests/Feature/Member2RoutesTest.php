<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookCategory;
use App\Models\LibraryMember;
use App\Models\MemberType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Member2RoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_staff_can_view_member_two_indexes_and_details(): void
    {
        $user = User::factory()->create(['role' => 'staff']);
        $category = BookCategory::create(['name' => 'Fiction']);
        $type = MemberType::create(['code' => 'STUDENT', 'name' => 'Student', 'borrow_limit' => 3]);
        $book = Book::create([
            'isbn' => '9780000000001',
            'title' => 'Sample Book',
            'author' => 'Sample Author',
            'book_category_id' => $category->id,
            'total_copies' => 2,
        ]);
        $member = LibraryMember::create([
            'member_code' => 'STU-001',
            'full_name' => 'Sample Student',
            'email' => 'sample@example.test',
            'member_type_id' => $type->id,
        ]);

        $this->actingAs($user);

        $this->get(route('book-categories.index'))->assertOk();
        $this->get(route('book-categories.show', $category))->assertOk();
        $this->get(route('books.index'))->assertOk();
        $this->get(route('books.show', $book))->assertOk();
        $this->get(route('member-types.index'))->assertOk();
        $this->get(route('member-types.show', $type))->assertOk();
        $this->get(route('library-members.index'))->assertOk();
        $this->get(route('library-members.show', $member))->assertOk();
    }

    public function test_default_seeder_adds_member_two_dropdown_options(): void
    {
        $this->seed();

        $this->assertDatabaseHas('book_categories', ['name' => 'Fiction']);
        $this->assertDatabaseHas('member_types', ['code' => 'STUDENT', 'name' => 'Student']);
    }

    public function test_staff_cannot_delete_member_two_records(): void
    {
        $staff = User::factory()->create(['role' => 'staff']);
        $category = BookCategory::create(['name' => 'Fiction']);
        $type = MemberType::create(['code' => 'STUDENT', 'name' => 'Student', 'borrow_limit' => 3]);
        $book = Book::create([
            'isbn' => '9780000000001',
            'title' => 'Sample Book',
            'author' => 'Sample Author',
            'book_category_id' => $category->id,
            'total_copies' => 2,
        ]);
        $member = LibraryMember::create([
            'member_code' => 'STU-001',
            'full_name' => 'Sample Student',
            'email' => 'sample@example.test',
            'member_type_id' => $type->id,
        ]);

        $this->actingAs($staff);

        $this->delete(route('books.destroy', $book))->assertForbidden();
        $this->delete(route('library-members.destroy', $member))->assertForbidden();
        $this->delete(route('book-categories.destroy', $category))->assertForbidden();
        $this->delete(route('member-types.destroy', $type))->assertForbidden();

        $this->assertDatabaseHas('books', ['id' => $book->id]);
        $this->assertDatabaseHas('library_members', ['id' => $member->id]);
        $this->assertDatabaseHas('book_categories', ['id' => $category->id]);
        $this->assertDatabaseHas('member_types', ['id' => $type->id]);
    }

    public function test_admin_can_delete_unreferenced_member_two_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = BookCategory::create(['name' => 'Fiction']);
        $type = MemberType::create(['code' => 'STUDENT', 'name' => 'Student', 'borrow_limit' => 3]);
        $book = Book::create([
            'isbn' => '9780000000001',
            'title' => 'Sample Book',
            'author' => 'Sample Author',
            'book_category_id' => $category->id,
            'total_copies' => 2,
        ]);
        $member = LibraryMember::create([
            'member_code' => 'STU-001',
            'full_name' => 'Sample Student',
            'email' => 'sample@example.test',
            'member_type_id' => $type->id,
        ]);

        $this->actingAs($admin);

        $this->delete(route('books.destroy', $book))->assertRedirect();
        $this->delete(route('library-members.destroy', $member))->assertRedirect();
        $this->delete(route('book-categories.destroy', $category))->assertRedirect();
        $this->delete(route('member-types.destroy', $type))->assertRedirect();

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
        $this->assertDatabaseMissing('library_members', ['id' => $member->id]);
        $this->assertDatabaseMissing('book_categories', ['id' => $category->id]);
        $this->assertDatabaseMissing('member_types', ['id' => $type->id]);
    }
}
