<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class UpdateBookRequest extends FormRequest {
 public function authorize(): bool { return $this->user() !== null; }
 public function rules(): array { return [
 'isbn'=>['nullable','string','max:20',Rule::unique('books','isbn')->ignore($this->route('book'))],
 'title'=>['required','string','max:180'],'author'=>['required','string','max:150'],
 'book_category_id'=>['required','exists:book_categories,id'],
 'total_copies'=>['required','integer','min:0','max:100000']
 ]; }
}
