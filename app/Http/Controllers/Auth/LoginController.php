<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
        protected function redirectTo(): string
        {
            $role = Auth::user()->role;

            if ($role === 'super_admin') {
                return '/admin/dashboard';
            } elseif ($role === 'admin') {
                return '/admin/dashboard';
            } elseif ($role === 'staff') {
                return '/admin/dashboard';
            } else {
                return '/home';
            }
        }

    /**
     * Create a new controller instance.
     *
     * @return void
     */

}
