<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:45',
            'cost' => 'required|numeric|min:0',
            'special_validity' => 'nullable|in:amount,date',
            'amount' => 'required_if:special_validity,amount|nullable|integer|min:1',
            'valid_until' => 'required_if:special_validity,date|nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'cost.required' => 'Cost is required.',
            'cost.numeric' => 'Cost must be a number.',
            'amount.required_if' => 'Amount is required.',
            'amount.min' => 'Amount must be at least 1.',
            'valid_until.required_if' => 'Date is required.',
            'valid_until.date' => 'Date is invalid.',
        ];
    }
}