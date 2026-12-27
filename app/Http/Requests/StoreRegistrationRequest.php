<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'event_id' => [
                'required',
                'integer',
                'exists:events,id',
            ],

            'attendance_mode' => [
                'required',
                Rule::in(['physical', 'online']),
            ],

            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'event_id.required' => 'Please select an event.',
            'event_id.exists' => 'The selected event does not exist.',
            'attendance_mode.required' => 'Please select an attendance mode.',
            'attendance_mode.in' => 'Please select a valid attendance mode.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ];
    }
}