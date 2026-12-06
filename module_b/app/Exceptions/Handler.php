<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->renderable(function (AuthenticationException $e, Request $request) {
            if ($request->is('recipe-api/*') || $request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
        });

        $this->renderable(function (AccessDeniedHttpException $e, Request $request) {
            if ($request->is('recipe-api/*') || $request->is('api/*') || $request->expectsJson()) {
                return response()->json(['message' => 'Forbidden for you'], 403);
            }
        });

        $this->renderable(function (ValidationException $e, Request $request) {
            if ($request->is('recipe-api/*') || $request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => 'Invalid fields',
                    'errors' => $e->errors(),
                ], 422);
            }
        });
    }
}
