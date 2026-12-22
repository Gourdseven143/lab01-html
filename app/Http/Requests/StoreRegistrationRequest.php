<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRegistrationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'event_id' => ['required', 'integer', 'in:1,2,3'],
            'attendance_mode' => ['required', 'in:physical,online'],
            'terms' => ['accepted'],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'event_id.required' => 'Please select an event.',
            'event_id.in' => 'Please select a valid event.',
            'attendance_mode.required' => 'Please select an attendance mode.',
            'attendance_mode.in' => 'Please select a valid attendance mode.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ];
    }
}
