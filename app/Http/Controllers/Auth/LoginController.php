<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Authenticatable;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Authenticatable
{
   

    //protected $redirectTo = '/';

    /*public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    */
    public function authenticated(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (auth()->attempt($credentials)) {
            switch (auth()->user()->type) {
                case 'admin':
                    return redirect()->route('AdminView' );
                    break;
                case 'instructor':
                    return redirect()->route('InstructorView');
                    break;
                default:
                    return redirect()->route('UserView');
            }
        }

        return redirect()->back()->withErrors(['email' => 'Invalid credentials']);
    }

    /*public function getRedirectRoute()
    {
        return match((string)$this->Type) {
            'user' => 'Utilisateur',
            'instructor' => 'Instructor',
            'admin' => 'Admin',
        };
    }*/
}
