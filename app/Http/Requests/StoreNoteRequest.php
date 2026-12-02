<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'min:5'],
            'status' => ['required', 'in:pending,in_progress,completed'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Вкажіть заголовок нотатки.',
            'title.max' => 'Заголовок не може бути довшим за 255 символів.',
            'description.required' => "The text notes can't be empty.",
            'description.min' => 'Notes must have more than 5 symbol.',
            'status.in' => 'Enter correct status from list.',
        ];
    }
}