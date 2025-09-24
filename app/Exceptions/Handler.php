<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Spatie\LaravelData\Exceptions\InvalidDataClass;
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
        $this->renderable(function (ValidationException $e) {
            $formattedErrors = [];
            foreach ($e->errors() as $field => $messages) {
                $snakeField = Str::snake($field);
                $formattedErrors[$snakeField] = $messages;
            }

            return response()->json([
                'error' => [
                    'code' => $e->status,
                    'message' => $e->getMessage(),
                    'errors' => $formattedErrors
                ]
            ], $e->status);
        });


        $this->reportable(function (Throwable $e) {});
    }
}
