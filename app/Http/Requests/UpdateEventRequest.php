<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEventRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'category_id'      => ['nullable', 'integer', 'exists:categories,id'],
            'title'            => ['nullable', 'string', 'max:255'],
            'location'         => ['nullable', 'string', 'max:255'],
            'event_date'       => ['nullable', 'date'],
            'event_start_time' => ['nullable', 'date_format:H:i'],
            'event_end_time'   => ['nullable', 'date_format:H:i', 'after:event_start_time'],
            'capacity'         => ['nullable', 'integer', 'min:1'],
        ];
    }
}
