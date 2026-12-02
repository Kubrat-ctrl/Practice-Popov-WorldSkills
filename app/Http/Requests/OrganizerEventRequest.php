<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OrganizerEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|max:45',
            'slug' => [
                'required', 'max:45', 'regex:/^[a-z0-9-]+$/',
                Rule::unique('events', 'slug')
                    ->where('organizer_id', Auth::guard('organizer')->id())
                    ->ignore($this->route('event')),
            ],
            'date' => 'required|date_format:Y-m-d',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required.',
            'slug.required' => "Slug must not be empty and only contain a-z, 0-9 and '-'",
            'slug.regex' => "Slug must not be empty and only contain a-z, 0-9 and '-'",
            'slug.unique' => 'Slug is already used',
            'date.required' => 'Date is required.',
            'date.date_format' => 'Date must be in format yyyy-mm-dd.',
        ];
    }
}