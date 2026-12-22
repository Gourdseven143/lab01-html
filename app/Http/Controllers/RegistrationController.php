<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;

class RegistrationController extends Controller
{
    /**
     * Handle a registration request.
     */
    public function store(StoreRegistrationRequest $request)
    {
        // Get validated registration data.
        $registration = $request->validated();

        // Display the registration confirmation page.
        // No database persistence is required in Lab 3.
        return view('registrations.confirmation', [
            'registration' => $registration,
        ]);
    }
}
