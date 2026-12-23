<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreLibraryMemberRequest extends FormRequest {
 public function authorize(): bool { return $this->user() !== null; }
 public function rules(): array { return [
 'member_code'=>['required','string','max:40','unique:library_members,member_code'],
 'full_name'=>['required','string','max:150'],'email'=>['required','email','max:255','unique:library_members,email'],
 'contact_number'=>['nullable','string','max:30'],'member_type_id'=>['required','exists:member_types,id']
 ]; }
}
