<?php

use App\Http\Middleware\CorrelationIdMiddleware;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->statefulApi();

        $middleware->prependToGroup(
            'api',
            CorrelationIdMiddleware::class
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function (
            \Throwable $exception,
            Request $request
        ) {
            if (! $request->is('api/*')) {
                return null;
            }

            $details = null;
            $errors = null;

            if ($exception instanceof ValidationException) {
                $status = $exception->status;
                $message = $exception->getMessage()
                    ?: 'The given data was invalid.';

                $details = $exception->errors();
                $errors = $details;

                $code = match ($status) {
                    401 => 'UNAUTHENTICATED',
                    403 => 'FORBIDDEN',
                    default => 'VALIDATION_ERROR',
                };

            } elseif ($exception instanceof AuthenticationException) {
                $status = Response::HTTP_UNAUTHORIZED;
                $message = 'Unauthenticated.';
                $code = 'UNAUTHENTICATED';

            } elseif ($exception instanceof AuthorizationException) {
                $status = Response::HTTP_FORBIDDEN;
                $message = 'This action is unauthorized.';
                $code = 'FORBIDDEN';

            } elseif ($exception instanceof ModelNotFoundException) {
                $status = Response::HTTP_NOT_FOUND;
                $message = 'Resource not found.';
                $code = 'RESOURCE_NOT_FOUND';

            } elseif ($exception instanceof HttpExceptionInterface) {
                $status = $exception->getStatusCode();

                [$message, $code] = match ($status) {
                    400 => ['Bad request.', 'BAD_REQUEST'],
                    401 => ['Unauthenticated.', 'UNAUTHENTICATED'],
                    403 => ['Forbidden.', 'FORBIDDEN'],
                    404 => ['Resource not found.', 'RESOURCE_NOT_FOUND'],
                    405 => ['Method not allowed.', 'METHOD_NOT_ALLOWED'],
                    419 => ['Page expired.', 'PAGE_EXPIRED'],
                    429 => ['Too many requests.', 'TOO_MANY_REQUESTS'],
                    503 => ['Service unavailable.', 'SERVICE_UNAVAILABLE'],
                    default => ['Request failed.', 'HTTP_ERROR'],
                };

            } else {
                $status = Response::HTTP_INTERNAL_SERVER_ERROR;
                $message = 'An unexpected server error occurred.';
                $code = 'INTERNAL_SERVER_ERROR';
            }

            $correlationId = $request->attributes->get('correlation_id');

            $payload = [
                'message' => $message,
                'error' => [
                    'code' => $code,
                    'details' => $details,
                ],
                'correlation_id' => $correlationId,
            ];

            if ($errors !== null) {
                $payload['errors'] = $errors;
            }

            $response = response()->json($payload, $status);

            if ($correlationId) {
                $response->headers->set(
                    'X-Correlation-ID',
                    $correlationId
                );
            }

            return $response;
        });

    })->create();