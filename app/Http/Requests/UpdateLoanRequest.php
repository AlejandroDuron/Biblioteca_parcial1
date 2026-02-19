<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoanRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $requirement = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'book_id' => [$requirement, 'exists:books,id'],
            'borrower_name' => [$requirement,'string','max:255'],
            'loan_date' => [$requirement,'date'],
            'return_date' => [$requirement,'date','after_or_equal:loan_date'],
        ];
    }
}
