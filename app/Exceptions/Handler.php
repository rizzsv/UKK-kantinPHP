<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Auth\AuthenticationException;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * HANDLE UNAUTHENTICATED (API)
     */
    protected function unauthenticated($request, AuthenticationException $exception)
{
    return response()->json([
        'status'  => false,
        'message' => 'Unauthorized, silakan login terlebih dahulu'
    ], 401);
        }

       
    }

