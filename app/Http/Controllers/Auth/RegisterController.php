<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Actions\Fortify\CreateNewUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;

class RegisterController extends Controller
{
    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        $creator = new CreateNewUser();
        $user = $creator->create($request->all());

        // Fire the registered event
        event(new Registered($user));

        // Log the user in
        Auth::guard('customer')->login($user);

        // Redirect to email verification notice if email verification is required
        if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')->with('status', 'registration-complete');
        }

        // Otherwise redirect to dashboard
        return redirect()->route('dashboard');
    }
}
