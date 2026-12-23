<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateMemberTypeRequest extends FormRequest {
 public function authorize(): bool { return $this->user() !== null; }
 public function rules(): array { return ['code'=>['required','alpha_dash','max:30',Rule::unique('member_types','code')->ignore($this->route('member_type'))],'name'=>['required','string','max:80'],'borrow_limit'=>['required','integer','min:1','max:100']]; }
}
