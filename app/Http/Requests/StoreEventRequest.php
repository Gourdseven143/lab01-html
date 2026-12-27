<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Event::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'starts_at' => ['required', 'date'],
            'venue' => ['required', 'string', 'max:150'],
            'capacity' => ['required', 'integer', 'min:1'],
            'category' => [
                'required',
                Rule::in([
                    'Academic',
                    'Workshop',
                    'Sports',
                    'Social',
                    'Cultural',
                ]),
            ],
            'status' => [
                'required',
                Rule::in([
                    'upcoming',
                    'ongoing',
                    'completed',
                    'cancelled',
                ]),
            ],
        ];
    }
}