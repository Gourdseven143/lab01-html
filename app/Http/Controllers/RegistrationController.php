<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Registration;
use App\Services\RegistrationService;
use Illuminate\Support\Facades\Gate;

class RegistrationController extends Controller
{
    protected RegistrationService $registrationService;

    public function __construct(RegistrationService $registrationService)
    {
        $this->registrationService = $registrationService;
    }

    /**
     * Store a registration for the authenticated student.
     */
    public function store(StoreRegistrationRequest $request)
    {
        // Only students are allowed to register.
        Gate::authorize('create', Registration::class);

        // Get validated input.
        $data = $request->validated();

        // Get the authenticated user.
        $user = $request->user();

        // Delegate business logic to the service.
        $event = $this->registrationService->register($data, $user);

        // Return JSON for Vue Fetch API requests.
        if ($request->expectsJson()) {
            $remaining = max(
                $event->capacity - $event->registrations_count,
                0
            );

            return response()->json([
                'message' => 'Registration submitted successfully.',
                'event' => [
                    'id' => $event->id,
                    'capacity' => $event->capacity,
                    'registrations_count' => $event->registrations_count,
                    'remaining' => $remaining,
                    'is_available' => $remaining > 0,
                ],
            ], 201);
        }

        // Preserve the original browser form behaviour.
        return redirect()
            ->route('events.show', $data['event_id'])
            ->with('success', 'Registration submitted successfully.');
    }
}