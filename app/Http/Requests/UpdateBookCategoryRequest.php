<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateBookCategoryRequest extends FormRequest {
 public function authorize(): bool { return $this->user() !== null; }
 public function rules(): array { return ['name'=>['required','string','max:100',Rule::unique('book_categories','name')->ignore($this->route('book_category'))]]; }
}
