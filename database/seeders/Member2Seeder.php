<?php
namespace Database\Seeders;
use App\Models\BookCategory;
use App\Models\MemberType;
use Illuminate\Database\Seeder;
class Member2Seeder extends Seeder {
 public function run(): void {
  foreach(['Fiction','Non-Fiction','Reference','Science and Technology','History'] as $name) BookCategory::firstOrCreate(['name'=>$name]);
  MemberType::firstOrCreate(['code'=>'STUDENT'],['name'=>'Student','borrow_limit'=>3]);
  MemberType::firstOrCreate(['code'=>'INSTRUCTOR'],['name'=>'Instructor','borrow_limit'=>5]);
 }
}
