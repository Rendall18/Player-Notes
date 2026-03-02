<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (UnauthorizedNoteActionException $e, Request $request) {
            return $this->domainErrorResponse($request, $e->getMessage(), 403);
        });

        $this->renderable(function (PlayerNoteNotFoundException|PlayerNoteMediaNotFoundException $e, Request $request) {
            return $this->domainErrorResponse($request, $e->getMessage(), 404);
        });
    }

    private function domainErrorResponse(Request $request, string $message, int $status): JsonResponse|Response
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return response($message, $status);
    }
}
