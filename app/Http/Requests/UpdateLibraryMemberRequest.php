<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateLibraryMemberRequest extends FormRequest {
 public function authorize(): bool { return $this->user() !== null; }
 public function rules(): array { return [
 'member_code'=>['required','string','max:40',Rule::unique('library_members','member_code')->ignore($this->route('library_member'))],
 'full_name'=>['required','string','max:150'],'email'=>['required','email','max:255',Rule::unique('library_members','email')->ignore($this->route('library_member'))],
 'contact_number'=>['nullable','string','max:30'],'member_type_id'=>['required','exists:member_types,id']
 ]; }
}
