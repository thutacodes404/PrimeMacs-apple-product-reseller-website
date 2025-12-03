<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    //direct login page
    public function loginPage(){
        return view('login');
    }
    //direct register page
    public function registerPage(){
        return view('register');
    }
    //direct dashboard
    public function dashboard(){
        if(Auth::user()->role == 'admin'){
            return redirect()->route('category#list');
        }
        return redirect()->route('user#home');
    }

    public function logout(Request $request)
    {
        // Log the user out
        Auth::logout();

        // Optionally, invalidate the session and regenerate the token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect the user to a desired location (e.g., home or login page)
        return redirect()->route('user#home')->with('status', 'You have been logged out successfully.');
    }
   
}
