<?php

namespace App\Exceptions;
use Illuminate\Auth\AuthenticationException;
use App\Exceptions\CustomAuthenticationException as ExceptionHandler;
use Exception;

class CustomAuthenticationException extends Exception
{
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson()) {
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        return redirect()->guest(route('/')); 
    }
}
