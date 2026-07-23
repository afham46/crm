<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Events\UserAuthenticated;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Exceptions\CustomAuthenticationException as ExceptionHandler;
class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        // Check if the user is active before attempting to log in
        $user = User::where('email', $request->email)->first();

        if ($user && $user->status == 1 && Auth::attempt($credentials)) {
            // Fire the UserAuthenticated event after successful login
            event(new UserAuthenticated(Auth::user()));

            return redirect()->route('layouts.admin');
        }

        return back()->with('error', 'Email or Password is incorrect, or the account is inactive.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
