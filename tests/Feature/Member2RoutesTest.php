<?php
namespace Tests\Feature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
class Member2RoutesTest extends TestCase {
 use RefreshDatabase;
 public function test_authenticated_staff_can_view_member_two_module_indexes(): void {
  $user=User::factory()->create(['role'=>'staff']);
  $this->actingAs($user)->get(route('book-categories.index'))->assertOk();
  $this->actingAs($user)->get(route('books.index'))->assertOk();
  $this->actingAs($user)->get(route('member-types.index'))->assertOk();
  $this->actingAs($user)->get(route('library-members.index'))->assertOk();
 }
}
