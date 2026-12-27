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
            'name' => ['required', 'string', 'max:100'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('registrations', 'email')
                    ->where(fn ($query) => $query->where(
                        'event_id',
                        $this->input('event_id')
                    )),
            ],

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
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'You have already registered for this event.',
            'event_id.required' => 'Please select an event.',
            'event_id.exists' => 'The selected event does not exist.',
            'attendance_mode.required' => 'Please select an attendance mode.',
            'attendance_mode.in' => 'Please select a valid attendance mode.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ];
    }
}