<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class CorrelationIdMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $incomingId = $request->header('X-Correlation-ID');

        $correlationId = is_string($incomingId) && Str::isUuid($incomingId)
            ? $incomingId
            : (string) Str::uuid();

        $request->attributes->set('correlation_id', $correlationId);

        try {
            $response = $next($request);

            $response->headers->set('X-Correlation-ID', $correlationId);

            return $response;
        } catch (Throwable $exception) {
            Log::error('API request failed.', [
                'correlation_id' => $correlationId,
                'method' => $request->method(),
                'path' => $request->path(),
                'exception_class' => get_class($exception),
            ]);

            throw $exception;
        }
    }
}